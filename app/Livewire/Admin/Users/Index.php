<?php

namespace App\Livewire\Admin\Users;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

#[Layout('layouts.admin')]
#[Title('Users & Roles')]
class Index extends Component
{
    use WithPagination;

    // ── Active panel ───────────────────────────────────────────────────────────
    #[Url] public string $panel = 'users';

    // ── URL-persisted filters ──────────────────────────────────────────────────
    #[Url] public string $search       = '';
    #[Url] public string $filterRole   = '';
    #[Url] public string $filterStatus = '';
    #[Url] public string $sortBy       = 'name';
    #[Url] public string $sortDir      = 'asc';
    #[Url] public int    $perPage      = 25;

    // ── Roles matrix state ─────────────────────────────────────────────────────
    public array $rolePermissions = [];

    // ── Modal state ────────────────────────────────────────────────────────────
    public bool  $showForm          = false;
    public ?int  $editingId         = null;
    public bool  $showDeleteConfirm = false;
    public ?int  $deleteId          = null;
    public bool  $showDetail        = false;
    public ?int  $detailId          = null;

    // ── Form fields ────────────────────────────────────────────────────────────
    public string $form_name     = '';
    public string $form_email    = '';
    public string $form_phone    = '';
    public string $form_role     = '';
    public string $form_password = '';
    public bool   $form_is_active = true;

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function updatedSearch(): void       { $this->resetPage(); }
    public function updatedFilterRole(): void   { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }
    public function updatedPerPage(): void      { $this->resetPage(); }

    private function roles()
    {
        return Role::where('guard_name', 'web')->orderBy('name')->get();
    }

    private function rolesMatrix(): array
    {
        $roles       = Role::where('guard_name', 'web')->with('permissions')->orderBy('name')->get();
        $permissions = Permission::where('guard_name', 'web')->orderBy('name')->get();

        return compact('roles', 'permissions');
    }

    public function mountRolesMatrix(): void
    {
        $roles       = Role::where('guard_name', 'web')->with('permissions')->get();
        $permissions = Permission::where('guard_name', 'web')->get();

        foreach ($roles as $role) {
            $granted = $role->permissions->pluck('name')->toArray();
            foreach ($permissions as $perm) {
                $this->rolePermissions[$role->id][$perm->name] = in_array($perm->name, $granted);
            }
        }
    }

    public function switchPanel(string $panel): void
    {
        $this->panel = $panel;
        if ($panel === 'roles' && empty($this->rolePermissions)) {
            $this->mountRolesMatrix();
        }
    }

    public function saveRolePermissions(): void
    {
        $permissions = Permission::where('guard_name', 'web')->get()->keyBy('name');

        foreach ($this->rolePermissions as $roleId => $permMap) {
            $role    = Role::where('id', $roleId)->where('guard_name', 'web')->firstOrFail();
            $old     = $role->permissions->pluck('name')->sort()->values()->toArray();
            $granted = collect($permMap)->filter()->keys()
                ->map(fn ($name) => $permissions->get($name))
                ->filter()
                ->values();

            $role->syncPermissions($granted);

            $new = $granted->pluck('name')->sort()->values()->toArray();
            if ($old !== $new) {
                AuditLog::record('role_permissions_updated', $role, ['permissions' => $old], ['permissions' => $new]);
            }
        }

        // Also sync sanctum guard roles to mirror web guard
        foreach ($this->rolePermissions as $roleId => $permMap) {
            $webRole    = Role::where('id', $roleId)->where('guard_name', 'web')->first();
            $sanctumRole = Role::where('name', $webRole->name)->where('guard_name', 'sanctum')->first();
            if ($sanctumRole) {
                $granted = collect($permMap)->filter()->keys()
                    ->map(fn ($name) => Permission::where('name', $name)->where('guard_name', 'sanctum')->first())
                    ->filter()
                    ->values();
                $sanctumRole->syncPermissions($granted);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->dispatch('notify', type: 'success', message: 'Role permissions saved.');
    }

    private function detailUser(): ?User
    {
        if (! $this->detailId) return null;
        return User::with('roles')->find($this->detailId);
    }

    private function stats(): array
    {
        $total    = User::count();
        $active   = User::where('is_active', true)->count();
        $inactive = User::where('is_active', false)->count();

        // $byRole = Role::withCount('users')->where('guard_name', 'web')->get()
        //     ->mapWithKeys(fn ($r) => [$r->name => $r->users_count])
        //     ->toArray();
        $roles = Role::where('guard_name', 'web')->orderBy('name')->get();
        $byRole = [];
            foreach ($roles as $role) {
                $byRole[$role->name] = \DB::table('model_has_roles')
                    ->where('role_id', $role->id)
                    ->where('model_type', User::class)
                    ->count();
            }

        return compact('total', 'active', 'inactive', 'byRole');
    }

    // ── Base query ─────────────────────────────────────────────────────────────
    private function baseQuery(): Builder
    {
        return User::query()
            ->with('roles')
            ->when($this->search, fn ($q) => $q->where(fn ($q2) =>
                $q2->where('name', 'like', "%{$this->search}%")
                   ->orWhere('email', 'like', "%{$this->search}%")
                   ->orWhere('phone', 'like', "%{$this->search}%")
            ))
            ->when($this->filterRole, fn ($q) => $q->whereHas('roles', fn ($q2) =>
                $q2->where('name', $this->filterRole)
            ))
            ->when($this->filterStatus !== '', fn ($q) =>
                $q->where('is_active', $this->filterStatus === 'active')
            )
            ->orderBy($this->sortBy, $this->sortDir);
    }

    // ── Sort ───────────────────────────────────────────────────────────────────
    public function sort(string $col): void
    {
        $this->sortDir = $this->sortBy === $col
            ? ($this->sortDir === 'asc' ? 'desc' : 'asc')
            : 'asc';
        $this->sortBy = $col;
        $this->resetPage();
    }

    // ── Detail ─────────────────────────────────────────────────────────────────
    public function openDetail(int $id): void
    {
        $this->detailId   = $id;
        $this->showDetail = true;
    }

    // ── Create / Edit ──────────────────────────────────────────────────────────
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editingId      = $id;
        $this->form_name      = $user->name;
        $this->form_email     = $user->email;
        $this->form_phone     = $user->phone ?? '';
        $this->form_role      = $user->roles->first()?->name ?? '';
        $this->form_is_active = $user->is_active;
        $this->form_password  = '';
        $this->showForm       = true;
    }

    public function saveUser(): void
    {
        $rules = [
            'form_name'  => 'required|string|max:100',
            'form_email' => 'required|email|unique:users,email' . ($this->editingId ? ",{$this->editingId}" : ''),
            'form_phone' => 'nullable|string|max:20',
            'form_role'  => 'required|string|exists:roles,name',
            'form_is_active' => 'boolean',
        ];

        if (! $this->editingId) {
            $rules['form_password'] = 'required|string|min:8';
        } elseif ($this->form_password) {
            $rules['form_password'] = 'string|min:8';
        }

        $this->validate($rules, [
            'form_password.required' => 'A password is required for new users.',
            'form_password.min'      => 'Password must be at least 8 characters.',
        ]);

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);
            $old  = $user->only(['name', 'email', 'phone', 'is_active']);

            $data = [
                'name'      => $this->form_name,
                'email'     => $this->form_email,
                'phone'     => $this->form_phone ?: null,
                'is_active' => $this->form_is_active,
            ];

            if ($this->form_password) {
                $data['password'] = Hash::make($this->form_password);
            }

            $user->update($data);
            $user->syncRoles([$this->form_role]);
            AuditLog::record('user_updated', $user, $old, $data);
            $msg = 'User updated.';
        } else {
            $user = User::create([
                'name'      => $this->form_name,
                'email'     => $this->form_email,
                'phone'     => $this->form_phone ?: null,
                'password'  => Hash::make($this->form_password),
                'is_active' => $this->form_is_active,
            ]);
            $user->assignRole($this->form_role);
            AuditLog::record('user_created', $user, [], ['name' => $user->name, 'email' => $user->email, 'role' => $this->form_role]);
            $msg = 'User created.';
        }

        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('notify', type: 'success', message: $msg);
    }

    // ── Toggle active ──────────────────────────────────────────────────────────
    public function toggleActive(int $id): void
    {
        $user = User::findOrFail($id);
        $old  = ['is_active' => $user->is_active];
        $user->update(['is_active' => ! $user->is_active]);
        AuditLog::record('user_status_toggled', $user, $old, ['is_active' => $user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';
        $this->dispatch('notify', type: 'success', message: "User {$status}.");
    }

    // ── Delete ─────────────────────────────────────────────────────────────────
    public function confirmDelete(int $id): void
    {
        if ($id === auth()->id()) {
            $this->dispatch('notify', type: 'error', message: 'You cannot delete your own account.');
            return;
        }
        $this->deleteId          = $id;
        $this->showDeleteConfirm = true;
    }

    public function deleteUser(): void
    {
        $user = User::findOrFail($this->deleteId);
        AuditLog::record('user_deleted', $user, $user->only(['name', 'email']), []);
        $user->delete();
        $this->showDeleteConfirm = false;
        $this->deleteId          = null;
        $this->dispatch('notify', type: 'success', message: 'User deleted.');
    }

    // ── Helpers ────────────────────────────────────────────────────────────────
    private function resetForm(): void
    {
        $this->editingId      = null;
        $this->form_name      = '';
        $this->form_email     = '';
        $this->form_phone     = '';
        $this->form_role      = '';
        $this->form_password  = '';
        $this->form_is_active = true;
    }

    // ── Render ─────────────────────────────────────────────────────name────────
    public function render(): \Illuminate\View\View
    {
        $users = $this->baseQuery()->paginate($this->perPage);
        return view('livewire.admin.users.index', [
            'users'       => $users,
            'stats'       => $this->stats(),
            'roles'       => $this->roles(),
            'detailUser'  => $this->detailUser(),
            'rolesMatrix' => $this->panel === 'roles' ? $this->rolesMatrix() : null,
        ]);
    }
}

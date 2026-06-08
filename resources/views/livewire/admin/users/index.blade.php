<div
    x-data="{
        toast: { show: false, type: 'success', message: '' },
        showToast(type, message) {
            this.toast = { show: true, type, message };
            setTimeout(() => this.toast.show = false, 4000);
        }
    }"
    x-on:notify.window="showToast($event.detail.type, $event.detail.message)"
>
    @section('page-title', 'Users & Roles')

    {{-- Toast --}}
    <div
        x-show="toast.show"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium min-w-[260px]"
        :class="{
            'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/40 dark:border-green-700 dark:text-green-300': toast.type === 'success',
            'bg-red-50 border-red-200 text-red-800 dark:bg-red-900/40 dark:border-red-700 dark:text-red-300': toast.type === 'error',
            'bg-yellow-50 border-yellow-200 text-yellow-800 dark:bg-yellow-900/40 dark:border-yellow-700 dark:text-yellow-300': toast.type === 'warning',
            'bg-blue-50 border-blue-200 text-blue-800 dark:bg-blue-900/40 dark:border-blue-700 dark:text-blue-300': toast.type === 'info',
        }"
    >
        <svg x-show="toast.type === 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <svg x-show="toast.type === 'error'"   class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        <svg x-show="toast.type === 'warning'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        <svg x-show="toast.type === 'info'"    class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span x-text="toast.message" class="flex-1"></span>
        <button @click="toast.show = false" class="ml-2 opacity-60 hover:opacity-100">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    {{-- End Toast --}}

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 mb-6">

        {{-- Total --}}
        <div class="stat-card">
            <div class="stat-icon bg-gray-100 dark:bg-gray-700">
                <svg class="w-6 h-6 text-gray-500 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Total</p>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        {{-- Active --}}
        <div class="stat-card">
            <div class="stat-icon bg-green-50 dark:bg-green-900/30">
                <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Active</p>
                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ number_format($stats['active']) }}</p>
            </div>
        </div>

        {{-- Inactive --}}
        <div class="stat-card">
            <div class="stat-icon bg-red-50 dark:bg-red-900/30">
                <svg class="w-6 h-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Inactive</p>
                <p class="text-xl font-bold text-red-500 dark:text-red-400">{{ number_format($stats['inactive']) }}</p>
            </div>
        </div>

        {{-- Per-role counts --}}
        @foreach($roles as $role)
        @php
            $roleColors = [
                'super_admin'    => ['icon' => 'bg-purple-50 dark:bg-purple-900/30', 'text' => 'text-purple-500'],
                'engis_official' => ['icon' => 'bg-engis-50 dark:bg-engis-900/30',  'text' => 'text-engis-500'],
                'enumerator'     => ['icon' => 'bg-blue-50 dark:bg-blue-900/30',    'text' => 'text-blue-500'],
                'revenue_officer'=> ['icon' => 'bg-yellow-50 dark:bg-yellow-900/30','text' => 'text-yellow-500'],
                'shop_owner'     => ['icon' => 'bg-orange-50 dark:bg-orange-900/30','text' => 'text-orange-500'],
            ];
            $c = $roleColors[$role->name] ?? ['icon' => 'bg-gray-100 dark:bg-gray-700', 'text' => 'text-gray-500'];
        @endphp
        <div class="stat-card">
            <div class="stat-icon {{ $c['icon'] }}">
                <svg class="w-6 h-6 {{ $c['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide truncate">{{ ucwords(str_replace('_', ' ', $role->name)) }}</p>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ number_format($stats['byRole'][$role->name] ?? 0) }}</p>
            </div>
        </div>
        @endforeach

    </div>
    {{-- End Stats Row --}}

    {{-- Panel Toggle --}}
    <div class="flex gap-2 mb-5">
        <button wire:click="switchPanel('users')"
            class="px-4 py-2 text-sm font-semibold rounded-xl border transition-colors
                {{ $panel === 'users'
                    ? 'bg-engis-600 text-white border-engis-600'
                    : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:border-engis-400' }}">
            Users
        </button>
        <button wire:click="switchPanel('roles')"
            class="px-4 py-2 text-sm font-semibold rounded-xl border transition-colors
                {{ $panel === 'roles'
                    ? 'bg-engis-600 text-white border-engis-600'
                    : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:border-engis-400' }}">
            Roles &amp; Permissions
        </button>
    </div>
    {{-- End Panel Toggle --}}

    {{-- Users Panel --}}
    @if($panel === 'users')
    <div class="flex flex-wrap items-center gap-2 mb-5">

        {{-- Search --}}
        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search name, email, phone..."
                class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500"
            >
        </div>

        {{-- Filter: Role --}}
        <select wire:model.live="filterRole"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Roles</option>
            @foreach($roles as $role)
            <option value="{{ $role->name }}">{{ ucwords(str_replace('_', ' ', $role->name)) }}</option>
            @endforeach
        </select>

        {{-- Filter: Status --}}
        <select wire:model.live="filterStatus"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>

        {{-- Clear filters --}}
        @if($search || $filterRole || $filterStatus)
        <button
            wire:click="$set('search',''); $set('filterRole',''); $set('filterStatus','')"
            class="text-xs text-red-500 hover:text-red-700 dark:hover:text-red-400 underline whitespace-nowrap"
        >
            Clear filters
        </button>
        @endif

        {{-- Add User --}}
        <button
            wire:click="openCreate"
            class="flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors ml-auto shrink-0"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add User
        </button>

    </div>
    {{-- End Filters Toolbar --}}

    {{-- Users Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        @php
                            $th = fn($col, $label) => ['col' => $col, 'label' => $label, 'active' => $sortBy === $col, 'dir' => $sortDir];
                        @endphp
                        @foreach([
                            $th('name',       'Name'),
                            $th('email',      'Email'),
                            $th('phone',      'Phone'),
                            $th('created_at', 'Joined'),
                        ] as $h)
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sort('{{ $h['col'] }}')"
                                class="flex items-center gap-1 text-xs font-semibold uppercase tracking-wide
                                    {{ $h['active'] ? 'text-engis-600 dark:text-engis-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}">
                                {{ $h['label'] }}
                                @if($h['active'])
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    @if($h['dir'] === 'asc')<path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                    @else<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>@endif
                                </svg>
                                @endif
                            </button>
                        </th>
                        @endforeach
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Role</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">

                        {{-- Name + avatar --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-engis-100 dark:bg-engis-900/40 flex items-center justify-center shrink-0 text-sm font-bold text-engis-600 dark:text-engis-400">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $user->name }}</p>
                                    @if($user->id === auth()->id())
                                    <span class="text-xs text-engis-500">(you)</span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Email --}}
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                            {{ $user->email }}
                        </td>

                        {{-- Phone --}}
                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400 font-mono text-xs">
                            {{ $user->phone ?? '--' }}
                        </td>

                        {{-- Joined --}}
                        <td class="px-4 py-3 text-xs text-gray-400 whitespace-nowrap">
                            {{ $user->created_at->format('d M Y') }}
                        </td>

                        {{-- Role --}}
                        <td class="px-4 py-3">
                            @php
                                $roleName = $user->roles->first()?->name ?? null;
                                $roleBadge = match($roleName) {
                                    'super_admin'     => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
                                    'engis_official'  => 'bg-engis-100 text-engis-700 dark:bg-engis-900/40 dark:text-engis-300',
                                    'enumerator'      => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                                    'revenue_officer' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                    'shop_owner'      => 'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300',
                                    default           => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                                };
                            @endphp
                            @if($roleName)
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $roleBadge }}">
                                {{ ucwords(str_replace('_', ' ', $roleName)) }}
                            </span>
                            @else
                            <span class="text-gray-400 text-xs">No role</span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="px-4 py-3">
                            <button wire:click="toggleActive({{ $user->id }})"
                                @if($user->id === auth()->id()) disabled @endif
                                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold transition-colors
                                    {{ $user->is_active
                                        ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300 hover:bg-green-200'
                                        : 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400 hover:bg-gray-200' }}
                                    disabled:cursor-not-allowed disabled:opacity-60">
                                <span class="w-1.5 h-1.5 rounded-full {{ $user->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </td>

                        {{-- Actions --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <button wire:click="openDetail({{ $user->id }})" title="View"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                <button wire:click="openEdit({{ $user->id }})" title="Edit"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                @if($user->id !== auth()->id())
                                <button wire:click="confirmDelete({{ $user->id }})" title="Delete"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                                @endif
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-16 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">No users found.</p>
                            @if($search || $filterRole || $filterStatus)
                            <button wire:click="$set('search',''); $set('filterRole',''); $set('filterStatus','')"
                                class="mt-2 text-xs text-engis-600 dark:text-engis-400 underline">Clear filters</button>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="flex items-center justify-between px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <span>Rows per page:</span>
                <select wire:model.live="perPage"
                    class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1">
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div>{{ $users->links() }}</div>
        </div>
    </div>
    {{-- End Users Table --}}
    @endif
    {{-- End Users Panel --}}

    {{-- Roles & Permissions Panel --}}
    @if($panel === 'roles' && $rolesMatrix)
    @php
        $matrixRoles = $rolesMatrix['roles'];
        $matrixPerms = $rolesMatrix['permissions'];
        $permGroups  = [
            'Market Management' => ['manage_markets','manage_lines','manage_categories'],
            'Enumeration'       => ['enumerate_shops'],
            'Billing'           => ['generate_bills'],
            'Payments'          => ['view_payments','process_payments','make_payments'],
            'Insurance'         => ['manage_insurance'],
            'Notifications'     => ['send_notifications'],
            'Reports'           => ['view_reports'],
            'Users'             => ['manage_users'],
            'Audit'             => ['audit_access'],
            'Shop Owner'        => ['view_own_bills','view_own_payments','view_own_receipts'],
        ];
    @endphp
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <div>
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Role Permissions Matrix</h2>
                <p class="text-xs text-gray-400 mt-0.5">Check which permissions each role has. Changes apply to both web and API guards.</p>
            </div>
            <button wire:click="saveRolePermissions" wire:loading.attr="disabled" wire:target="saveRolePermissions"
                class="flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors disabled:opacity-60">
                <span wire:loading.remove wire:target="saveRolePermissions">
                    <svg class="w-4 h-4 inline -mt-0.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Save Changes
                </span>
                <span wire:loading wire:target="saveRolePermissions">Saving...</span>
            </button>
        </div>

        {{-- Matrix Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400 w-56">Permission</th>
                        @foreach($matrixRoles as $role)
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide">
                            @php
                                $col = match($role->name) {
                                    'super_admin'     => 'text-purple-600 dark:text-purple-400',
                                    'engis_official'  => 'text-engis-600 dark:text-engis-400',
                                    'revenue_officer' => 'text-yellow-600 dark:text-yellow-400',
                                    'enumerator'      => 'text-blue-600 dark:text-blue-400',
                                    'shop_owner'      => 'text-orange-600 dark:text-orange-400',
                                    default           => 'text-gray-500',
                                };
                            @endphp
                            <span class="{{ $col }}">{{ ucwords(str_replace('_', ' ', $role->name)) }}</span>
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($permGroups as $groupLabel => $groupPerms)
                    {{-- Group header row --}}
                    <tr class="bg-gray-50/70 dark:bg-gray-900/30">
                        <td colspan="{{ $matrixRoles->count() + 1 }}" class="px-5 py-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">{{ $groupLabel }}</span>
                        </td>
                    </tr>
                    @foreach($groupPerms as $permName)
                    @if($matrixPerms->where('name', $permName)->first())
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-5 py-3">
                            <span class="text-sm text-gray-700 dark:text-gray-200">{{ ucwords(str_replace('_', ' ', $permName)) }}</span>
                            <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $permName }}</p>
                        </td>
                        @foreach($matrixRoles as $role)
                        <td class="px-4 py-3 text-center">
                            <input
                                type="checkbox"
                                wire:model="rolePermissions.{{ $role->id }}.{{ $permName }}"
                                class="w-4 h-4 rounded text-engis-600 border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:ring-engis-500 cursor-pointer"
                            >
                        </td>
                        @endforeach
                    </tr>
                    @endif
                    @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Footer save --}}
        <div class="flex justify-end px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
            <button wire:click="saveRolePermissions" wire:loading.attr="disabled" wire:target="saveRolePermissions"
                class="flex items-center gap-2 px-5 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors disabled:opacity-60">
                <span wire:loading.remove wire:target="saveRolePermissions">Save Changes</span>
                <span wire:loading wire:target="saveRolePermissions">Saving...</span>
            </button>
        </div>
    </div>
    @endif
    {{-- End Roles & Permissions Panel --}}

    {{-- Create / Edit Modal --}}
    @if($showForm)
    <div x-data x-on:keydown.escape.window="$wire.set('showForm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showForm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-lg bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">{{ $editingId ? 'Edit User' : 'Add User' }}</h2>
                <button wire:click="$set('showForm', false)" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-5 space-y-4">

                {{-- Name --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="form_name" placeholder="e.g. Chukwuemeka Obi"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    @error('form_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" wire:model="form_email" placeholder="user@example.com"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    @error('form_email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Phone --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Phone</label>
                    <input type="text" wire:model="form_phone" placeholder="e.g. +2348012345678"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    @error('form_phone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Role --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Role <span class="text-red-500">*</span></label>
                    <select wire:model="form_role"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        <option value="">-- Select Role --</option>
                        @foreach($roles as $role)
                        <option value="{{ $role->name }}">{{ ucwords(str_replace('_', ' ', $role->name)) }}</option>
                        @endforeach
                    </select>
                    @error('form_role') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                        Password
                        @if($editingId)<span class="text-xs font-normal text-gray-400 ml-1">(leave blank to keep current)</span>@else<span class="text-red-500">*</span>@endif
                    </label>
                    <input type="password" wire:model="form_password" placeholder="Min. 8 characters"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    @error('form_password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Active toggle --}}
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-200 dark:border-gray-700">
                    <div>
                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Active</p>
                        <p class="text-xs text-gray-400 mt-0.5">Inactive users cannot log in</p>
                    </div>
                    <button type="button" wire:click="$toggle('form_is_active')"
                        class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $form_is_active ? 'bg-engis-600' : 'bg-gray-300 dark:bg-gray-600' }}">
                        <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform {{ $form_is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                    </button>
                </div>

            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showForm', false)"
                    class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button wire:click="saveUser" wire:loading.attr="disabled" wire:target="saveUser"
                    class="px-5 py-2 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveUser">{{ $editingId ? 'Save Changes' : 'Create User' }}</span>
                    <span wire:loading wire:target="saveUser">Saving...</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- End Create / Edit Modal --}}

    {{-- Delete Confirm Modal --}}
    @if($showDeleteConfirm)
    @php $deleteUser = $deleteId ? \App\Models\User::find($deleteId) : null; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDeleteConfirm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showDeleteConfirm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-sm bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            {{-- Body --}}
            <div class="px-6 py-6 text-center space-y-3">
                <div class="flex items-center justify-center w-14 h-14 mx-auto rounded-full bg-red-100 dark:bg-red-900/30">
                    <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h3 class="text-base font-bold text-gray-800 dark:text-gray-100">Delete User?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    You are about to permanently delete
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $deleteUser?->name ?? 'this user' }}</span>.
                    This action cannot be undone.
                </p>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-center gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showDeleteConfirm', false)"
                    class="px-5 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button wire:click="deleteUser" wire:loading.attr="disabled" wire:target="deleteUser"
                    class="px-5 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="deleteUser">Delete</span>
                    <span wire:loading wire:target="deleteUser">Deleting...</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- End Delete Confirm Modal --}}

    {{-- User Detail Slide-over --}}
    @if($showDetail && $detailUser)
    @php $u = $detailUser; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDetail', false)" class="fixed inset-0 z-40 flex items-start justify-end">
        <div wire:click="$set('showDetail', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-md h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-engis-100 dark:bg-engis-900/40 flex items-center justify-center text-base font-bold text-engis-600 dark:text-engis-400 shrink-0">
                        {{ strtoupper(substr($u->name, 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">{{ $u->name }}</h2>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $u->email }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button wire:click="openEdit({{ $u->id }})"
                        class="px-3 py-1.5 text-xs font-semibold bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800 rounded-lg hover:bg-yellow-100 transition-colors">
                        Edit
                    </button>
                    <button wire:click="$set('showDetail', false)" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Body --}}
            <div class="flex-1 overflow-y-auto p-6 space-y-5">

                {{-- Status badge --}}
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold
                        {{ $u->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300' : 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $u->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                        {{ $u->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    @php
                        $roleName = $u->roles->first()?->name ?? null;
                        $roleBadge = match($roleName) {
                            'super_admin'     => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
                            'engis_official'  => 'bg-engis-100 text-engis-700 dark:bg-engis-900/40 dark:text-engis-300',
                            'enumerator'      => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                            'revenue_officer' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                            'shop_owner'      => 'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300',
                            default           => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                        };
                    @endphp
                    @if($roleName)
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $roleBadge }}">
                        {{ ucwords(str_replace('_', ' ', $roleName)) }}
                    </span>
                    @endif
                </div>

                {{-- Profile info --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Profile</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400 dark:text-gray-500">Email</dt>
                            <dd class="font-medium text-gray-800 dark:text-gray-100">{{ $u->email }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400 dark:text-gray-500">Phone</dt>
                            <dd class="text-gray-700 dark:text-gray-200 font-mono">{{ $u->phone ?? '--' }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400 dark:text-gray-500">Joined</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $u->created_at->format('d M Y, H:i') }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400 dark:text-gray-500">Last Updated</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $u->updated_at->format('d M Y, H:i') }}</dd>
                        </div>
                        @if($u->email_verified_at)
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400 dark:text-gray-500">Email Verified</dt>
                            <dd class="text-green-600 dark:text-green-400">{{ $u->email_verified_at->format('d M Y') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                {{-- Permissions --}}
                @if($u->getAllPermissions()->isNotEmpty())
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Permissions ({{ $u->getAllPermissions()->count() }})</h3>
                    </div>
                    <div class="p-4 flex flex-wrap gap-1.5">
                        @foreach($u->getAllPermissions() as $permission)
                        <span class="inline-flex px-2 py-0.5 rounded-md text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                            {{ str_replace('_', ' ', $permission->name) }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Quick actions --}}
                @if($u->id !== auth()->id())
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Quick Actions</h3>
                    </div>
                    <div class="p-4 space-y-2">
                        <button wire:click="toggleActive({{ $u->id }})"
                            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl border transition-colors text-left
                                {{ $u->is_active
                                    ? 'border-red-200 dark:border-red-800 hover:bg-red-50 dark:hover:bg-red-900/20 text-red-600 dark:text-red-400'
                                    : 'border-green-200 dark:border-green-800 hover:bg-green-50 dark:hover:bg-green-900/20 text-green-600 dark:text-green-400' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                @if($u->is_active)
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                @else
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                @endif
                            </svg>
                            <span class="text-sm font-medium">{{ $u->is_active ? 'Deactivate User' : 'Activate User' }}</span>
                        </button>
                        <button wire:click="confirmDelete({{ $u->id }}); $set('showDetail', false)"
                            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl border border-red-200 dark:border-red-800 hover:bg-red-50 dark:hover:bg-red-900/20 text-red-600 dark:text-red-400 transition-colors text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span class="text-sm font-medium">Delete User</span>
                        </button>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
    @endif
    {{-- End User Detail Slide-over --}}

</div>

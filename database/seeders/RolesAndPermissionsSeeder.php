<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * All system permissions as defined in IMERMS spec.
     */
    private array $permissions = [
        // Enumeration
        'enumerate_shops',
        // Market management
        'manage_markets',
        'manage_lines',
        'manage_categories',
        // Billing
        'generate_bills',
        // Payments
        'view_payments',
        'process_payments',
        // Insurance
        'manage_insurance',
        // Notifications
        'send_notifications',
        // Reports
        'view_reports',
        // Users
        'manage_users',
        // Audit
        'audit_access',
        // Shop owner self-service
        'view_own_bills',
        'view_own_payments',
        'view_own_receipts',
        'make_payments',
    ];

    /**
     * Role → permission mapping per IMERMS spec.
     */
    private array $rolePermissions = [
        'super_admin' => '*', // all permissions

        'engis_official' => [
            'enumerate_shops',
            'manage_markets',
            'manage_lines',
            'manage_categories',
            'view_reports',
            'audit_access',
        ],

        'revenue_officer' => [
            'generate_bills',
            'view_payments',
            'process_payments',
            'manage_insurance',
            'send_notifications',
            'view_reports',
        ],

        'enumerator' => [
            'enumerate_shops',
        ],

        'shop_owner' => [
            'view_own_bills',
            'view_own_payments',
            'view_own_receipts',
            'make_payments',
        ],
    ];

    public function run(): void
    {
        // Clear cached permissions
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Create all permissions
        foreach ($this->permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['name' => $permission, 'guard_name' => 'web']
            );
            // Also create for API guard (Sanctum)
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'sanctum'],
                ['name' => $permission, 'guard_name' => 'sanctum']
            );
        }

        // Create roles and assign permissions
        foreach ($this->rolePermissions as $roleName => $perms) {
            // Web guard role
            $webRole = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            // API guard role
            $apiRole = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'sanctum']);

            if ($perms === '*') {
                $allWebPerms = Permission::where('guard_name', 'web')->get();
                $allApiPerms = Permission::where('guard_name', 'sanctum')->get();
                $webRole->syncPermissions($allWebPerms);
                $apiRole->syncPermissions($allApiPerms);
            } else {
                $webRole->syncPermissions(
                    Permission::whereIn('name', $perms)->where('guard_name', 'web')->get()
                );
                $apiRole->syncPermissions(
                    Permission::whereIn('name', $perms)->where('guard_name', 'sanctum')->get()
                );
            }
        }

        $this->seedDemoUsers();

        $this->command->info('✓ Roles and permissions seeded for web + sanctum guards.');
    }

    private function seedDemoUsers(): void
    {
        $users = [
            [
                'name'     => 'Super Administrator',
                'email'    => 'admin@imerms.gov.ng',
                'phone'    => '08000000001',
                'password' => Hash::make('Admin@1234'),
                'role'     => 'super_admin',
            ],
            [
                'name'     => 'ENGIS Official',
                'email'    => 'official@imerms.gov.ng',
                'phone'    => '08000000002',
                'password' => Hash::make('Official@1234'),
                'role'     => 'engis_official',
            ],
            [
                'name'     => 'Revenue Officer',
                'email'    => 'officer@imerms.gov.ng',
                'phone'    => '08000000003',
                'password' => Hash::make('Officer@1234'),
                'role'     => 'revenue_officer',
            ],
            [
                'name'     => 'Field Enumerator',
                'email'    => 'enumerator@imerms.gov.ng',
                'phone'    => '08000000004',
                'password' => Hash::make('Enum@1234'),
                'role'     => 'enumerator',
            ],
            [
                'name'     => 'Demo Shop Owner',
                'email'    => 'shopowner@imerms.gov.ng',
                'phone'    => '08000000005',
                'password' => Hash::make('Shop@1234'),
                'role'     => 'shop_owner',
            ],
        ];

        foreach ($users as $data) {
            $role = $data['role'];
            unset($data['role']);

            $user = User::firstOrCreate(['email' => $data['email']], $data);

            // Assign both web and sanctum guard roles
            $user->assignRole(Role::where('name', $role)->where('guard_name', 'web')->first());
        }

        $this->command->info('✓ Demo users seeded for all 5 roles.');
    }
}

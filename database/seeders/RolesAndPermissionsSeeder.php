<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * @var array<string, array<int, string>>
     */
    private array $rolePermissions = [
        'super-admin' => ['*'],
        'ams-admin' => [
            'users.manage',
            'roles.manage',
            'assets.view',
            'assets.create',
            'assets.update',
            'assets.delete',
            'tickets.view',
            'tickets.create',
            'tickets.update',
            'tickets.assign',
            'tickets.close',
            'work-orders.view',
            'work-orders.create',
            'work-orders.update',
            'inventory.view',
            'inventory.manage',
            'suppliers.manage',
            'reports.view',
        ],
        'maintenance-manager' => [
            'assets.view',
            'assets.update',
            'tickets.view',
            'tickets.update',
            'tickets.assign',
            'tickets.close',
            'work-orders.view',
            'work-orders.create',
            'work-orders.update',
            'inventory.view',
            'inventory.manage',
            'reports.view',
        ],
        'technician' => [
            'assets.view',
            'tickets.view',
            'tickets.update',
            'work-orders.view',
            'work-orders.update',
            'inventory.view',
        ],
        'requester' => [
            'tickets.create',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect($this->rolePermissions)
            ->flatten()
            ->reject(fn (string $permission): bool => $permission === '*')
            ->unique()
            ->values();

        $permissions->each(fn (string $permission): Permission => Permission::findOrCreate($permission, 'web'));

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->rolePermissions as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName, 'web');

            if ($rolePermissions === ['*']) {
                $role->syncPermissions($permissions);

                continue;
            }

            $role->syncPermissions($rolePermissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}

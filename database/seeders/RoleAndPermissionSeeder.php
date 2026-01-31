<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Enums\UserRole;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view stores',
            'create stores',
            'edit stores',
            'delete stores',
            'view transactions',
            'create transactions',
            'view reports',
            'manage users',
            'view products',
            'manage products',
            'view operational costs',
            'create operational costs',
            'edit operational costs',
            'check attendance',
            'view own transactions',
            'create orders',
            'view own orders',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        foreach (UserRole::cases() as $roleEnum) {
    $role = Role::firstOrCreate([
        'name' => $roleEnum->value,
        'guard_name' => 'web',
    ]);

    $rolePermissions = $roleEnum->permissions();

    if (in_array('*', $rolePermissions)) {
        $role->syncPermissions(Permission::all());
    } else {
        $role->syncPermissions($rolePermissions);
    }
}

    }
}
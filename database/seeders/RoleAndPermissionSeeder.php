<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar cache de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos base
        $permissions = [
            'manage posts',
            'create posts',
            'edit posts',
            'delete posts',
            'publish posts',
            'manage comments',
            'delete comments',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Crear roles y asignar permisos
        Role::create(['name' => 'admin'])->givePermissionTo(Permission::all());

        Role::create(['name' => 'moderator'])->givePermissionTo([
            'manage posts',
            'edit posts',
            'delete posts',
            'publish posts',
            'manage comments',
            'delete comments',
        ]);

        Role::create(['name' => 'author'])->givePermissionTo([
            'create posts',
            'edit posts',
            'delete posts',
        ]);

        Role::create(['name' => 'user']);
    }
}

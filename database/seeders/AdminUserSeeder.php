<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@blog.com'],
            [
                'name' => 'Administrador Inicial',
                'password' => Hash::make('password'),
            ]
        );

        // Asegurar que tenga el rol admin
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }
    }
}

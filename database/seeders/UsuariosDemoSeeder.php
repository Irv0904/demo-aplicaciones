<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosDemoSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@mercapanama.test'],
            [
                'name' => 'Súper Administrador',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->syncRoles(['super-admin']);

        $inspector = User::firstOrCreate(
            ['email' => 'inspector@mercapanama.test'],
            [
                'name' => 'Inspector de Calidad',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $inspector->syncRoles(['inspector']);
    }
}

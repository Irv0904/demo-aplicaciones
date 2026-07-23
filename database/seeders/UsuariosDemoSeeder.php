<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosDemoSeeder extends Seeder
{
    public function run(): void
    {
        $tecnico = User::firstOrCreate(
            ['email' => 'admin@mercapanama.test'],
            [
                'name' => 'Técnico',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $tecnico->syncRoles(['tecnico']);

        $administrador = User::firstOrCreate(
            ['email' => 'administrador@mercapanama.test'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $administrador->syncRoles(['administrador']);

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

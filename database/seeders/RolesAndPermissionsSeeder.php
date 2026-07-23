<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permisos = [
            'gestionar-catalogos',
            'gestionar-usuarios',
            'ver-listado-completo',
            'crear-inspeccion',
            'crear-incidencia',
            'exportar-pdf',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        $tecnico = Role::firstOrCreate(['name' => 'tecnico', 'guard_name' => 'web']);
        $tecnico->syncPermissions($permisos);

        $administrador = Role::firstOrCreate(['name' => 'administrador', 'guard_name' => 'web']);
        $administrador->syncPermissions([
            'gestionar-catalogos',
            'ver-listado-completo',
            'crear-inspeccion',
            'crear-incidencia',
            'exportar-pdf',
        ]);

        $inspector = Role::firstOrCreate(['name' => 'inspector', 'guard_name' => 'web']);
        $inspector->syncPermissions([
            'crear-inspeccion',
            'crear-incidencia',
            'exportar-pdf',
        ]);
    }
}

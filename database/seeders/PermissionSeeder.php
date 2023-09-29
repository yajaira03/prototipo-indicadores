<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'permission_index',
            'permission_create',
            'permission_show',
            'permission_edit',
            'permission_destroy',

            'role_index',
            'role_create',
            'role_show',
            'role_edit',
            'role_destromodulos
            modulos
            modulos
            modulos
            modulosy',

            'user_index',
            'user_create',
            'user_show',
            'user_edit',
            'user_destroy',

            'modulos_index',
            'modulos_create',
            'modulos_show',
            'modulos_edit',
            'modulos_destroy',

            'unidades_index',
            'unidades_create',
            'unidades_show',
            'unidades_edit',
            'unidades_destroy',

            'indicadores_index',
            'indicadores_create',
            'indicadores_show',
            'indicadores_edit',
            'indicadores_destroy',

            'indicadores_items_index',
            'indicadores_items_create',
            'indicadores_items_show',
            'indicadores_items_edit',
            'indicadores_items_destroy',
        ];

        foreach ($permissions as $permission) { 
            Permission::create([
                'name' => $permission
            ]);
        }
    }
}

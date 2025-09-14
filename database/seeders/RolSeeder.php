<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->crearRoles();
        $this->asignarRol();
    }

    public function crearRoles()
    {
        Role::updateOrCreate([
            'name' => User::ROL_SUPER_ADMINISTRADOR,
        ],[
            // 'nombre' => 'Super Administrador',
            'guard_name' => 'web',
        ]);

        Role::updateOrCreate([
            'name' => User::ROL_ADMINISTRADOR,
        ],[
            // 'nombre' => 'Administrador',
            'guard_name' => 'web',
        ]);

        Role::updateOrCreate([
            'name' => User::ROL_CLIENTE,
        ],[
            // 'nombre' => 'Cliente',
            'guard_name' => 'web',
        ]);

        Role::updateOrCreate([
            'name' => User::ROL_RECOLECTOR,
        ],[
            // 'nombre' => 'Recolector',
            'guard_name' => 'web',
        ]);
    }

    public function asignarRol()
    {
        User::find(1)->assignRole(User::ROL_SUPER_ADMINISTRADOR);
        User::find(2)->assignRole(User::ROL_RECOLECTOR);
        User::find(3)->assignRole(User::ROL_CLIENTE);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $role = [
            ['name' => 'Administrador'],
            ['name' => 'Instalador'],
            ['name' => 'Cliente'],
        ];

        // Insertar los roles en la base de datos
        Role::insert($role);

        User::factory()->create([
            'firstname' => 'Arnoldo',
            'lastname' => 'Hernandez',
            'role_id' => 1,
            'email' => 'arnoldohernandez758@skylink.com',
            'password' => bcrypt('skylink4'), // Asegúrate de proporcionar una contraseña encriptada
        ]);

    }
}

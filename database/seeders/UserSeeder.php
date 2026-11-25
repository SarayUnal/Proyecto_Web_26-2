<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $estudiante = Role::where('nombre', 'Estudiante')->firstOrFail();
        $profesor = Role::where('nombre', 'Profesor')->firstOrFail();
        $direccion = Role::where('nombre', 'Dirección')->firstOrFail();

        $usuarios = [
            [
                'id_rol' => $direccion->id,
                'login' => 'direccion',
                'email' => 'direccion@unal.edu.co',
            ],
            [
                'id_rol' => $profesor->id,
                'login' => 'profesor',
                'email' => 'profesor@unal.edu.co',
            ],
            [
                'id_rol' => $estudiante->id,
                'login' => 'estudiante',
                'email' => 'estudiante@unal.edu.co',
            ],
        ];

        foreach ($usuarios as $datos) {
            $user = User::firstOrNew([
                'login' => $datos['login']
            ]);

            $user->id_rol = $datos['id_rol'];
            $user->email = $datos['email'];
            $user->password = Hash::make('Sige12345');

            $user->save();
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $rol = Role::where('nombre', 'Estudiante')->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Estudiante 1: Nadia Eichmann Kerluke
        |--------------------------------------------------------------------------
        */

        $usuarioNadia = User::firstOrNew([
            'login' => 'neichmann'
        ]);

        $usuarioNadia->id_rol = $rol->id;
        $usuarioNadia->email = 'neichmann@unal.edu.co';
        $usuarioNadia->password = Hash::make('39412482774');
        $usuarioNadia->save();

        DB::table('students')->updateOrInsert(
            ['id_usuario' => $usuarioNadia->id],
            [
                'documento' => '39412482774',
                'nombre' => 'Nadia',
                'primer_apellido' => 'Eichmann',
                'segundo_apellido' => 'Kerluke',

                'fecha_nacimiento' => null,
                'sexo' => 'Femenino',
                'genero' => null,
                'acceso' => 'Examen de Admisión',
                'subacceso' => 'No aplica',
                'estrato' => null,
                'PBM' => null,
                'matriculas' => 5,
                'tipo_colegio' => null,
                'ano_terminacion_colegio' => null,
                'estado' => 'Activo',

                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Estudiante 2: Luella Keeling Wehner
        |--------------------------------------------------------------------------
        */

        $usuarioLuella = User::firstOrNew([
            'login' => 'lkeeling'
        ]);

        $usuarioLuella->id_rol = $rol->id;
        $usuarioLuella->email = 'lkeeling@unal.edu.co';
        $usuarioLuella->password = Hash::make('79203490247');
        $usuarioLuella->save();

        DB::table('students')->updateOrInsert(
            ['id_usuario' => $usuarioLuella->id],
            [
                'documento' => '79203490247',
                'nombre' => 'Luella',
                'primer_apellido' => 'Keeling',
                'segundo_apellido' => 'Wehner',

                'fecha_nacimiento' => null,
                'sexo' => 'Femenino',
                'genero' => null,
                'acceso' => 'Examen de Admisión',
                'subacceso' => 'No aplica',
                'estrato' => null,
                'PBM' => null,
                'matriculas' => 4,
                'tipo_colegio' => null,
                'ano_terminacion_colegio' => null,
                'estado' => 'Activo',

                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}

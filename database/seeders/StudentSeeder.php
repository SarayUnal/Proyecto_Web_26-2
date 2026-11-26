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

        // Crear o actualizar el usuario
        $usuario = User::firstOrNew([
            'login' => 'amalia'
        ]);

        $usuario->id_rol = $rol->id;
        $usuario->email = 'amalia@sige.com';
        $usuario->password = Hash::make('Sige12345');
        $usuario->save();

        // Crear o actualizar el perfil del estudiante
        DB::table('students')->updateOrInsert(
            ['id_usuario' => $usuario->id],
            [
                'documento' => '83192944485',
                'nombre' => 'Amalia',
                'primer_apellido' => 'Torphy',
                'segundo_apellido' => 'Dooley',

                // Datos personales de ejemplo
                'fecha_nacimiento' => '2003-05-15',
                'sexo' => 'Femenino',
                'genero' => 'Mujer',
                'acceso' => 'Examen de Admisión',
                'subacceso' => 'No aplica',
                'estrato' => 3,
                'PBM' => 45.50,
                'matriculas' => 11,
                'tipo_colegio' => 'OFI',
                'ano_terminacion_colegio' => 2020,
                'estado' => 'Activo',

                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
        // Crear o actualizar el usuario de Luis
$usuarioLuis = User::firstOrNew([
    'login' => 'lcrist'
]);

$usuarioLuis->id_rol = $rol->id;
$usuarioLuis->email = 'lcrist@unal.edu.co';
$usuarioLuis->password = Hash::make('35296169814');
$usuarioLuis->save();

// Crear o actualizar el perfil de Luis
DB::table('students')->updateOrInsert(
    ['id_usuario' => $usuarioLuis->id],
    [
        'documento' => '35296169814',
        'nombre' => 'Luis',
        'primer_apellido' => 'Herman',
        'segundo_apellido' => 'Crist',

        // Datos personales de ejemplo
        'fecha_nacimiento' => '2002-03-23',
        'sexo' => 'Masculino',
        'genero' => 'Hombre',
        'acceso' => 'Examen de Admisión',
        'subacceso' => 'Regular',
        'estrato' => 3,
        'PBM' => 0,
        'matriculas' => 11,
        'tipo_colegio' => 'OFI',
        'ano_terminacion_colegio' => 2020,
        'estado' => 'Activo',

        'updated_at' => now(),
        'created_at' => now(),
    ]
);
    }
}

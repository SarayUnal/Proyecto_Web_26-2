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

        $usuario = User::firstOrNew([
            'login' => 'estudiante'
        ]);

        $usuario->id_rol = $rol->id;
        $usuario->email = 'estudiante@sige.com';
        $usuario->password = Hash::make('Sige12345');
        $usuario->save();

        DB::table('students')->updateOrInsert(
            ['id_usuario' => $usuario->id],
            [
                'documento' => '1000000001',
                'nombre' => 'Laura',
                'primer_apellido' => 'Martínez',
                'segundo_apellido' => 'López',
                'fecha_nacimiento' => '2003-05-15',
                'sexo' => 'Femenino',
                'genero' => 'Mujer',
                'acceso' => 'Examen de Admisión',
                'subacceso' => 'No aplica',
                'estrato' => 3,
                'PBM' => 45.50,
                'matriculas' => 5,
                'tipo_colegio' => 'OFI',
                'ano_terminacion_colegio' => 2020,
                'estado' => 'Activo',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}

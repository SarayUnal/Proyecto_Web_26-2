<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class DirectionSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = User::where('login', 'direccion')->firstOrFail();

        DB::table('directions')->updateOrInsert(
            ['id_usuario' => $usuario->id],
            [
                'nombre' => 'Dirección SIGE',
                'correo' => $usuario->email,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}

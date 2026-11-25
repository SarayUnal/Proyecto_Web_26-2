<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = User::where('login', 'profesor')->firstOrFail();

        DB::table('teachers')->updateOrInsert(
            ['id_usuario' => $usuario->id],
            [
                'first_name' => 'Carlos',
                'last_name' => 'Gómez',
                'second_name' => 'Andrés',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}

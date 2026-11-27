<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->integer('edad')->nullable()->after('fecha_nacimiento');
        });

        DB::statement('ALTER TABLE students MODIFY fecha_nacimiento DATE NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE students MODIFY fecha_nacimiento DATE NOT NULL');

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('edad');
        });
    }
};

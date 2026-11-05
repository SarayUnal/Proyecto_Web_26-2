<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_usuario')->unique()->constrained('users');
            $table->string('documento')->unique();
            $table->string('nombre');
            $table->string('primer_apellido');
            $table->string('segundo_apellido')->nullable();
            $table->date('fecha_nacimiento');
            $table->string('sexo');
            $table->string('genero')->nullable();
            $table->string('acceso');
            $table->string('subacceso')->nullable();
            $table->integer('estrato')->nullable();
            $table->decimal('PBM', 10, 2)->nullable();
            $table->integer('matriculas')->nullable();
            $table->string('tipo_colegio')->nullable();
            $table->year('ano_terminacion_colegio')->nullable();
            $table->string('estado')->default('Activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
Schema::create('students', function (Blueprint $table) {
    $table->id();
    $table->foreignId('id_usuario')->constrained('users');

    $table->string('nombre');
    $table->string('apellidos');
    $table->date('fecha_nacimiento');
    $table->string('sexo');
    $table->string('genero')->nullable();
    $table->string('correo');
    $table->string('login');
    $table->string('acceso');
    $table->string('subacceso')->nullable();
    $table->string('estado');
    $table->integer('estrato');
    $table->decimal('PBM');
    $table->integer('matriculas');
    $table->string('tipo_colegio');
    $table->year('ano_terminacion_colegio');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('students');
    }
};

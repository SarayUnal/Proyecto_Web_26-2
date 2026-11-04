
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            // Relación con el usuario que inicia sesión
            $table->foreignId('id_usuario')
                  ->unique()
                  ->constrained('users');

            // Datos personales
            $table->string('documento')->unique();
            $table->string('nombre');
            $table->string('primer_apellido');
            $table->string('segundo_apellido')->nullable();
            $table->integer('edad')->nullable();
            $table->string('sexo');
            $table->string('genero')->nullable();

            // Información de admisión
            $table->string('acceso');
            $table->string('subacceso')->nullable();

            // Información socioeconómica y académica
            $table->integer('estrato')->nullable();
            $table->decimal('PBM', 10, 2)->nullable();
            $table->integer('matriculas')->nullable();
            $table->string('tipo_colegio')->nullable();
            $table->year('ano_terminacion_colegio')->nullable();

            // Estado del estudiante
            $table->string('estado')->default('Activo');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('students');
    }
};

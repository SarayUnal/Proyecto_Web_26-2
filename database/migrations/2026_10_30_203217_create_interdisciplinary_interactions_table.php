<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interdisciplinary_interactions', function (Blueprint $table) {

            $table->id();

            // Estudiante al que pertenece el registro
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->cascadeOnDelete();

            // Identifica la sección a la que pertenece
            // internships, research, sports_culture, events,
            // publications o affiliations
            $table->string('tipo_seccion');

            // Información general
            $table->string('tipo')->nullable();
            $table->string('nombre')->nullable();
            $table->text('descripcion')->nullable();

            // Información de pasantías y convenios
            $table->string('alcance')->nullable();
            $table->string('institucion')->nullable();
            $table->text('objeto')->nullable();
            $table->string('convenio_apoyo')->nullable();

            // Información de participación
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->string('docente_relacionado')->nullable();
            $table->string('participacion')->nullable();

            // Información de eventos
            $table->string('modalidad')->nullable();
            $table->string('ciudad')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interdisciplinary_interactions');
    }
};

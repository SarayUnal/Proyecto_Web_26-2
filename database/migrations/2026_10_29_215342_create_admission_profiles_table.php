
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crear la tabla de perfiles de ingreso
    public function up(): void
    {
        Schema::create('admission_profiles', function (Blueprint $table) {

            $table->id();

            // Relación con el estudiante
            $table->foreignId('student_id')
                ->unique()
                ->constrained('students')
                ->restrictOnDelete();

            // Información académica de ingreso
            $table->string('school')->nullable();
            $table->decimal('saber11_score', 8, 2)->nullable();
            $table->decimal('admission_score', 8, 2)->nullable();
            $table->unsignedInteger('admission_rank')->nullable();

            // Lugar de procedencia
            $table->string('origin_city')->nullable();
            $table->string('origin_department')->nullable();

            // Información complementaria del estudiante
            $table->text('oso_results')->nullable();
            $table->text('mental_health')->nullable();
            $table->text('physical_health')->nullable();
            $table->string('disability')->nullable();
            $table->text('pathologies')->nullable();
            $table->text('formal_hobby')->nullable();
            $table->text('saberpro_results')->nullable();

            // Fechas de registro
            $table->date('pathologies_registration_date')->nullable();
            $table->date('saberpro_date')->nullable();

            $table->timestamps();
        });
    }

    // Eliminar la tabla si se revierte la migración
    public function down(): void
    {
        Schema::dropIfExists('admission_profiles');
    }
};

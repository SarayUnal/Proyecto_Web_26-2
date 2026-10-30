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
 public function up(): void
{
    Schema::create('admission_profiles', function (Blueprint $table) {
        $table->id();

        // Relación con el estudiante
        $table->foreignId('student_id')
            ->unique()
            ->constrained('students')
            ->cascadeOnDelete();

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
        $table->boolean('disability')->nullable();
        $table->text('pathologies')->nullable();

        // Fechas de registro
        $table->date('pathologies_registration_date')->nullable();
        $table->date('saberpro_date')->nullable();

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
        Schema::dropIfExists('admission_profiles');
    }
};

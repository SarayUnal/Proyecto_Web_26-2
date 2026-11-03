
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('theses', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->foreignId('student_id')->constrained('students');
            $table->foreignId('director_id')->constrained('teachers');
            $table->foreignId('co_director_id')->nullable()->constrained('teachers');

            // Información del trabajo de grado
            $table->string('modalidad');
            $table->string('titulo')->nullable();
            $table->date('fecha_aprobacion')->nullable();
            $table->string('estado')->nullable();
            $table->string('periodo')->nullable();
            $table->text('repositorio')->nullable();

            // Información de posgrado
            $table->string('posgrado')->nullable();
            $table->string('periodo_admision')->nullable();
            $table->integer('creditos_cursados')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('theses');
    }
};

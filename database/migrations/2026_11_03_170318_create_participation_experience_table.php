<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('participation_experience', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('student_id');
        $table->unsignedBigInteger('interdisciplinary_interaction_id');

        $table->timestamps();

        $table->foreign('student_id')
              ->references('id')
              ->on('students');

        $table->foreign('interdisciplinary_interaction_id', 'pe_interaction_fk')
              ->references('id')
              ->on('interdisciplinary_interactions');
    });
}

public function down(): void
{
    Schema::dropIfExists('participation_experience');
}
};

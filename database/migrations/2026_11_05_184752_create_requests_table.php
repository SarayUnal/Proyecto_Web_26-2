
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('requests')) {

            Schema::create('requests', function (Blueprint $table) {
                $table->id();

                $table->foreignId('student_id')
                    ->constrained('students')
                    ->onDelete('cascade');

                $table->foreignId('direction_id')
                    ->nullable()
                    ->constrained('directions')
                    ->nullOnDelete();

                $table->string('tipo');
                $table->text('descripcion');
                $table->string('soportes')->nullable();
                $table->text('decision')->nullable();
                $table->string('acta')->nullable();
                $table->text('observaciones')->nullable();

                $table->timestamps();
            });

        } else {

            Schema::table('requests', function (Blueprint $table) {
                $table->foreign('direction_id')
                    ->references('id')
                    ->on('directions')
                    ->nullOnDelete();
            });

        }
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};

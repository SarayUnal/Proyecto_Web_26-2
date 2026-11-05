<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_support', function (Blueprint $table) {
            $table->id();

            $table->foreignId('request_id')
                ->constrained('requests')
                ->cascadeOnDelete();

            $table->foreignId('support_id')
                ->constrained('supports')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['request_id', 'support_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_support');
    }
};

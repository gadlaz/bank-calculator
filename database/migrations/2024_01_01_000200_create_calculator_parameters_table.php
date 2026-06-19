<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculator_parameters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculator_id')->constrained()->cascadeOnDelete();
            $table->string('key');
            $table->string('label');
            $table->decimal('value', 15, 4)->default(0);
            $table->string('unit')->nullable();
            $table->timestamps();

            $table->unique(['calculator_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculator_parameters');
    }
};

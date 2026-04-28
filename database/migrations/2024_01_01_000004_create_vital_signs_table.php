<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vital_signs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->unique()->constrained()->cascadeOnDelete();
            $table->integer('tension_systolique')->nullable();
            $table->integer('tension_diastolique')->nullable();
            $table->decimal('poids', 5, 2)->nullable();
            $table->integer('taille')->nullable();
            $table->decimal('temperature', 4, 1)->nullable();
            $table->integer('pouls')->nullable();
            $table->integer('saturation')->nullable();
            $table->decimal('imc', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vital_signs');
    }
};

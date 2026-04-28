<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->index();
            $table->string('prenom');
            $table->date('date_naissance')->nullable();
            $table->string('cin')->unique()->nullable()->index();
            $table->string('telephone')->nullable()->index();
            $table->string('email')->nullable();
            $table->enum('sexe', ['M', 'F', 'Autre'])->default('M');
            $table->enum('groupe_sanguin', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->nullable();
            $table->text('adresse')->nullable();
            $table->text('antecedents')->nullable();
            $table->text('allergies')->nullable();
            $table->foreignId('medecin_traitant_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};

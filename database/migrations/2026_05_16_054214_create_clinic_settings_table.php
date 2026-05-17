<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Valeurs par défaut
        $defaults = [
            ['key' => 'doctor_name_fr',       'value' => 'Dr. Ala-eddine MOUQLA'],
            ['key' => 'doctor_title_fr',      'value' => 'MEDECIN GENERALISTE'],
            ['key' => 'doctor_qual1_fr',      'value' => 'Lauréat de la faculté de médecine et de pharmacie RABAT'],
            ['key' => 'doctor_qual2_fr',      'value' => 'D.I.U Maladies sexuellement transmissibles'],
            ['key' => 'doctor_qual3_fr',      'value' => 'Agréé pour la visite du permis de conduire'],
            ['key' => 'doctor_qual4_fr',      'value' => 'Ex médecin colonel des Forces armées royales'],
            ['key' => 'clinic_city',          'value' => 'Oujda'],
            ['key' => 'clinic_address',       'value' => 'Lazaret , Boulevard Ennarjis n°29, en face café Abdou , Oujda'],
            ['key' => 'clinic_phone_fix',     'value' => '0536740210'],
            ['key' => 'clinic_phone_gsm',     'value' => '0624622704'],
        ];

        foreach ($defaults as $row) {
            DB::table('clinic_settings')->insert(array_merge($row, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('clinic_settings');
    }
};

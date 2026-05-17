<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use App\Models\VitalSign;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Utilisateurs ───────────────────────────────────────────────
        $medecin = User::create([
            'name'       => 'Dr. Martin Dupont',
            'email'      => 'dr.martin@easyclinique.ma',
            'password'   => Hash::make('password'),
            'role'       => 'medecin',
            'specialite' => 'Médecine générale',
            'rpps'       => '10003456789',
        ]);

        $secretaire = User::create([
            'name'     => 'Sophie Bernard',
            'email'    => 'secretaire@easyclinique.ma',
            'password' => Hash::make('password'),
            'role'     => 'secretaire',
        ]);

        $infirmier = User::create([
            'name'     => 'Marie Laurent',
            'email'    => 'infirmier@easyclinique.ma',
            'password' => Hash::make('password'),
            'role'     => 'infirmier',
        ]);

        $admin = User::create([
            'name'     => 'Admin Cabinet',
            'email'    => 'admin@easyclinique.ma',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ─── 30 Patients ────────────────────────────────────────────────
        $patients = Patient::factory(30)->create([
            'medecin_traitant_id' => $medecin->id,
        ]);

        // ─── 60 Rendez-vous sur 2 mois ──────────────────────────────────
        $statuts = ['en_attente', 'confirme', 'termine', 'annule'];
        $motifs  = [
            'Suivi diabète',
            'Renouvellement ordonnance',
            'Consultation de routine',
            'Douleurs abdominales',
            'Bilan de santé annuel',
            'Suivi hypertension',
            'Toux persistante',
            'Suivi post-opératoire',
            'Fièvre et fatigue',
            'Vaccination',
        ];

        $appointments = collect();
        for ($i = 0; $i < 60; $i++) {
            $daysOffset = rand(-30, 30);
            $hour = rand(8, 17);
            $minute = [0, 15, 30, 45][rand(0, 3)];
            $dateHeure = now()->addDays($daysOffset)->setTime($hour, $minute);

            $ap = Appointment::create([
                'patient_id'    => $patients->random()->id,
                'user_id'       => $medecin->id,
                'date_heure'    => $dateHeure,
                'motif'         => $motifs[array_rand($motifs)],
                'statut'        => $daysOffset < 0 ? 'termine' : $statuts[array_rand($statuts)],
                'duree_minutes' => [15, 20, 30, 45, 60][rand(0, 4)],
            ]);
            $appointments->push($ap);
        }

        // ─── 20 Consultations avec constantes vitales et ordonnances ────
        $medicaments = [
            ['Amoxicilline 500mg', '1 gélule 3 fois/jour', '7 jours'],
            ['Paracétamol 1000mg', '1 comprimé toutes les 6h si douleur', '5 jours'],
            ['Ibuprofène 400mg', '1 comprimé 3 fois/jour pendant les repas', '5 jours'],
            ['Metformine 850mg', '1 comprimé matin et soir', '30 jours'],
            ['Amlodipine 5mg', '1 comprimé le matin', '30 jours'],
            ['Oméprazole 20mg', '1 gélule le matin à jeun', '14 jours'],
            ['Vitamine D3 1000UI', '1 ampoule par semaine', '8 semaines'],
            ['Loratadine 10mg', '1 comprimé par jour', '10 jours'],
        ];

        $diagnostics = [
            'Rhinopharyngite aiguë d\'origine virale',
            'Hypertension artérielle essentielle bien équilibrée',
            'Diabète type 2 — contrôle glycémique satisfaisant',
            'Lombalgie mécanique aiguë',
            'Syndrome anxio-dépressif léger',
            'Gastro-entérite aiguë',
            'Infection urinaire basse non compliquée',
            'Bilan de santé annuel — aucune anomalie détectée',
        ];

        $terminedAppointments = $appointments->where('statut', 'termine')->take(20);

        foreach ($terminedAppointments as $ap) {
            $consultation = Consultation::create([
                'patient_id'      => $ap->patient_id,
                'appointment_id'  => $ap->id,
                'medecin_id'      => $medecin->id,
                'date'            => $ap->date_heure->format('Y-m-d'),
                'motif_principal' => $ap->motif,
                'observations'    => 'Patient en bon état général. Examen clinique sans anomalie notable. '
                    . 'Auscultation cardiopulmonaire normale. Abdomen souple et indolore.',
                'diagnostic'      => $diagnostics[array_rand($diagnostics)],
                'notes_confidentielles' => rand(0, 1) ? 'Patient coopératif. Observance thérapeutique à surveiller.' : null,
            ]);

            // Constantes vitales
            VitalSign::create([
                'consultation_id'    => $consultation->id,
                'tension_systolique' => rand(110, 145),
                'tension_diastolique'=> rand(65, 95),
                'poids'              => rand(55, 95) + (rand(0, 9) / 10),
                'taille'             => rand(155, 185),
                'temperature'        => 36.5 + (rand(-5, 15) / 10),
                'pouls'              => rand(60, 90),
                'saturation'         => rand(95, 100),
                'imc'                => null, // sera calculé
            ]);

            // Ordonnance (1 à 3 médicaments)
            $nbMeds = rand(1, 3);
            $selectedMeds = array_rand($medicaments, min($nbMeds, count($medicaments)));
            if (!is_array($selectedMeds)) $selectedMeds = [$selectedMeds];

            foreach ($selectedMeds as $idx => $medIdx) {
                Prescription::create([
                    'consultation_id' => $consultation->id,
                    'medicament'      => $medicaments[$medIdx][0],
                    'posologie'       => $medicaments[$medIdx][1],
                    'duree'           => $medicaments[$medIdx][2],
                    'ordre'           => $idx,
                ]);
            }
        }

        $this->command->info('✅ EasyClinique seeded successfully!');
        $this->command->info('   👑 Admin : admin@easyclinique.ma / password');
        $this->command->info('   👨‍⚕️ Médecin : dr.martin@easyclinique.ma / password');
        $this->command->info('   👩‍⚕️ Infirmier : infirmier@easyclinique.ma / password');
        $this->command->info('   👩‍💼 Secrétaire : secretaire@easyclinique.ma / password');
    }
}

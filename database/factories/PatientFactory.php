<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    public function definition(): array
    {
        $sexe = $this->faker->randomElement(['M', 'F']);
        $nom = $sexe === 'M'
            ? $this->faker->lastName()
            : $this->faker->lastName();
        $prenom = $sexe === 'M'
            ? $this->faker->firstNameMale()
            : $this->faker->firstNameFemale();

        return [
            'nom'            => strtoupper($nom),
            'prenom'         => $prenom,
            'date_naissance' => $this->faker->dateTimeBetween('-80 years', '-18 years')->format('Y-m-d'),
            'cin'            => strtoupper($this->faker->bothify('??######')),
            'telephone'      => $this->faker->numerify('06########'),
            'email'          => $this->faker->optional(0.6)->safeEmail(),
            'sexe'           => $sexe,
            'groupe_sanguin' => $this->faker->optional(0.8)->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'adresse'        => $this->faker->address(),
            'antecedents'    => $this->faker->optional(0.5)->randomElement([
                'Diabète type 2 depuis 2015',
                'Hypertension artérielle sous traitement',
                'Asthme bronchique',
                'Insuffisance rénale chronique stade 2',
                null,
            ]),
            'allergies'      => $this->faker->optional(0.3)->randomElement([
                'Pénicilline',
                'Aspirine, AINS',
                'Latex',
                'Sulfamides',
                null,
            ]),
            'archived_at'    => null,
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'user_id' => ['required', 'exists:users,id'],
            'date_heure' => [
                'required', 
                'date', 
                'after:now',
                function ($attribute, $value, $fail) {
                    $conflict = \App\Models\Appointment::where('user_id', $this->user_id)
                        ->where('date_heure', $value);
                        
                    if ($this->route('appointment')) {
                        $conflict->where('id', '!=', $this->route('appointment')->id);
                    }
                    
                    if ($conflict->exists()) {
                        $fail('Ce médecin a déjà un rendez-vous programmé à cette heure précise.');
                    }
                }
            ],
            'motif' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'statut' => ['nullable', 'in:en_attente,confirme,annule,termine'],
            'duree_minutes' => ['required', 'integer', 'in:15,20,30,45,60'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'Veuillez sélectionner un patient.',
            'patient_id.exists' => 'Le patient sélectionné n\'existe pas.',
            'user_id.required' => 'Veuillez sélectionner un médecin.',
            'date_heure.required' => 'La date et l\'heure sont obligatoires.',
            'date_heure.after' => 'Le rendez-vous doit être dans le futur.',
            'motif.required' => 'Le motif du rendez-vous est obligatoire.',
            'duree_minutes.required' => 'La durée est obligatoire.',
        ];
    }
}

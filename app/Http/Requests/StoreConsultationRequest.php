<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isMedecin();
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'appointment_id' => ['nullable', 'exists:appointments,id'],
            'medecin_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date'],
            'motif_principal' => ['required', 'string', 'max:255'],
            'observations' => ['nullable', 'string', 'max:5000'],
            'diagnostic' => ['nullable', 'string', 'max:5000'],
            'notes_confidentielles' => ['nullable', 'string', 'max:5000'],
            // Constantes vitales
            'tension_systolique' => ['nullable', 'integer', 'min:60', 'max:250'],
            'tension_diastolique' => ['nullable', 'integer', 'min:40', 'max:150'],
            'poids' => ['nullable', 'numeric', 'min:1', 'max:300'],
            'taille' => ['nullable', 'integer', 'min:50', 'max:250'],
            'temperature' => ['nullable', 'numeric', 'min:34', 'max:42'],
            'pouls' => ['nullable', 'integer', 'min:30', 'max:250'],
            'saturation' => ['nullable', 'integer', 'min:50', 'max:100'],
            'imc' => ['nullable', 'numeric'],
            // Prescription lines
            'prescriptions' => ['nullable', 'array'],
            'prescriptions.*.medicament' => ['nullable', 'string', 'max:255'],
            'prescriptions.*.posologie' => ['nullable', 'string', 'max:255'],
            'prescriptions.*.duree' => ['nullable', 'string', 'max:100'],
            // Certificat
            'certificat_motif' => ['nullable', 'string', 'max:255'],
            'certificat_jours' => ['nullable', 'integer', 'min:1', 'max:90'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'Veuillez sélectionner un patient.',
            'medecin_id.required' => 'Le médecin est obligatoire.',
            'date.required' => 'La date de consultation est obligatoire.',
            'motif_principal.required' => 'Le motif principal est obligatoire.',
        ];
    }
}

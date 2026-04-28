<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Patient;
use App\Models\User;
use App\Models\VitalSign;
use App\Models\Prescription;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $query = Consultation::with('patient', 'medecin');

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        $consultations = $query->latest('date')->paginate(15)->withQueryString();
        return view('consultations.index', compact('consultations'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('nom')->get();
        $medecins = User::whereIn('role', ['medecin', 'admin'])->get();
        $appointment = null;
        $prePatient = null;

        if ($request->filled('appointment_id')) {
            $appointment = Appointment::with('patient')->find($request->appointment_id);
            $prePatient = $appointment?->patient;
        }
        if ($request->filled('patient_id')) {
            $prePatient = Patient::find($request->patient_id);
        }

        return view('consultations.create', compact('patients', 'medecins', 'appointment', 'prePatient'));
    }

    public function store(StoreConsultationRequest $request)
    {
        // Create consultation
        $consultation = Consultation::create([
            'patient_id' => $request->patient_id,
            'appointment_id' => $request->appointment_id ?: null,
            'medecin_id' => $request->medecin_id,
            'date' => $request->date,
            'motif_principal' => $request->motif_principal,
            'observations' => $request->observations,
            'diagnostic' => $request->diagnostic,
            'notes_confidentielles' => $request->notes_confidentielles,
        ]);

        // Create vital signs if any provided
        $hasVitals = array_filter($request->only([
            'tension_systolique', 'tension_diastolique', 'poids',
            'taille', 'temperature', 'pouls', 'saturation',
        ]));

        if (!empty($hasVitals)) {
            VitalSign::create([
                'consultation_id' => $consultation->id,
                'tension_systolique' => $request->tension_systolique,
                'tension_diastolique' => $request->tension_diastolique,
                'poids' => $request->poids,
                'taille' => $request->taille,
                'temperature' => $request->temperature,
                'pouls' => $request->pouls,
                'saturation' => $request->saturation,
                'imc' => $request->imc,
            ]);
        }

        // Create prescriptions
        if ($request->filled('prescriptions') && is_array($request->prescriptions)) {
            foreach ($request->prescriptions as $index => $ligne) {
                if (!empty($ligne['medicament'])) {
                    Prescription::create([
                        'consultation_id' => $consultation->id,
                        'medicament' => $ligne['medicament'],
                        'posologie' => $ligne['posologie'] ?? '',
                        'duree' => $ligne['duree'] ?? '',
                        'ordre' => $index,
                    ]);
                }
            }
        }

        // Mark appointment as terminé if linked
        if ($consultation->appointment_id) {
            Appointment::find($consultation->appointment_id)?->update(['statut' => 'termine']);
        }

        if ($request->input('action') === 'save_pdf') {
            return redirect()->route('documents.generate', [$consultation, 'ordonnance'])
                ->with('success', 'Consultation enregistrée.');
        }

        if ($request->input('action') === 'save_certificat_pdf') {
            return redirect()->route('documents.generate', [
                'consultation' => $consultation->id,
                'type' => 'certificat',
                'motif' => $request->certificat_motif,
                'jours' => $request->certificat_jours
            ])->with('success', 'Consultation enregistrée.');
        }

        return redirect()->route('consultations.show', $consultation)
            ->with('success', 'Consultation enregistrée avec succès.');
    }

    public function show(Consultation $consultation)
    {
        $consultation->load(['patient', 'medecin', 'vitalSigns', 'prescriptions', 'documents']);
        return view('consultations.show', compact('consultation'));
    }
}

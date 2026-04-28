<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::active()->with('medecinTraitant');

        // Search is handled by Livewire, but fallback for direct access
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nom', 'like', "%$s%")
                  ->orWhere('prenom', 'like', "%$s%")
                  ->orWhere('cin', 'like', "%$s%")
                  ->orWhere('telephone', 'like', "%$s%");
            });
        }

        $patients = $query->latest()->paginate(15)->withQueryString();
        $medecins = User::whereIn('role', ['medecin', 'admin'])->get();

        return view('patients.index', compact('patients', 'medecins'));
    }

    public function create()
    {
        $medecins = User::whereIn('role', ['medecin', 'admin'])->get();
        return view('patients.create', compact('medecins'));
    }

    public function store(StorePatientRequest $request)
    {
        $patient = Patient::create($request->validated());
        return redirect()->route('patients.show', $patient)
            ->with('success', 'Patient ' . $patient->nom_complet . ' créé avec succès.');
    }

    public function show(Patient $patient, \Illuminate\Http\Request $request)
    {
        $tab = $request->get('tab', 'infos');
        $patient->load(['medecinTraitant', 'consultations.medecin', 'documents.consultation']);
        return view('patients.show', compact('patient', 'tab'));
    }

    public function edit(Patient $patient)
    {
        $medecins = User::whereIn('role', ['medecin', 'admin'])->get();
        return view('patients.edit', compact('patient', 'medecins'));
    }

    public function update(StorePatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());
        return redirect()->route('patients.show', $patient)
            ->with('success', 'Informations du patient mises à jour.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')
            ->with('success', 'Patient supprimé définitivement.');
    }

    public function archive(Patient $patient)
    {
        if ($patient->archived_at) {
            $patient->update(['archived_at' => null]);
            $msg = 'Patient réactivé avec succès.';
        } else {
            $patient->update(['archived_at' => now()]);
            $msg = 'Patient archivé avec succès.';
        }
        return redirect()->back()->with('success', $msg);
    }
}

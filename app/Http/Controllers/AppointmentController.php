<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $view = $request->get('view', 'list');
        $query = Appointment::with('patient', 'user');

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('date')) {
            $query->whereDate('date_heure', $request->date);
        }

        $appointments = $query->orderBy('date_heure', 'desc')->paginate(20)->withQueryString();
        $patients = Patient::active()->orderBy('nom')->get();
        $medecins = User::whereIn('role', ['medecin', 'admin'])->get();

        return view('appointments.index', compact('appointments', 'patients', 'medecins', 'view'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('nom')->get();
        $medecins = User::whereIn('role', ['medecin', 'admin'])->get();
        $preDate = $request->get('date');
        $prePatientId = $request->get('patient_id');
        return view('appointments.create', compact('patients', 'medecins', 'preDate', 'prePatientId'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        $appointment = Appointment::create($request->validated());
        return redirect()->route('appointments.index')
            ->with('success', 'Rendez-vous créé avec succès.');
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::active()->orderBy('nom')->get();
        $medecins = User::whereIn('role', ['medecin', 'admin'])->get();
        return view('appointments.edit', compact('appointment', 'patients', 'medecins'));
    }

    public function update(StoreAppointmentRequest $request, Appointment $appointment)
    {
        $appointment->update($request->validated());
        return redirect()->route('appointments.index')
            ->with('success', 'Rendez-vous mis à jour.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')
            ->with('success', 'Rendez-vous supprimé.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'statut' => ['required', 'in:en_attente,confirme,annule,termine'],
        ]);

        $appointment->update(['statut' => $request->statut]);
        return redirect()->back()->with('success', 'Statut du rendez-vous mis à jour.');
    }

    public function json(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $appointments = Appointment::with('patient')
            ->whereYear('date_heure', $year)
            ->whereMonth('date_heure', $month)
            ->get()
            ->map(function ($appointment) {
                return [
                    'id' => $appointment->id,
                    'title' => $appointment->patient->nom_complet . ' - ' . $appointment->motif,
                    'start' => $appointment->date_heure->toIso8601String(),
                    'end' => $appointment->date_heure->addMinutes($appointment->duree_minutes)->toIso8601String(),
                    'backgroundColor' => $appointment->full_calendar_color,
                    'borderColor' => $appointment->full_calendar_color,
                    'extendedProps' => [
                        'statut' => $appointment->statut,
                        'patient' => $appointment->patient->nom_complet,
                        'motif' => $appointment->motif,
                        'duree' => $appointment->duree_minutes,
                    ],
                ];
            });

        return response()->json($appointments);
    }
}

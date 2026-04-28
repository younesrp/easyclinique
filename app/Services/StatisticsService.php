<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;

class StatisticsService
{
    public function getDashboardData(): array
    {
        $today = now()->toDateString();
        $startOfMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();

        // Total patients actifs
        $totalPatients = Patient::active()->count();
        $newPatientsThisMonth = Patient::active()
            ->where('created_at', '>=', $startOfMonth)
            ->count();
        $newPatientsLastMonth = Patient::active()
            ->whereBetween('created_at', [$lastMonth, $startOfMonth])
            ->count();

        $patientTrend = $this->calcTrend($newPatientsThisMonth, $newPatientsLastMonth);

        // RDV aujourd'hui
        $appointmentsToday = Appointment::whereDate('date_heure', $today)->count();

        // Consultations ce mois
        $consultationsThisMonth = Consultation::where('date', '>=', $startOfMonth)->count();
        $consultationsLastMonth = Consultation::whereBetween('date', [$lastMonth, $startOfMonth])->count();
        $consultationTrend = $this->calcTrend($consultationsThisMonth, $consultationsLastMonth);

        // Données mensuelles pour le graphique (6 derniers mois)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count = Consultation::whereYear('date', $month->year)
                ->whereMonth('date', $month->month)
                ->count();
            $monthlyData[] = [
                'label' => $month->locale('fr')->isoFormat('MMM YYYY'),
                'count' => $count,
            ];
        }

        // RDV du jour
        $todayAppointments = Appointment::with('patient')
            ->whereDate('date_heure', $today)
            ->orderBy('date_heure')
            ->get();

        // Derniers patients enregistrés
        $recentPatients = Patient::active()
            ->latest()
            ->limit(5)
            ->get();

        return [
            'totalPatients' => $totalPatients,
            'newPatientsThisMonth' => $newPatientsThisMonth,
            'patientTrend' => $patientTrend,
            'appointmentsToday' => $appointmentsToday,
            'consultationsThisMonth' => $consultationsThisMonth,
            'consultationTrend' => $consultationTrend,
            'monthlyData' => $monthlyData,
            'todayAppointments' => $todayAppointments,
            'recentPatients' => $recentPatients,
        ];
    }

    private function calcTrend(int $current, int $previous): string
    {
        if ($previous === 0) {
            return $current > 0 ? '+' . $current : '0';
        }
        $diff = $current - $previous;
        $pct = round(($diff / $previous) * 100);
        return ($diff >= 0 ? '+' : '') . $pct . '%';
    }
}

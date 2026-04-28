<?php

namespace App\Services;

use App\Models\Consultation;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfGeneratorService
{
    public function generateOrdonnance(Consultation $consultation): \Barryvdh\DomPDF\PDF
    {
        $consultation->load(['patient', 'medecin', 'prescriptions']);

        $pdf = Pdf::loadView('pdf.ordonnance', [
            'consultation' => $consultation,
            'patient' => $consultation->patient,
            'medecin' => $consultation->medecin,
            'prescriptions' => $consultation->prescriptions,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf;
    }

    public function generateCertificat(Consultation $consultation, string $motif = '', int $jours = 1): \Barryvdh\DomPDF\PDF
    {
        $consultation->load(['patient', 'medecin']);

        $pdf = Pdf::loadView('pdf.certificat', [
            'consultation' => $consultation,
            'patient' => $consultation->patient,
            'medecin' => $consultation->medecin,
            'motif' => $motif,
            'jours' => $jours,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf;
    }

    public function generateCompteRendu(Consultation $consultation): \Barryvdh\DomPDF\PDF
    {
        $consultation->load(['patient', 'medecin', 'vitalSigns', 'prescriptions']);

        $pdf = Pdf::loadView('pdf.compte_rendu', [
            'consultation' => $consultation,
            'patient' => $consultation->patient,
            'medecin' => $consultation->medecin,
            'vitalSigns' => $consultation->vitalSigns,
            'prescriptions' => $consultation->prescriptions,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf;
    }

    public function saveAndStream(\Barryvdh\DomPDF\PDF $pdf, string $filename): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return $pdf->stream($filename);
    }
}

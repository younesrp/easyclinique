<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Document;
use App\Services\PdfGeneratorService;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function __construct(private PdfGeneratorService $pdfService) {}

    public function generate(Request $request, Consultation $consultation, string $type)
    {
        $consultation->load(['patient', 'medecin', 'prescriptions', 'vitalSigns']);

        $pdf = match($type) {
            'ordonnance'  => $this->pdfService->generateOrdonnance($consultation),
            'certificat'  => $this->pdfService->generateCertificat(
                $consultation,
                $request->get('motif', 'Repos médical'),
                (int) $request->get('jours', 1)
            ),
            'compte_rendu' => $this->pdfService->generateCompteRendu($consultation),
            default => abort(404, 'Type de document non reconnu.'),
        };

        $filename = $type . '_' . $consultation->patient->cin . '_' . $consultation->date->format('Y-m-d') . '.pdf';

        // Save reference to DB
        $storagePath = 'documents/' . $filename;
        Document::firstOrCreate(
            [
                'consultation_id' => $consultation->id,
                'type' => $type,
            ],
            [
                'patient_id' => $consultation->patient_id,
                'chemin_fichier' => $storagePath,
                'nom_fichier' => $filename,
                'taille_ko' => null,
            ]
        );

        return $pdf->stream($filename);
    }
}

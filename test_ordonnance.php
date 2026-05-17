<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

try {
    $consultation = App\Models\Consultation::with(['patient', 'medecin', 'prescriptions'])->first();
    
    if (!$consultation) {
        echo "ERREUR: Aucune consultation en base\n";
        exit(1);
    }
    
    $html = view('pdf.ordonnance', [
        'consultation' => $consultation,
        'patient'      => $consultation->patient,
        'medecin'      => $consultation->medecin,
        'prescriptions'=> $consultation->prescriptions,
    ])->render();
    
    echo "VUE OK - " . strlen($html) . " caractères rendus\n";
    echo substr($html, 0, 300) . "\n";

} catch (\Throwable $e) {
    echo "ERREUR: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . " ligne " . $e->getLine() . "\n";
}

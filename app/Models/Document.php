<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'consultation_id',
        'patient_id',
        'type',
        'chemin_fichier',
        'nom_fichier',
        'taille_ko',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'ordonnance' => 'Ordonnance',
            'certificat' => 'Certificat médical',
            'compte_rendu' => 'Compte-rendu',
            default => $this->type,
        };
    }

    public function getTypeIconAttribute(): string
    {
        return match($this->type) {
            'ordonnance' => '💊',
            'certificat' => '📋',
            'compte_rendu' => '📄',
            default => '📎',
        };
    }
}

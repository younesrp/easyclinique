<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VitalSign extends Model
{
    protected $fillable = [
        'consultation_id',
        'tension_systolique',
        'tension_diastolique',
        'poids',
        'taille',
        'temperature',
        'pouls',
        'saturation',
        'imc',
    ];

    protected function casts(): array
    {
        return [
            'poids' => 'decimal:2',
            'temperature' => 'decimal:1',
            'imc' => 'decimal:2',
        ];
    }

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function getTensionColorAttribute(): string
    {
        if ($this->tension_systolique > 140 || $this->tension_diastolique > 90) {
            return 'text-danger';
        }
        if ($this->tension_systolique < 90 || $this->tension_diastolique < 60) {
            return 'text-warning';
        }
        return 'text-accent';
    }

    public function getImcCategoryAttribute(): string
    {
        if (!$this->imc) return 'N/A';
        if ($this->imc < 18.5) return 'Insuffisance pondérale';
        if ($this->imc < 25) return 'Poids normal';
        if ($this->imc < 30) return 'Surpoids';
        return 'Obésité';
    }
}

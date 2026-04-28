<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'user_id',
        'date_heure',
        'motif',
        'notes',
        'statut',
        'duree_minutes',
    ];

    protected function casts(): array
    {
        return [
            'date_heure' => 'datetime',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function consultation()
    {
        return $this->hasOne(Consultation::class);
    }

    public function getStatutLabelAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'En attente',
            'confirme' => 'Confirmé',
            'annule' => 'Annulé',
            'termine' => 'Terminé',
            default => $this->statut,
        };
    }

    public function getFullCalendarColorAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => '#FB6340',
            'confirme' => '#2DCE89',
            'annule' => '#F5365C',
            'termine' => '#1A6B8A',
            default => '#6B7A99',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'appointment_id',
        'medecin_id',
        'date',
        'motif_principal',
        'observations',
        'diagnostic',
        'notes_confidentielles',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'notes_confidentielles' => 'encrypted',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }

    public function vitalSigns()
    {
        return $this->hasOne(VitalSign::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class)->orderBy('ordre');
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}

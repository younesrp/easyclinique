<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'cin',
        'telephone',
        'email',
        'sexe',
        'groupe_sanguin',
        'adresse',
        'antecedents',
        'allergies',
        'medecin_traitant_id',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'archived_at' => 'datetime',
            'antecedents' => 'encrypted',
            'allergies' => 'encrypted',
        ];
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

    // Relations
    public function medecinTraitant()
    {
        return $this->belongsTo(User::class, 'medecin_traitant_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    // Accessors
    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_naissance
            ? $this->date_naissance->age
            : null;
    }

    public function getInitialesAttribute(): string
    {
        return strtoupper(substr($this->prenom, 0, 1) . substr($this->nom, 0, 1));
    }

    public function dernierVisite()
    {
        return $this->consultations()->latest('date')->first()?->date;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicSetting extends Model
{
    protected $table = 'clinic_settings';
    protected $fillable = ['key', 'value'];

    /**
     * Récupérer une valeur par clé avec une valeur par défaut.
     */
    public static function get(string $key, string $default = ''): string
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    /**
     * Mettre à jour ou créer une valeur.
     */
    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Récupérer toutes les valeurs sous forme de tableau associatif.
     */
    public static function all_as_array(): array
    {
        return static::all()->pluck('value', 'key')->toArray();
    }
}

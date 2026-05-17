<?php

namespace App\Http\Controllers;

use App\Models\ClinicSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = ClinicSetting::all_as_array();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $fields = [
            'doctor_name_fr',
            'doctor_title_fr',
            'doctor_qual1_fr',
            'doctor_qual2_fr',
            'doctor_qual3_fr',
            'doctor_qual4_fr',
            'clinic_city',
            'clinic_inpe',
            'clinic_address',
            'clinic_phone_fix',
            'clinic_phone_gsm',
        ];

        foreach ($fields as $field) {
            ClinicSetting::set($field, $request->input($field, ''));
        }

        // Vider le cache des vues PDF
        $viewCache = storage_path('framework/views');
        foreach (glob("$viewCache/*.php") as $file) {
            @unlink($file);
        }

        return redirect()->route('settings.index')
            ->with('success', '✅ Paramètres sauvegardés avec succès !');
    }
}

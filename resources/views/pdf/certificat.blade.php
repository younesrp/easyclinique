<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Certificat médical</title>
    @php
        use App\Models\ClinicSetting;
        $s = ClinicSetting::all_as_array();
        $doctorName  = $s['doctor_name_fr']  ?? 'Dr. Ala-eddine MOUQLA';
        $doctorTitle = $s['doctor_title_fr'] ?? 'MEDECIN GENERALISTE';
        $qual1 = $s['doctor_qual1_fr'] ?? '';
        $qual2 = $s['doctor_qual2_fr'] ?? '';
        $qual3 = $s['doctor_qual3_fr'] ?? '';
        $qual4 = $s['doctor_qual4_fr'] ?? '';
        $city    = $s['clinic_city']      ?? 'Oujda';
        $address = $s['clinic_address']   ?? '';
        $fix     = $s['clinic_phone_fix'] ?? '';
        $gsm     = $s['clinic_phone_gsm'] ?? '';
        $inpe    = $s['clinic_inpe']      ?? '031128994';

        // Calcul dates
        $dateDebut = $consultation->date->format('d/m/Y');
        $dateFin   = $consultation->date->copy()->addDays($jours - 1)->format('d/m/Y');

        // Nom du jour en français
        $jours_fr  = ['Dimanche','Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'];
        $jourNom   = $jours_fr[(int)$consultation->date->format('w')];
        $ceJour    = $jourNom . ' ' . $dateDebut;

        // Patient
        $civilite = ($patient->sexe === 'F') ? 'Mme' : 'Mr';
        $nomPatient = $patient->nom_complet ?? '...................................';
        $cin        = $patient->cin ?? '.....................';
        $dateNaiss  = $patient->date_naissance ? $patient->date_naissance->format('d/m/Y') : '..............................';
    @endphp
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10pt;
            color: #1a7a9a;
            background: #fff;
        }

        /* ===== HEADER ===== */
        .header {
            width: 100%;
            border-bottom: 2px solid #1a7a9a;
            padding: 14px 24px 10px 24px;
            overflow: hidden;
        }

        .header-left  { float: left;  width: 42%; }
        .header-center { float: left; width: 16%; text-align: center; padding-top: 4px; }
        .header-right { float: right; width: 42%; text-align: right; }

        .doctor-name  { font-size: 13pt; font-weight: bold; color: #1a7a9a; line-height: 1.3; }
        .doctor-title { font-size: 10.5pt; font-weight: bold; color: #1a7a9a; margin-bottom: 4px; }
        .header-left p { font-size: 7.5pt; color: #1a7a9a; line-height: 1.6; }

        .caducee-symbol { font-size: 40pt; color: #1a7a9a; line-height: 1; }

        /* ===== SOUS-HEADER (INPE + ville) ===== */
        .sub-header {
            overflow: hidden;
            padding: 8px 24px;
            border-bottom: 1px solid #b0d8e8;
        }

        .sub-left  { float: left; font-size: 10pt; color: #1a7a9a; font-weight: bold; }
        .sub-right { float: right; font-size: 10pt; color: #1a7a9a; }

        /* ===== CORPS ===== */
        .body-wrapper {
            padding: 14px 24px 130px 24px;
        }

        /* Cadre principal avec coins arrondis */
        .cert-box {
            border: 2px solid #1a7a9a;
            border-radius: 18px;
            padding: 28px 32px 32px 32px;
            min-height: 500px;
            position: relative;
            overflow: hidden;
        }

        /* Filigrane caducée */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            font-size: 200pt;
            color: rgba(26, 122, 154, 0.06);
            transform: translate(-50%, -50%);
            line-height: 1;
            z-index: 0;
        }

        .cert-content {
            position: relative;
            z-index: 1;
        }

        /* Titre */
        .cert-title {
            text-align: center;
            font-size: 18pt;
            font-weight: bold;
            color: #1a7a9a;
            text-decoration: underline;
            letter-spacing: 3px;
            margin-bottom: 30px;
        }

        /* Lignes de texte */
        .cert-line {
            font-size: 11pt;
            color: #1a7a9a;
            line-height: 1;
            margin-bottom: 22px;
        }

        .cert-line.bold-line {
            font-weight: bold;
            font-size: 11.5pt;
        }

        /* Ligne pointillée inline */
        .dots {
            display: inline;
            border-bottom: 1px dotted #1a7a9a;
            color: #1a7a9a;
        }

        /* Mention finale */
        .cert-mention {
            font-size: 11pt;
            color: #1a7a9a;
            line-height: 1.7;
            margin-top: 8px;
        }

        /* ===== FOOTER fixe ===== */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1.5px solid #1a7a9a;
            padding: 8px 24px;
            text-align: center;
            font-size: 8.5pt;
            color: #1a7a9a;
            background: #fff;
        }

        .footer p { margin: 2px 0; }

        /* Clearfix */
        .clearfix::after { content: ""; display: table; clear: both; }
    </style>
</head>
<body>

    {{-- ===== EN-TÊTE ===== --}}
    <div class="header clearfix">

        <div class="header-left">
            <div class="doctor-name">{{ $doctorName }}</div>
            <div class="doctor-title">{{ $doctorTitle }}</div>
            @if($qual1)<p>{{ $qual1 }}</p>@endif
            @if($qual2)<p>{{ $qual2 }}</p>@endif
            @if($qual3)<p>{{ $qual3 }}</p>@endif
            @if($qual4)<p>{{ $qual4 }}</p>@endif
        </div>

        <div class="header-center">
            <div class="caducee-symbol">&#9877;</div>
        </div>

        <div class="header-right">
            <img src="{{ public_path('images/arabic_header.png') }}" width="195" alt="en-tete arabe" />
        </div>

    </div>

    {{-- ===== SOUS-HEADER : INPE + Ville + Date ===== --}}
    <div class="sub-header clearfix">
        <div class="sub-left">INPE : {{ $inpe }}</div>
        <div class="sub-right">{{ strtoupper($city) }} le : {{ $dateDebut }}</div>
    </div>

    {{-- ===== CORPS ===== --}}
    <div class="body-wrapper">
        <div class="cert-box">

            {{-- Filigrane --}}
            <div class="watermark">&#9877;</div>

            <div class="cert-content">

                <div class="cert-title">CERTIFICAT MEDICAL</div>

                {{-- Ligne 1 + 2 fusionnées --}}
                <div class="cert-line">
                    Je soussigné &nbsp;&nbsp;<strong>{{ $doctorName }}</strong>, Docteur en médecine,&nbsp;&nbsp; certifie avoir vu
                </div>

                {{-- Ligne 2 --}}
                <div class="cert-line">
                    et examiné ce jour <span class="dots">&nbsp;&nbsp;<strong>{{ $ceJour }}</strong>&nbsp;&nbsp;</span>
                    {{ $civilite }}/Mme/Mlle <span class="dots">&nbsp;&nbsp;{{ $nomPatient }}&nbsp;&nbsp;</span>
                </div>

                {{-- Ligne 3 --}}
                <div class="cert-line">
                    né(e) le <span class="dots">&nbsp;&nbsp;{{ $dateNaiss }}&nbsp;&nbsp;</span>
                    titulaire de la C.I.N : <span class="dots">&nbsp;&nbsp;{{ $cin }}&nbsp;&nbsp;</span>
                    et j'estime
                </div>

                {{-- Ligne 4 --}}
                <div class="cert-line">
                    que son état de santé nécessite un traitement médical avec
                </div>

                {{-- Ligne 5 --}}
                <div class="cert-line">
                    repos et arrêt de travail de <span class="dots">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span><strong>{{ $jours }}</strong><span class="dots">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>jours, sauf complication.
                </div>

                {{-- Ligne 6 : Valable du … au … --}}
                <div class="cert-line bold-line">
                    Valable du <span class="dots">&nbsp;&nbsp;{{ $dateDebut }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                    au <span class="dots">&nbsp;&nbsp;{{ $dateFin }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>inclus.
                </div>

                {{-- Mention --}}
                <div class="cert-mention">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Certificat Délivré à l'intéressé pour servir et faire valoir ce
                    <br>que de droit.
                </div>

            </div>
        </div>
    </div>

    {{-- ===== PIED DE PAGE ===== --}}
    <div class="footer">
        <p>{{ $address }}</p>
        <p>Fix : {{ $fix }} &nbsp;/&nbsp; GSM : {{ $gsm }}</p>
    </div>

</body>
</html>

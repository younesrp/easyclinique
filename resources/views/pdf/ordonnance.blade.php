<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Ordonnance</title>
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
            padding: 16px 28px 12px 28px;
            overflow: hidden;
        }

        .header-left {
            float: left;
            width: 42%;
        }

        .header-center {
            float: left;
            width: 16%;
            text-align: center;
            padding-top: 5px;
        }

        .header-right {
            float: right;
            width: 42%;
            text-align: right;
        }

        .doctor-name {
            font-size: 13pt;
            font-weight: bold;
            color: #1a7a9a;
            line-height: 1.3;
        }
        .doctor-title {
            font-size: 10.5pt;
            font-weight: bold;
            color: #1a7a9a;
            margin-bottom: 5px;
        }
        .header-left p,
        .header-right p {
            font-size: 8pt;
            color: #1a7a9a;
            line-height: 1.65;
        }

        /* Caducée via caractère Unicode */
        .caducee-symbol {
            font-size: 42pt;
            color: #1a7a9a;
            line-height: 1;
        }

        /* ===== CORPS ===== */
        .body-wrapper {
            padding: 18px 28px 130px 28px;
        }

        /* Grand cadre bordé */
        .prescription-box {
            border: 2px solid #1a7a9a;
            border-radius: 8px;
            padding: 22px 24px 30px 24px;
            min-height: 560px;
        }

        /* Titre ORDONNANCE */
        .title-ordonnance {
            text-align: center;
            font-size: 19pt;
            font-weight: bold;
            color: #1a7a9a;
            text-decoration: underline;
            letter-spacing: 3px;
            margin-bottom: 28px;
        }

        /* Lignes date / nom */
        .info-row {
            font-size: 10.5pt;
            color: #1a7a9a;
            margin-bottom: 8px;
        }

        /* Séparateur interne */
        .inner-sep {
            border: none;
            border-top: 1px solid #b0d8e8;
            margin: 14px 0 18px 0;
        }

        /* ===== MÉDICAMENTS ===== */
        .med-item {
            margin-bottom: 16px;
            overflow: hidden;
        }

        .med-num {
            float: left;
            width: 20px;
            height: 20px;
            background: #1a7a9a;
            color: #fff;
            border-radius: 10px;
            text-align: center;
            font-size: 8.5pt;
            line-height: 20px;
            font-weight: bold;
            margin-right: 8px;
            margin-top: 1px;
        }

        .med-content {
            margin-left: 28px;
        }

        .med-name {
            font-size: 10.5pt;
            font-weight: bold;
            color: #1a7a9a;
        }

        .med-detail {
            font-size: 9.5pt;
            color: #1a7a9a;
            margin-top: 2px;
            padding-left: 4px;
            line-height: 1.5;
        }

        .no-med {
            font-style: italic;
            color: #aaa;
            font-size: 9.5pt;
        }

        /* ===== FOOTER fixe ===== */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1.5px solid #1a7a9a;
            padding: 8px 28px;
            text-align: center;
            font-size: 8.5pt;
            color: #1a7a9a;
            background: #fff;
        }

        .footer p { margin: 2px 0; }

        /* Clearfix */
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>

    {{-- ===== EN-TÊTE ===== --}}
    <div class="header clearfix">

        {{-- Gauche : informations françaises (dynamique depuis DB) --}}
        <div class="header-left">
            <div class="doctor-name">{{ $doctorName }}</div>
            <div class="doctor-title">{{ $doctorTitle }}</div>
            @if($qual1)<p>{{ $qual1 }}</p>@endif
            @if($qual2)<p>{{ $qual2 }}</p>@endif
            @if($qual3)<p>{{ $qual3 }}</p>@endif
            @if($qual4)<p>{{ $qual4 }}</p>@endif
        </div>

        {{-- Centre : caducée --}}
        <div class="header-center">
            <div class="caducee-symbol">&#9877;</div>
        </div>

        {{-- Droite : image de l'en-tête arabe --}}
        <div class="header-right">
            <img src="{{ public_path('images/arabic_header.png') }}" width="200" alt="en-tete arabe" />
        </div>

    </div>

    {{-- ===== CORPS ===== --}}
    <div class="body-wrapper">
        <div class="prescription-box">

            <div class="title-ordonnance">ORDONNANCE</div>

            <p class="info-row">{{ $city }} le :&nbsp;&nbsp;<strong>{{ $consultation->date->format('d/m/Y') }}</strong></p>

            <p class="info-row">
                Nom et prénom :&nbsp;&nbsp;<strong>{{ $patient->nom_complet }}</strong>
                @if($patient->age)
                    &nbsp;&nbsp;&nbsp;&nbsp;Âge :&nbsp;<strong>{{ $patient->age }} ans</strong>
                @endif
            </p>

            <hr class="inner-sep">

            {{-- Liste des médicaments --}}
            @if($prescriptions->isEmpty())
                <p class="no-med">Aucun médicament prescrit.</p>
            @else
                @foreach($prescriptions as $i => $rx)
                    <div class="med-item clearfix">
                        <div class="med-num">{{ $i + 1 }}</div>
                        <div class="med-content">
                            <div class="med-name">{{ $rx->medicament }}</div>
                            @if($rx->posologie)
                                <div class="med-detail">{{ $rx->posologie }}</div>
                            @endif
                            @if($rx->duree)
                                <div class="med-detail">Durée : {{ $rx->duree }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif

        </div>
    </div>

    {{-- ===== PIED DE PAGE ===== --}}
    <div class="footer">
        <p>{{ $address }}</p>
        <p>Fix : {{ $fix }} &nbsp;/&nbsp; GSM : {{ $gsm }}</p>
    </div>

</body>
</html>

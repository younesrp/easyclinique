<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Ordonnance</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11pt;
            color: #172B4D;
            background: #fff;
        }
        .header {
            border-bottom: 2px solid #1A6B8A;
            padding-bottom: 15px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }
        .header-left h1 {
            font-size: 16pt;
            color: #1A6B8A;
            font-weight: bold;
        }
        .header-left p { font-size: 9pt; color: #6B7A99; margin-top: 3px; }
        .header-right { text-align: right; font-size: 9pt; color: #6B7A99; }
        .badge {
            display: inline-block;
            background: #1A6B8A;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10pt;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .patient-box {
            background: #F7F8FC;
            border-left: 4px solid #1A6B8A;
            padding: 12px 16px;
            margin-bottom: 20px;
            border-radius: 0 8px 8px 0;
        }
        .patient-box h3 { font-size: 12pt; color: #172B4D; font-weight: bold; }
        .patient-box p { font-size: 9pt; color: #6B7A99; margin-top: 4px; }
        .rx-title {
            font-size: 14pt;
            color: #1A6B8A;
            font-weight: bold;
            margin: 20px 0 15px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #E8F4F8;
        }
        .rx-title span { font-size: 18pt; }
        .medication {
            margin-bottom: 16px;
            padding: 12px 14px;
            border: 1px solid #E8F4F8;
            border-radius: 8px;
            background: #fff;
        }
        .medication .num {
            display: inline-block;
            width: 22px;
            height: 22px;
            background: #1A6B8A;
            color: white;
            border-radius: 50%;
            text-align: center;
            font-size: 9pt;
            line-height: 22px;
            font-weight: bold;
            margin-right: 8px;
        }
        .medication .name { font-weight: bold; font-size: 11pt; }
        .medication .posologie { color: #6B7A99; font-size: 10pt; margin-top: 4px; padding-left: 30px; }
        .medication .duree { color: #1A6B8A; font-size: 9pt; margin-top: 2px; padding-left: 30px; }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #E8F4F8;
            padding: 12px 20px;
            font-size: 8pt;
            color: #6B7A99;
        }
        .footer-content { display: flex; justify-content: space-between; align-items: flex-end; }
        .signature-box {
            text-align: right;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #172B4D;
            margin-top: 50px;
            padding-top: 5px;
            font-size: 9pt;
        }
        .date-box { margin-top: 20px; font-size: 10pt; }
    </style>
</head>
<body>

    {{-- En-tête médecin --}}
    <div class="header">
        <div class="header-left">
            <h1>🏥 EasyClinique</h1>
            <p><strong>Dr. {{ $medecin->name }}</strong></p>
            @if($medecin->specialite)
                <p>{{ $medecin->specialite }}</p>
            @endif
            @if($medecin->rpps)
                <p>N° RPPS : {{ $medecin->rpps }}</p>
            @endif
        </div>
        <div class="header-right">
            <p>EasyClinique</p>
            <p>Cabinet médical</p>
            <p>Tél : +212 5xx xxx xxx</p>
        </div>
    </div>

    <div class="badge">⚕ ORDONNANCE MÉDICALE</div>

    {{-- Patient --}}
    <div class="patient-box">
        <h3>{{ $patient->nom_complet }}</h3>
        <p>
            Né(e) le : {{ $patient->date_naissance?->format('d/m/Y') ?? '—' }}
            @if($patient->age) ({{ $patient->age }} ans) @endif
            &nbsp;|&nbsp; Sexe : {{ $patient->sexe === 'M' ? 'Masculin' : ($patient->sexe === 'F' ? 'Féminin' : 'Autre') }}
            @if($patient->cin) &nbsp;|&nbsp; CIN : {{ $patient->cin }} @endif
        </p>
    </div>

    <div class="date-box">
        <p>Date : <strong>{{ $consultation->date->format('d/m/Y') }}</strong></p>
    </div>

    {{-- Médicaments --}}
    <div class="rx-title"><span>℞</span> Prescription</div>

    @if($prescriptions->isEmpty())
        <p style="color:#6B7A99; font-style:italic;">Aucun médicament prescrit.</p>
    @else
        @foreach($prescriptions as $i => $rx)
            <div class="medication">
                <div>
                    <span class="num">{{ $i + 1 }}</span>
                    <span class="name">{{ $rx->medicament }}</span>
                </div>
                <p class="posologie">{{ $rx->posologie }}</p>
                <p class="duree">⏱ Durée : {{ $rx->duree }}</p>
            </div>
        @endforeach
    @endif

    {{-- Footer --}}
    <div class="footer">
        <div class="footer-content">
            <div>
                <p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
                <p style="font-style:italic;">Ce document est confidentiel et réservé à l'usage du patient désigné.</p>
            </div>
            <div class="signature-box">
                <div class="signature-line">
                    Signature & Cachet<br>
                    Dr. {{ $medecin->name }}
                </div>
            </div>
        </div>
    </div>

</body>
</html>

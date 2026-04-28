<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Certificat médical</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11pt;
            color: #172B4D;
        }
        .header {
            border-bottom: 2px solid #1A6B8A;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header h1 { font-size: 16pt; color: #1A6B8A; font-weight: bold; }
        .header p { font-size: 9pt; color: #6B7A99; margin-top: 3px; }
        .title {
            text-align: center;
            font-size: 16pt;
            font-weight: bold;
            color: #172B4D;
            margin: 25px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
            border: 2px solid #1A6B8A;
            padding: 12px;
            border-radius: 8px;
        }
        .body-text {
            line-height: 2.0;
            font-size: 12pt;
            text-align: justify;
            margin: 20px 0;
            padding: 20px;
            background: #F7F8FC;
            border-radius: 8px;
        }
        .motif-box {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #E8F4F8;
            border-radius: 8px;
        }
        .footer-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .date-location { font-size: 11pt; color: #6B7A99; }
        .signature-box {
            text-align: center;
            width: 220px;
        }
        .signature-line {
            border-top: 1px solid #172B4D;
            margin-top: 60px;
            padding-top: 8px;
            font-size: 10pt;
        }
        .mention {
            margin-top: 30px;
            font-size: 8pt;
            color: #6B7A99;
            font-style: italic;
            text-align: center;
            border-top: 1px dashed #E8F4F8;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    {{-- En-tête --}}
    <div class="header">
        <h1>🏥 EasyClinique</h1>
        <p><strong>Dr. {{ $medecin->name }}</strong>
            @if($medecin->specialite) — {{ $medecin->specialite }} @endif
        </p>
        @if($medecin->rpps)
            <p>N° RPPS : {{ $medecin->rpps }}</p>
        @endif
    </div>

    <div class="title">Certificat médical</div>

    <div class="body-text">
        <p>
            Je soussigné(e), <strong>Dr. {{ $medecin->name }}</strong>
            @if($medecin->specialite), {{ $medecin->specialite }}@endif,
            certifie avoir examiné ce jour :
        </p>
        <br>
        <p>
            <strong>{{ $patient->sexe === 'F' ? 'Mme.' : 'M.' }} {{ $patient->nom_complet }}</strong>,
            né(e) le <strong>{{ $patient->date_naissance?->format('d/m/Y') ?? '—' }}</strong>
            @if($patient->cin), porteur(euse) de la CIN n° <strong>{{ $patient->cin }}</strong>@endif.
        </p>
        <br>
        @if($motif)
        <p>
            À la suite de cet examen, je prescris à ce(tte) patient(e)
            <strong>{{ $jours }} jour(s)</strong> d'arrêt
            @if($motif) pour : <strong>{{ $motif }}</strong>@endif.
        </p>
        @endif
        <br>
        <p>
            Ce certificat est établi à la demande de l'intéressé(e) et lui est remis pour faire valoir ce que de droit.
        </p>
    </div>

    @if($motif)
    <div class="motif-box">
        <p><strong>Motif :</strong> {{ $motif }}</p>
        <p><strong>Durée :</strong> {{ $jours }} jour(s) à compter du {{ $consultation->date->format('d/m/Y') }}</p>
    </div>
    @endif

    <div class="footer-section">
        <div class="date-location">
            <p>Fait le <strong>{{ $consultation->date->format('d/m/Y') }}</strong></p>
        </div>
        <div class="signature-box">
            <div class="signature-line">
                Signature & Cachet du Médecin<br>
                <strong>Dr. {{ $medecin->name }}</strong>
            </div>
        </div>
    </div>

    <p class="mention">
        Ce certificat médical est confidentiel. Toute falsification est passible de poursuites judiciaires.
    </p>

</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Compte-rendu de consultation</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10pt;
            color: #172B4D;
            line-height: 1.6;
        }
        .header {
            border-bottom: 2px solid #1A6B8A;
            padding-bottom: 12px;
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .header h1 { font-size: 14pt; color: #1A6B8A; font-weight: bold; }
        .header p { font-size: 8pt; color: #6B7A99; }
        .doc-title {
            background: #1A6B8A;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 18px;
        }
        .info-grid {
            display: flex;
            gap: 20px;
            margin-bottom: 18px;
        }
        .info-box {
            flex: 1;
            background: #F7F8FC;
            padding: 12px;
            border-radius: 6px;
            border-left: 3px solid #1A6B8A;
        }
        .info-box h4 { font-size: 8pt; color: #6B7A99; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; }
        .info-box p { font-size: 10pt; font-weight: bold; }
        .info-box .sub { font-size: 9pt; font-weight: normal; color: #6B7A99; }
        .section { margin-bottom: 16px; }
        .section-title {
            font-size: 10pt;
            font-weight: bold;
            color: #1A6B8A;
            border-bottom: 1px solid #E8F4F8;
            padding-bottom: 5px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .section-content { font-size: 10pt; color: #172B4D; }
        .vitals-grid { display: flex; flex-wrap: wrap; gap: 10px; }
        .vital-item {
            background: #F7F8FC;
            padding: 8px 12px;
            border-radius: 6px;
            min-width: 100px;
            text-align: center;
        }
        .vital-item .label { font-size: 8pt; color: #6B7A99; }
        .vital-item .value { font-size: 11pt; font-weight: bold; }
        .rx-item { margin-bottom: 8px; padding: 8px; background: #F7F8FC; border-radius: 6px; }
        .rx-item strong { font-size: 10pt; }
        .rx-item span { font-size: 9pt; color: #6B7A99; }
        .footer {
            margin-top: 30px;
            border-top: 1px solid #E8F4F8;
            padding-top: 12px;
            font-size: 8pt;
            color: #6B7A99;
            display: flex;
            justify-content: space-between;
        }
        .signature-line {
            border-top: 1px solid #172B4D;
            margin-top: 40px;
            padding-top: 5px;
            font-size: 9pt;
            text-align: center;
        }
    </style>
</head>
<body>

    {{-- En-tête --}}
    <div class="header">
        <div>
            <h1>🏥 EasyClinique</h1>
            <p>Dr. {{ $medecin->name }}
                @if($medecin->specialite) — {{ $medecin->specialite }} @endif
            </p>
        </div>
        <div style="text-align:right">
            <p style="font-size:9pt; color:#6B7A99;">N° RPPS : {{ $medecin->rpps ?? 'N/A' }}</p>
            <p style="font-size:9pt; color:#6B7A99;">{{ now()->format('d/m/Y') }}</p>
        </div>
    </div>

    <div class="doc-title">📄 COMPTE-RENDU DE CONSULTATION</div>

    {{-- Infos patient & consultation --}}
    <div class="info-grid">
        <div class="info-box">
            <h4>Patient</h4>
            <p>{{ $patient->nom_complet }}</p>
            <p class="sub">
                Né(e) le {{ $patient->date_naissance?->format('d/m/Y') ?? '—' }}
                @if($patient->age)({{ $patient->age }} ans)@endif
            </p>
            @if($patient->cin)<p class="sub">CIN : {{ $patient->cin }}</p>@endif
        </div>
        <div class="info-box">
            <h4>Consultation</h4>
            <p>{{ $consultation->date->format('d/m/Y') }}</p>
            <p class="sub">Dr. {{ $medecin->name }}</p>
            <p class="sub">Motif : {{ $consultation->motif_principal }}</p>
        </div>
    </div>

    {{-- Constantes vitales --}}
    @if($vitalSigns)
    <div class="section">
        <div class="section-title">Constantes vitales</div>
        <div class="vitals-grid">
            @if($vitalSigns->tension_systolique)
            <div class="vital-item">
                <div class="label">Tension</div>
                <div class="value">{{ $vitalSigns->tension_systolique }}/{{ $vitalSigns->tension_diastolique }}</div>
                <div class="label">mmHg</div>
            </div>
            @endif
            @if($vitalSigns->poids)
            <div class="vital-item">
                <div class="label">Poids</div>
                <div class="value">{{ $vitalSigns->poids }} kg</div>
                @if($vitalSigns->imc)<div class="label">IMC: {{ $vitalSigns->imc }}</div>@endif
            </div>
            @endif
            @if($vitalSigns->temperature)
            <div class="vital-item">
                <div class="label">Température</div>
                <div class="value">{{ $vitalSigns->temperature }}°C</div>
            </div>
            @endif
            @if($vitalSigns->pouls)
            <div class="vital-item">
                <div class="label">Pouls</div>
                <div class="value">{{ $vitalSigns->pouls }}</div>
                <div class="label">bpm</div>
            </div>
            @endif
            @if($vitalSigns->saturation)
            <div class="vital-item">
                <div class="label">SpO2</div>
                <div class="value">{{ $vitalSigns->saturation }}%</div>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Observations --}}
    @if($consultation->observations)
    <div class="section">
        <div class="section-title">Observations / Examen clinique</div>
        <div class="section-content">{{ $consultation->observations }}</div>
    </div>
    @endif

    {{-- Diagnostic --}}
    @if($consultation->diagnostic)
    <div class="section">
        <div class="section-title">Diagnostic</div>
        <div class="section-content" style="font-weight:bold">{{ $consultation->diagnostic }}</div>
    </div>
    @endif

    {{-- Prescription --}}
    @if($prescriptions && $prescriptions->isNotEmpty())
    <div class="section">
        <div class="section-title">Prescription médicale (℞)</div>
        @foreach($prescriptions as $i => $rx)
        <div class="rx-item">
            <strong>{{ $i+1 }}. {{ $rx->medicament }}</strong><br>
            <span>{{ $rx->posologie }} — {{ $rx->duree }}</span>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        <div>
            <p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
            <p>Ce document est confidentiel.</p>
        </div>
        <div>
            <div class="signature-line">
                Signature & Cachet<br>
                Dr. {{ $medecin->name }}
            </div>
        </div>
    </div>

</body>
</html>

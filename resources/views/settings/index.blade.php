@extends('layouts.app')

@section('title', 'Paramètres du cabinet')

@section('content')
<div class="page-header">
    <div class="page-header-content">
        <div class="page-title-group">
            <h1 class="page-title">
                <span class="page-icon">⚙️</span>
                Paramètres du cabinet
            </h1>
            <p class="page-subtitle">Modifiez les informations affichées sur vos ordonnances et certificats</p>
        </div>
    </div>
</div>

<div class="settings-container">

    @if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        @method('PUT')

        {{-- ===== MÉDECIN ===== --}}
        <div class="settings-card">
            <div class="card-header-settings">
                <span class="card-icon">👨‍⚕️</span>
                <div>
                    <h2>Informations du médecin (Français)</h2>
                    <p>Ces informations apparaissent en haut à gauche des documents</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="doctor_name_fr">Nom complet du médecin</label>
                    <input type="text" id="doctor_name_fr" name="doctor_name_fr"
                           value="{{ $settings['doctor_name_fr'] ?? '' }}"
                           placeholder="Ex : Dr. Ala-eddine MOUQLA">
                </div>

                <div class="form-group full-width">
                    <label for="doctor_title_fr">Spécialité / Titre</label>
                    <input type="text" id="doctor_title_fr" name="doctor_title_fr"
                           value="{{ $settings['doctor_title_fr'] ?? '' }}"
                           placeholder="Ex : MEDECIN GENERALISTE">
                </div>

                <div class="form-group full-width">
                    <label>Qualifications (une par ligne)</label>
                </div>

                @foreach([1,2,3,4] as $i)
                <div class="form-group full-width">
                    <input type="text" name="doctor_qual{{ $i }}_fr"
                           value="{{ $settings['doctor_qual'.$i.'_fr'] ?? '' }}"
                           placeholder="Qualification {{ $i }}">
                </div>
                @endforeach
            </div>
        </div>

        {{-- ===== CABINET ===== --}}
        <div class="settings-card">
            <div class="card-header-settings">
                <span class="card-icon">🏥</span>
                <div>
                    <h2>Informations du cabinet</h2>
                    <p>Ces informations apparaissent dans le pied de page des documents</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="clinic_city">Ville</label>
                    <input type="text" id="clinic_city" name="clinic_city"
                           value="{{ $settings['clinic_city'] ?? '' }}"
                           placeholder="Ex : Oujda">
                </div>

                <div class="form-group">
                    <label for="clinic_inpe">N° INPE (Certificat)</label>
                    <input type="text" id="clinic_inpe" name="clinic_inpe"
                           value="{{ $settings['clinic_inpe'] ?? '' }}"
                           placeholder="Ex : 031128994">
                </div>

                <div class="form-group">
                    <label for="clinic_phone_fix">Téléphone fixe</label>
                    <input type="text" id="clinic_phone_fix" name="clinic_phone_fix"
                           value="{{ $settings['clinic_phone_fix'] ?? '' }}"
                           placeholder="Ex : 0536740210">
                </div>

                <div class="form-group">
                    <label for="clinic_phone_gsm">GSM</label>
                    <input type="text" id="clinic_phone_gsm" name="clinic_phone_gsm"
                           value="{{ $settings['clinic_phone_gsm'] ?? '' }}"
                           placeholder="Ex : 0624622704">
                </div>

                <div class="form-group full-width">
                    <label for="clinic_address">Adresse complète</label>
                    <input type="text" id="clinic_address" name="clinic_address"
                           value="{{ $settings['clinic_address'] ?? '' }}"
                           placeholder="Ex : Lazaret, Boulevard Ennarjis n°29, Oujda">
                </div>
            </div>
        </div>

        {{-- ===== APERÇU ===== --}}
        <div class="settings-card preview-card">
            <div class="card-header-settings">
                <span class="card-icon">👁️</span>
                <div>
                    <h2>Aperçu de l'en-tête</h2>
                    <p>Prévisualisation de l'en-tête du document</p>
                </div>
            </div>

            <div class="preview-header">
                <div class="preview-left">
                    <div id="preview-name" class="preview-doctor-name">{{ $settings['doctor_name_fr'] ?? '' }}</div>
                    <div id="preview-title" class="preview-doctor-title">{{ $settings['doctor_title_fr'] ?? '' }}</div>
                    @foreach([1,2,3,4] as $i)
                        <div id="preview-qual{{ $i }}" class="preview-qual">{{ $settings['doctor_qual'.$i.'_fr'] ?? '' }}</div>
                    @endforeach
                </div>
                <div class="preview-center">⚕</div>
                <div class="preview-right">
                    <img src="{{ asset('images/arabic_header.png') }}" alt="En-tête arabe" style="max-width:140px;">
                </div>
            </div>
            <div class="preview-footer">
                <span id="preview-address">{{ $settings['clinic_address'] ?? '' }}</span>
                &nbsp;|&nbsp;
                Fix : <span id="preview-fix">{{ $settings['clinic_phone_fix'] ?? '' }}</span>
                &nbsp;/&nbsp; GSM : <span id="preview-gsm">{{ $settings['clinic_phone_gsm'] ?? '' }}</span>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">
                💾 Sauvegarder les paramètres
            </button>
        </div>

    </form>
</div>

<style>
.settings-container {
    max-width: 860px;
    margin: 0 auto;
    padding: 0 0 40px;
}

.alert-success {
    background: #d1fae5;
    border: 1px solid #6ee7b7;
    color: #065f46;
    padding: 14px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-weight: 600;
}

.settings-card {
    background: var(--card-bg, #fff);
    border: 1px solid var(--border-color, #e5e7eb);
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 20px;
}

.card-header-settings {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 22px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border-color, #e5e7eb);
}

.card-icon {
    font-size: 28px;
    line-height: 1;
    margin-top: 2px;
}

.card-header-settings h2 {
    font-size: 15pt;
    font-weight: 700;
    margin: 0 0 4px;
    color: var(--text-primary, #111827);
}

.card-header-settings p {
    font-size: 9pt;
    color: var(--text-muted, #6b7280);
    margin: 0;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    font-size: 9pt;
    font-weight: 600;
    color: var(--text-muted, #374151);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-group input {
    padding: 10px 14px;
    border: 1px solid var(--border-color, #d1d5db);
    border-radius: 8px;
    font-size: 10pt;
    background: var(--input-bg, #f9fafb);
    color: var(--text-primary, #111827);
    transition: border-color 0.2s;
    width: 100%;
}

.form-group input:focus {
    outline: none;
    border-color: #1a7a9a;
    background: #fff;
}

/* Aperçu */
.preview-card { background: #f0f9ff; border-color: #bae6fd; }

.preview-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border: 2px solid #1a7a9a;
    border-radius: 8px;
    padding: 14px 18px;
    background: #fff;
    margin-bottom: 10px;
}

.preview-left { flex: 1; }

.preview-doctor-name {
    font-size: 13pt;
    font-weight: bold;
    color: #1a7a9a;
}

.preview-doctor-title {
    font-size: 10pt;
    font-weight: bold;
    color: #1a7a9a;
    margin-bottom: 4px;
}

.preview-qual {
    font-size: 7.5pt;
    color: #1a7a9a;
    line-height: 1.5;
}

.preview-center {
    font-size: 36pt;
    color: #1a7a9a;
    text-align: center;
    padding: 0 20px;
}

.preview-right { text-align: right; }

.preview-footer {
    text-align: center;
    font-size: 8.5pt;
    color: #1a7a9a;
    border-top: 1.5px solid #1a7a9a;
    padding-top: 8px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 10px;
}

.btn-save {
    background: linear-gradient(135deg, #1a7a9a, #0e5a75);
    color: #fff;
    border: none;
    padding: 14px 32px;
    border-radius: 10px;
    font-size: 11pt;
    font-weight: 700;
    cursor: pointer;
    transition: opacity 0.2s, transform 0.15s;
    letter-spacing: 0.3px;
}

.btn-save:hover {
    opacity: 0.92;
    transform: translateY(-1px);
}
</style>

<script>
// Mise à jour en temps réel de l'aperçu
function livePreview(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    if (input && preview) {
        input.addEventListener('input', () => { preview.textContent = input.value; });
    }
}

livePreview('doctor_name_fr',  'preview-name');
livePreview('doctor_title_fr', 'preview-title');
[1,2,3,4].forEach(i => livePreview('doctor_qual'+i+'_fr', 'preview-qual'+i));

// Adresse et téléphones
['clinic_address','clinic_phone_fix','clinic_phone_gsm'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
        el.addEventListener('input', () => {
            const preview = document.getElementById('preview-' + id.replace('clinic_','').replace('_fix','fix').replace('_gsm','gsm').replace('_address','address').replace('phone',''));
            if (preview) preview.textContent = el.value;
        });
    }
});
</script>
@endsection

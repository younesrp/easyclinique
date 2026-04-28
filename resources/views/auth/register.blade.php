@extends('layouts.auth')

@section('title', 'Inscription')

@section('content')
<div class="bg-white rounded-2xl shadow-modal p-8 my-8">

    {{-- Logo --}}
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary mb-4">
            <span class="text-3xl">🏥</span>
        </div>
        <h1 class="text-2xl font-bold text-ink">Créer un compte</h1>
        <p class="text-ink-muted text-sm mt-1">Rejoignez EasyClinique</p>
    </div>

    {{-- Erreurs globales --}}
    @if($errors->any())
        <div class="mb-5 p-4 bg-danger/10 border border-danger/20 rounded-xl">
            <p class="text-sm text-danger font-medium">
                {{ $errors->first() }}
            </p>
        </div>
    @endif

    {{-- Formulaire --}}
    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf

        <x-form-input
            name="name"
            label="Nom complet"
            placeholder="Dr. Martin Dupont"
            :required="true"
            :value="old('name')"
        />

        <x-form-input
            name="email"
            label="Adresse email"
            type="email"
            placeholder="dr.martin@easyclinique.ma"
            :required="true"
            :value="old('email')"
        />

        <div class="space-y-1">
            <label class="block text-sm font-medium text-ink-muted">Rôle <span class="text-danger">*</span></label>
            <select name="role" id="role-select" class="form-input {{ $errors->has('role') ? 'form-input-error' : '' }}" required onchange="toggleMedecinFields()">
                <option value="">— Sélectionner un rôle —</option>
                <option value="medecin" {{ old('role') === 'medecin' ? 'selected' : '' }}>Médecin</option>
                <option value="secretaire" {{ old('role') === 'secretaire' ? 'selected' : '' }}>Secrétaire</option>
            </select>
            @error('role')<p class="text-xs text-danger mt-1">{{ $message }}</p>@enderror
        </div>

        <div id="medecin-fields" class="{{ old('role') === 'medecin' ? '' : 'hidden' }} space-y-4 border-l-2 border-primary/20 pl-4 ml-1">
            <x-form-input
                name="specialite"
                label="Spécialité"
                placeholder="Ex: Médecine générale, Cardiologue..."
                :value="old('specialite')"
            />
            <x-form-input
                name="rpps"
                label="Numéro RPPS"
                placeholder="Ex: 10003456789"
                :value="old('rpps')"
            />
        </div>

        <div class="space-y-1">
            <label for="password" class="block text-sm font-medium text-ink-muted">
                Mot de passe <span class="text-danger">*</span>
            </label>
            <input
                type="password"
                id="password"
                name="password"
                required
                placeholder="••••••••"
                class="form-input {{ $errors->has('password') ? 'form-input-error' : '' }}"
            >
            @error('password')
                <p class="text-xs text-danger mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-1">
            <label for="password_confirmation" class="block text-sm font-medium text-ink-muted">
                Confirmer le mot de passe <span class="text-danger">*</span>
            </label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
                placeholder="••••••••"
                class="form-input"
            >
        </div>

        <button
            type="submit"
            class="w-full btn-primary justify-center py-3 text-base font-semibold mt-2"
        >
            S'inscrire
        </button>
    </form>

    <div class="mt-6 pt-6 border-t border-gray-100 text-center">
        <p class="text-sm text-ink-muted">
            Vous avez déjà un compte ?
            <a href="{{ route('login') }}" class="text-primary font-semibold hover:underline">Se connecter</a>
        </p>
    </div>
</div>

<script>
    function toggleMedecinFields() {
        const role = document.getElementById('role-select').value;
        const fields = document.getElementById('medecin-fields');
        if (role === 'medecin') {
            fields.classList.remove('hidden');
        } else {
            fields.classList.add('hidden');
        }
    }
</script>
@endsection

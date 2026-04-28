@extends('layouts.auth')

@section('title', 'Connexion')

@section('content')
<div class="bg-white rounded-2xl shadow-modal p-8">

    {{-- Logo --}}
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary mb-4">
            <span class="text-3xl">🏥</span>
        </div>
        <h1 class="text-2xl font-bold text-ink">EasyClinique</h1>
        <p class="text-ink-muted text-sm mt-1">Connectez-vous à votre espace médical</p>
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
    <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
        @csrf

        <x-form-input
            name="email"
            label="Adresse email"
            type="email"
            placeholder="dr.martin@easyclinique.ma"
            :required="true"
            :value="old('email')"
        />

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

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-ink-muted cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-primary focus:ring-primary">
                Se souvenir de moi
            </label>
        </div>

        <button
            type="submit"
            class="w-full btn-primary justify-center py-3 text-base font-semibold"
        >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            Se connecter
        </button>
    </form>

    <div class="mt-6 pt-6 border-t border-gray-100 text-center">
        <p class="text-sm text-ink-muted">
            Vous n'avez pas de compte ?
            <a href="{{ route('register') }}" class="text-primary font-semibold hover:underline">S'inscrire</a>
        </p>
    </div>
</div>
@endsection

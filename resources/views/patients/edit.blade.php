@extends('layouts.app')

@section('title', 'Modifier ' . $patient->nom_complet)
@section('page-title', 'Modifier le patient')
@section('page-subtitle', $patient->nom_complet)

@section('header-action')
    <a href="{{ route('patients.show', $patient) }}" class="btn-ghost">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Retour
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('patients.update', $patient) }}" class="max-w-4xl">
    @csrf
    @method('PUT')
    @include('patients._form', ['patient' => $patient, 'medecins' => $medecins])
    <div class="mt-6 flex items-center gap-3">
        <x-btn type="submit" variant="primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Enregistrer les modifications
        </x-btn>
        <a href="{{ route('patients.show', $patient) }}" class="btn-ghost">Annuler</a>
    </div>
</form>
@endsection

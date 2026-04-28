@extends('layouts.app')

@section('title', 'Patients')
@section('page-title', 'Gestion des patients')
@section('page-subtitle', 'Recherchez, consultez et gérez les dossiers patients')

@section('content')
    <livewire:search-patients />
@endsection

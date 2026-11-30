@extends('layouts.admin')
@section('title', 'Fiche employé')

@section('content')
    <header class="workspace-directory-heading">
        <div><a class="workspace-text-link mb-2" href="{{ route('employees.index') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> Employés</a><h1>{{ $employee->first_name }} {{ $employee->last_name }}</h1>
        <p>{{ $employee->role ?: 'Fiche employé' }} @if ($employee->department) · {{ $employee->department }} @endif</p></div>
        <div class="workspace-form-actions"><a class="workspace-secondary" href="{{ route('employees.export-single', $employee) }}"><i class="ph ph-download-simple" aria-hidden="true"></i> Télécharger le PDF</a><a class="workspace-button" href="{{ route('employees.edit', $employee) }}">Modifier la fiche</a></div>
    </header>
    <section class="workspace-panel">
        <dl class="workspace-details">
            <div><dt>Adresse e-mail</dt><dd>{{ $employee->email }}</dd></div>
            <div><dt>Téléphone</dt><dd>{{ $employee->phone }}</dd></div>
            <div><dt>Adresse</dt><dd>{{ $employee->address ?: '—' }}</dd></div>
            <div><dt>Embauche</dt><dd>{{ $employee->hired_at?->format('d/m/Y') ?? '—' }}</dd></div>
            <div><dt>Statut</dt><dd><span class="workspace-status" data-status="{{ $employee->status }}">{{ $employee->status === 'active' ? 'Actif' : 'Inactif' }}</span></dd></div>
            <div><dt>Compte lié</dt><dd>{{ $employee->user?->email ?? 'Aucun compte' }}</dd></div>
            <div><dt>Documents</dt><dd>{{ $employee->files_count }}</dd></div>
            <div><dt>Demandes de congé</dt><dd>{{ $employee->leave_requests_count }}</dd></div>
        </dl>
    </section>
@endsection

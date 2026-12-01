@extends('layouts.admin')
@php $label = $employee->exists ? 'Modifier la fiche' : 'Ajouter un employé'; @endphp
@section('title', $label)

@section('content')
    <header class="workspace-directory-heading"><div><a class="workspace-text-link mb-2" href="{{ route('employees.index') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> Employés</a><h1>{{ $label }}</h1></div></header>
    <section class="workspace-panel">
        <form method="post" class="workspace-form" action="{{ $employee->exists ? route('employees.update', $employee) : route('employees.store') }}">
            @csrf
            @if ($employee->exists) @method('PUT') @endif
            <div class="workspace-form-grid">
                @include('includes.workspace-input', ['name' => 'first_name', 'label' => 'Prénom', 'value' => $employee->first_name, 'required' => true])
                @include('includes.workspace-input', ['name' => 'last_name', 'label' => 'Nom', 'value' => $employee->last_name, 'required' => true])
                @include('includes.workspace-input', ['name' => 'email', 'label' => 'Adresse e-mail', 'value' => $employee->email, 'type' => 'email', 'required' => true])
                @include('includes.workspace-input', ['name' => 'phone', 'label' => 'Téléphone', 'value' => $employee->phone, 'type' => 'tel', 'required' => true])
                @include('includes.workspace-input', ['name' => 'role', 'label' => 'Poste', 'value' => $employee->role])
                @include('includes.workspace-input', ['name' => 'department', 'label' => 'Service', 'value' => $employee->department])
                @include('includes.workspace-input', ['name' => 'address', 'label' => 'Adresse', 'value' => $employee->address])
                @include('includes.workspace-input', ['name' => 'hired_at', 'label' => 'Date d’embauche', 'value' => $employee->hired_at?->format('Y-m-d'), 'type' => 'date'])
            </div>
            <div class="workspace-field"><label for="status">Statut</label><select class="workspace-input" name="status" id="status">
                <option value="active" @selected(old('status', $employee->status ?? 'active') === 'active')>Actif</option>
                <option value="inactive" @selected(old('status', $employee->status) === 'inactive')>Inactif</option>
            </select></div>
            <button type="submit" class="workspace-button">Enregistrer la fiche</button>
        </form>
    </section>
@endsection

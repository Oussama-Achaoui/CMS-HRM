@extends('layouts.admin')
@php $label = $employeeFile->exists ? 'Modifier le document' : 'Ajouter un document'; @endphp
@section('title', $label)

@section('content')
    <header class="workspace-directory-heading"><div><a class="workspace-text-link mb-2" href="{{ route('employee-files.index') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> Dossiers du personnel</a><h1>{{ $label }}</h1></div></header>
    <section class="workspace-panel">
        @if ($employees->isEmpty())
            <div class="workspace-empty"><h2>Ajoutez d’abord un employé</h2><a class="workspace-button" href="{{ route('employees.create') }}">Ajouter une fiche</a></div>
        @else
            <form class="workspace-form" enctype="multipart/form-data" method="post" action="{{ $employeeFile->exists ? route('employee-files.update', $employeeFile) : route('employee-files.store') }}">
                @csrf @if ($employeeFile->exists) @method('PUT') @endif
                <div class="workspace-field"><label for="employee_id">Employé</label><select id="employee_id" name="employee_id" class="workspace-input" required>
                    <option value="">Choisir un employé</option>
                    @foreach ($employees as $employee)<option value="{{ $employee->id }}" @selected((int) old('employee_id', $employeeFile->employee_id) === $employee->id)>{{ $employee->first_name }} {{ $employee->last_name }}</option>@endforeach
                </select></div>
                @include('includes.workspace-input', ['name' => 'file_type', 'label' => 'Type de document', 'value' => $employeeFile->file_type, 'required' => true, 'maxlength' => 100])
                @include('includes.workspace-input', ['name' => 'file', 'label' => $employeeFile->exists ? 'Remplacer le fichier' : 'Fichier', 'type' => 'file', 'required' => !$employeeFile->exists, 'accept' => '.pdf,.docx,.xlsx,.jpg,.jpeg,.png'])
                <p class="workspace-form-hint">PDF, DOCX, XLSX, JPG ou PNG, jusqu’à 10 Mo. Le document sera accessible à l’employé et aux administrateurs.</p>
                <button class="workspace-button" type="submit">Enregistrer le document</button>
            </form>
        @endif
    </section>
@endsection

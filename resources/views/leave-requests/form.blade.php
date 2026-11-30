@extends('layouts.admin')
@php $label = $leaveRequest->exists ? 'Modifier la demande' : 'Nouvelle demande de congé'; @endphp
@section('title', $label)

@section('content')
    <header class="workspace-directory-heading"><div><a class="workspace-text-link mb-2" href="{{ route('leave-requests.index') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> Congés</a><h1>{{ $label }}</h1></div></header>
    <section class="workspace-panel">
        @if ($employees->isEmpty())
            <div class="workspace-empty"><h2>Ajoutez d’abord un employé</h2><a class="workspace-button" href="{{ route('employees.create') }}">Ajouter une fiche</a></div>
        @else
            <form method="post" class="workspace-form" action="{{ $leaveRequest->exists ? route('leave-requests.update', $leaveRequest) : route('leave-requests.store') }}">
                @csrf
                @if ($leaveRequest->exists) @method('PUT') @endif
                <div class="workspace-field"><label for="employee_id">Employé</label><select id="employee_id" name="employee_id" class="workspace-input" required>
                    <option value="">Choisir un employé</option>
                    @foreach ($employees as $employee)<option value="{{ $employee->id }}" @selected((int) old('employee_id', $leaveRequest->employee_id) === $employee->id)>{{ $employee->first_name }} {{ $employee->last_name }}</option>@endforeach
                </select></div>
                @include('leave-requests.fields')
                <button class="workspace-button" type="submit">Enregistrer la demande</button>
            </form>
        @endif
    </section>
@endsection

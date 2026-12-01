@extends('layouts.admin')
@section('title', 'Document du personnel')

@section('content')
    <header class="workspace-directory-heading"><div><a class="workspace-text-link mb-2" href="{{ route('employee-files.index') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> Dossiers du personnel</a><h1>{{ $employeeFile->displayName() }}</h1></div>
        <div class="workspace-form-actions"><a class="workspace-secondary" href="{{ route('employee-files.edit', $employeeFile) }}">Modifier</a><a class="workspace-button" href="{{ route('employee-files.download', $employeeFile) }}">Télécharger</a></div></header>
    <section class="workspace-panel">
        <dl class="workspace-details">
            <div><dt>Employé</dt><dd>{{ $employeeFile->employee->first_name }} {{ $employeeFile->employee->last_name }}</dd></div>
            <div><dt>Type de document</dt><dd>{{ $employeeFile->file_type }}</dd></div>
        </dl>
        <form class="mt-4" method="post" action="{{ route('employee-files.destroy', $employeeFile) }}" data-confirm="Supprimer ce document ?">@csrf @method('DELETE')<button class="workspace-secondary workspace-danger" type="submit">Supprimer le document</button></form>
    </section>
@endsection

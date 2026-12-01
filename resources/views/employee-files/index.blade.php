@extends('layouts.admin')
@section('title', 'Dossiers du personnel')

@section('content')
    <header class="workspace-directory-heading"><div><h1>Dossiers du personnel</h1><p>Gérez les documents privés associés à chaque employé.</p></div>
        <a class="workspace-button" href="{{ route('employee-files.create') }}"><i class="ph ph-plus" aria-hidden="true"></i> Ajouter un document</a></header>
    <section class="workspace-directory">
        @if ($employeeFiles->count())
            <div class="table-responsive" tabindex="0" aria-label="Documents du personnel">
                <table class="table"><thead><tr><th scope="col">Document</th><th scope="col">Employé</th><th scope="col">Type</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
                    <tbody>@foreach ($employeeFiles as $file)
                        <tr><th scope="row"><a href="{{ route('employee-files.show', $file) }}">{{ $file->displayName() }}</a></th>
                            <td>{{ $file->employee->first_name }} {{ $file->employee->last_name }}</td><td>{{ $file->file_type }}</td>
                            <td><a class="workspace-text-link" href="{{ route('employee-files.download', $file) }}"><i class="ph ph-download-simple" aria-hidden="true"></i> Télécharger</a></td></tr>
                    @endforeach</tbody>
                </table>
            </div>
            {{ $employeeFiles->links('pagination::bootstrap-4') }}
        @else
            <div class="workspace-empty"><h2>Aucun document</h2><p>Ajoutez un document pour constituer le dossier d’un employé.</p></div>
        @endif
    </section>
@endsection

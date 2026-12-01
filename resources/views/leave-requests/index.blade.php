@extends('layouts.admin')
@section('title', 'Congés')

@section('content')
    <header class="workspace-directory-heading"><div><h1>Congés</h1><p>Suivez les demandes et enregistrez les décisions.</p></div>
        <a class="workspace-button" href="{{ route('leave-requests.create') }}"><i class="ph ph-plus" aria-hidden="true"></i> Ajouter une demande</a></header>
    <section class="workspace-directory">
        <nav class="workspace-tabs" aria-label="Filtrer les congés">
            @foreach (['' => 'Toutes'] + \App\Models\LeaveRequest::STATUSES as $key => $label)
                <a href="{{ route('leave-requests.index', $key ? ['status' => $key] : []) }}" @if (($status ?? '') === $key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        @if ($leaveRequests->count())
            <div class="table-responsive" tabindex="0" aria-label="Demandes de congé">
                <table class="table"><thead><tr><th scope="col">Employé</th><th scope="col">Type</th><th scope="col">Période</th><th scope="col">Statut</th></tr></thead>
                    <tbody>@foreach ($leaveRequests as $leave)
                        <tr><th scope="row"><a href="{{ route('leave-requests.show', $leave) }}">{{ $leave->employee->first_name }} {{ $leave->employee->last_name }}</a></th>
                            <td>{{ $leave->type }}</td><td>{{ $leave->start_date->format('d/m/Y') }} au {{ $leave->end_date->format('d/m/Y') }}</td>
                            <td><span class="workspace-status" data-status="{{ $leave->status }}">{{ \App\Models\LeaveRequest::STATUSES[$leave->status] }}</span></td></tr>
                    @endforeach</tbody>
                </table>
            </div>
            {{ $leaveRequests->links('pagination::bootstrap-4') }}
        @else
            <div class="workspace-empty"><h2>Aucune demande de congé</h2><p>Les demandes correspondant à ce filtre s’afficheront ici.</p></div>
        @endif
    </section>
@endsection

@extends('layouts.admin')
@section('title', 'Demande de congé')

@section('content')
    <header class="workspace-directory-heading">
        <div><a class="workspace-text-link mb-2" href="{{ route('leave-requests.index') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> Congés</a><h1>Demande de congé</h1><p>{{ $leaveRequest->employee->first_name }} {{ $leaveRequest->employee->last_name }}</p></div>
        @if ($leaveRequest->status === 'pending')<a class="workspace-secondary" href="{{ route('leave-requests.edit', $leaveRequest) }}">Modifier la demande</a>@endif
    </header>
    <div class="workspace-panels">
        <section class="workspace-panel">
            <dl class="workspace-details">
                <div><dt>Type</dt><dd>{{ $leaveRequest->type }}</dd></div>
                <div><dt>Statut</dt><dd><span class="workspace-status" data-status="{{ $leaveRequest->status }}">{{ \App\Models\LeaveRequest::STATUSES[$leaveRequest->status] }}</span></dd></div>
                <div><dt>Début</dt><dd>{{ $leaveRequest->start_date->format('d/m/Y') }}</dd></div>
                <div><dt>Fin</dt><dd>{{ $leaveRequest->end_date->format('d/m/Y') }}</dd></div>
                <div><dt>Motif</dt><dd>{{ $leaveRequest->reason }}</dd></div>
                @if ($leaveRequest->decided_at)<div><dt>Décision</dt><dd>{{ $leaveRequest->decided_at->format('d/m/Y') }}{{ $leaveRequest->decidedBy ? ' · '.$leaveRequest->decidedBy->name : '' }}</dd></div>@endif
                @if ($leaveRequest->decision_note)<div><dt>Commentaire</dt><dd>{{ $leaveRequest->decision_note }}</dd></div>@endif
            </dl>
        </section>
        @if ($leaveRequest->status === 'pending')
            <section class="workspace-panel">
                <header class="workspace-section-heading"><h2>Traiter la demande</h2></header>
                <form class="workspace-form" method="post" action="{{ route('leave-requests.decide', $leaveRequest) }}">@csrf @method('PATCH')
                    <div class="workspace-field"><label for="status">Décision</label><select class="workspace-input" name="status" id="status"><option value="approved">Approuver</option><option value="rejected" @selected(old('status') === 'rejected')>Refuser</option></select></div>
                    @include('includes.workspace-input', ['name' => 'decision_note', 'label' => 'Commentaire', 'maxlength' => 255])
                    <p class="workspace-form-hint">Un commentaire est requis en cas de refus.</p>
                    <button class="workspace-button" type="submit">Enregistrer la décision</button>
                </form>
                <form class="mt-4" method="post" action="{{ route('leave-requests.destroy', $leaveRequest) }}" data-confirm="Supprimer cette demande ?">@csrf @method('DELETE')<button class="workspace-secondary workspace-danger" type="submit">Supprimer la demande</button></form>
            </section>
        @endif
    </div>
@endsection

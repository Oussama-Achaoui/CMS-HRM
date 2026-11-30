@extends('layouts.admin')
@section('title', 'Mon espace')

@section('content')
    <header class="workspace-hero">
        <div class="workspace-hero-copy"><span class="workspace-kicker"><i class="ph ph-user-circle" aria-hidden="true"></i> Mon espace</span>
            <h1>Bonjour {{ $employee->first_name }}</h1><p>Retrouvez vos demandes de congé et vos documents.</p>
            <a class="workspace-button" href="#nouveau-conge"><i class="ph ph-plus" aria-hidden="true"></i> Demander un congé</a>
        </div>
    </header>
    <div class="workspace-panels workspace-section">
        <section class="workspace-panel" aria-labelledby="leave-heading">
            <header class="workspace-section-heading"><h2 id="leave-heading">Mes demandes de congé</h2></header>
            <ul class="workspace-actions workspace-mobile-list">
                @forelse ($leaveRequests as $item)
                    <li class="py-3">
                        <p><strong>{{ $item->type }}</strong> · {{ $item->start_date->format('d/m/Y') }} au {{ $item->end_date->format('d/m/Y') }}</p>
                        <p><span class="workspace-status" data-status="{{ $item->status }}">{{ \App\Models\LeaveRequest::STATUSES[$item->status] }}</span></p>
                        @if ($item->decision_note)<p class="workspace-muted">{{ $item->decision_note }}</p>@endif
                        @if ($item->status === 'pending')
                            <form class="mt-2" method="post" action="{{ route('staff.leave.cancel', $item) }}" data-confirm="Annuler cette demande ?">@csrf @method('PATCH')
                                <button class="workspace-secondary" type="submit">Annuler la demande</button>
                            </form>
                        @endif
                    </li>
                @empty <li class="workspace-muted">Aucune demande pour le moment.</li>
                @endforelse
            </ul>
            {{ $leaveRequests->links('pagination::bootstrap-4') }}
        </section>
        <section class="workspace-panel" aria-labelledby="files-heading">
            <header class="workspace-section-heading"><h2 id="files-heading">Mes documents</h2></header>
            <ul class="workspace-actions">
                @forelse ($files as $file)
                    <li><a href="{{ route('staff.files.download', $file) }}"><span class="workspace-icon"><i class="ph ph-files" aria-hidden="true"></i></span><span>{{ $file->displayName() }}<br><small class="workspace-muted">{{ $file->file_type }}</small></span><i class="ph ph-download-simple" aria-hidden="true"></i></a></li>
                @empty <li class="workspace-muted">Aucun document partagé.</li>
                @endforelse
            </ul>
        </section>
    </div>
    <section class="workspace-panel workspace-section" id="nouveau-conge" aria-labelledby="new-leave-heading">
        <header class="workspace-section-heading"><h2 id="new-leave-heading">Nouvelle demande de congé</h2></header>
        <form class="workspace-form" method="post" action="{{ route('staff.leave') }}">
            @csrf
            @include('leave-requests.fields', ['leaveRequest' => null])
            <button class="workspace-button" type="submit">Envoyer la demande</button>
        </form>
    </section>
@endsection

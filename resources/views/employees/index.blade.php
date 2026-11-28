@extends('layouts.admin')

@section('title', 'Employés')

@section('content')
    <div class="workspace-page">
        <header class="workspace-directory-heading">
            <div>
                <h1>Employés</h1>
                <p>Retrouvez les coordonnées et les fiches de votre équipe.</p>
            </div>
            <a class="workspace-button" href="{{ route('employees.create') }}"><i class="ph ph-plus" aria-hidden="true"></i> Ajouter un employé</a>
        </header>

        @if (session('success'))
            <p class="workspace-notice" role="status">{{ session('success') }}</p>
        @endif

        <section class="workspace-directory" aria-label="Répertoire des employés">
            <form class="workspace-search" action="{{ route('employees.index') }}" method="get" role="search">
                <div>
                    <label for="employee-search">Rechercher un employé</label>
                    <input class="workspace-input" type="search" id="employee-search" name="q" value="{{ $search }}" maxlength="100" placeholder="Nom, adresse e-mail ou poste">
                </div>
                <button class="workspace-button" type="submit"><i class="ph ph-magnifying-glass" aria-hidden="true"></i> Rechercher</button>
                @if ($search !== '')
                    <a class="workspace-text-link" href="{{ route('employees.index') }}">Effacer la recherche</a>
                @endif
            </form>

            @if ($employees->isEmpty())
                <div class="workspace-empty">
                    <span class="workspace-icon"><i class="ph ph-users" aria-hidden="true"></i></span>
                    <h2>{{ $search === '' ? 'Aucun employé à afficher' : 'Aucun résultat' }}</h2>
                    <p>{{ $search === '' ? 'Ajoutez une fiche pour commencer à constituer votre répertoire.' : 'Vérifiez l’orthographe ou essayez un autre terme.' }}</p>
                </div>
            @else
                <div class="table-responsive" role="region" aria-label="Liste des employés" tabindex="0">
                    <table class="table">
                        <caption class="sr-only">{{ $employees->total() }} {{ $employees->total() === 1 ? 'fiche' : 'fiches' }}</caption>
                        <thead><tr><th scope="col">Nom</th><th scope="col">Poste</th><th scope="col">Adresse e-mail</th><th scope="col">Téléphone</th><th class="text-right" scope="col">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($employees as $employee)
                                @php $name = trim($employee->first_name . ' ' . $employee->last_name); @endphp
                                <tr>
                                    <th scope="row"><a class="workspace-person" href="{{ route('employees.show', $employee) }}"><span class="workspace-initials" aria-hidden="true">{{ mb_strtoupper(mb_substr($employee->first_name, 0, 1) . mb_substr($employee->last_name, 0, 1)) }}</span>{{ $name }}</a></th>
                                    <td>{{ $employee->role ?: '—' }}</td>
                                    <td>{{ $employee->email ?: '—' }}</td>
                                    <td>{{ $employee->phone ?: '—' }}</td>
                                    <td>
                                        <div class="workspace-record-actions">
                                            <a href="{{ route('employees.edit', $employee) }}" title="Modifier" aria-label="Modifier la fiche de {{ $name }}"><i class="ph ph-pencil-simple" aria-hidden="true"></i></a>
                                            <a href="{{ route('employees.export-single', $employee) }}" title="Télécharger le PDF" aria-label="Télécharger la fiche de {{ $name }} au format PDF"><i class="ph ph-download-simple" aria-hidden="true"></i></a>
                                            <form method="post" action="{{ route('employees.destroy', $employee) }}" data-confirm="Supprimer cette fiche employé ?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Supprimer" aria-label="Supprimer la fiche de {{ $name }}"><i class="ph ph-trash" aria-hidden="true"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $employees->appends(['q' => $search])->links('pagination::bootstrap-4') }}
            @endif
        </section>
    </div>
@endsection

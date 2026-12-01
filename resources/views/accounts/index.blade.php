@extends('layouts.admin')
@section('title', 'Comptes et droits')

@section('content')
    <header class="workspace-directory-heading"><div><h1>Comptes et droits</h1><p>Attribuez des droits de publication, de gestion ou d’accès salarié.</p></div>
        <a class="workspace-button" href="{{ route('users.create') }}"><i class="ph ph-plus" aria-hidden="true"></i> Créer un compte</a></header>
    <section class="workspace-directory">
        <div class="table-responsive" tabindex="0" aria-label="Liste des comptes">
            <table class="table"><thead><tr><th scope="col">Nom</th><th scope="col">Adresse e-mail</th><th scope="col">Rôle</th><th scope="col">Fiche employé</th></tr></thead>
                <tbody>@foreach ($users as $account)
                    <tr><th scope="row"><a href="{{ route('users.edit', $account) }}">{{ $account->name }}</a></th><td>{{ $account->email }}</td>
                        <td>{{ \App\Http\Controllers\UserController::ROLES[$account->role?->name] ?? 'Aucun accès' }}</td><td>{{ $account->employee ? $account->employee->first_name.' '.$account->employee->last_name : '—' }}</td></tr>
                @endforeach</tbody>
            </table>
        </div>
        {{ $users->links('pagination::bootstrap-4') }}
    </section>
@endsection

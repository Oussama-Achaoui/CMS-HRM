@extends('layouts.admin')
@php $label = $account->exists ? 'Modifier le compte' : 'Créer un compte'; @endphp
@section('title', $label)

@section('content')
    <header class="workspace-directory-heading"><div><a class="workspace-text-link mb-2" href="{{ route('users.index') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> Comptes et droits</a><h1>{{ $label }}</h1></div></header>
    <section class="workspace-panel">
        <form class="workspace-form" method="post" action="{{ $account->exists ? route('users.update', $account) : route('users.store') }}">
            @csrf @if ($account->exists) @method('PUT') @endif
            <div class="workspace-form-grid">
                @include('includes.workspace-input', ['name' => 'name', 'label' => 'Nom', 'value' => $account->name, 'required' => true])
                @include('includes.workspace-input', ['name' => 'email', 'label' => 'Adresse e-mail', 'type' => 'email', 'value' => $account->email, 'required' => true])
                <div class="workspace-field"><label for="role">Rôle</label><select class="workspace-input" id="role" name="role" required>
                    @foreach (\App\Http\Controllers\UserController::ROLES as $key => $name)
                        @if (!auth()->user()->is($account) || $key === 'administrator')
                            <option value="{{ $key }}" @selected(old('role', $account->role?->name ?? 'employee') === $key)>{{ $name }}</option>
                        @endif
                    @endforeach
                </select></div>
                <div class="workspace-field"><label for="employee_id">Fiche employé liée</label><select class="workspace-input" id="employee_id" name="employee_id"><option value="">Aucune</option>
                    @foreach ($employees as $employee)<option value="{{ $employee->id }}" @selected((int) old('employee_id', $account->employee?->id) === $employee->id)>{{ $employee->first_name }} {{ $employee->last_name }}</option>@endforeach
                </select><p class="workspace-form-hint">Requise pour un compte employé.</p></div>
                @include('includes.workspace-input', ['name' => 'password', 'label' => 'Mot de passe', 'type' => 'password', 'required' => !$account->exists, 'autocomplete' => 'new-password', 'minlength' => 12])
                @include('includes.workspace-input', ['name' => 'password_confirmation', 'label' => 'Confirmer le mot de passe', 'type' => 'password', 'required' => !$account->exists, 'autocomplete' => 'new-password', 'minlength' => 12])
            </div>
            @if ($account->exists)<p class="workspace-form-hint">Laissez les champs de mot de passe vides pour conserver le mot de passe actuel.</p>@endif
            <button class="workspace-button" type="submit">Enregistrer le compte</button>
        </form>
        @if ($account->exists && !auth()->user()->is($account))
            <form class="mt-4" method="post" action="{{ route('users.destroy', $account) }}" data-confirm="Supprimer ce compte ?">@csrf @method('DELETE')<button class="workspace-secondary workspace-danger" type="submit">Supprimer le compte</button></form>
        @endif
    </section>
@endsection

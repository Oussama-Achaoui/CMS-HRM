<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><title>Fiche employé</title>
<style>body { font-family: DejaVu Sans, sans-serif; color: #253f34; font-size: 13px; } h1 { font-size: 24px; } th, td { padding: 8px; border-bottom: 1px solid #ddd; text-align: left; } th { width: 160px; }</style></head>
<body>
<h1>{{ $employee->first_name }} {{ $employee->last_name }}</h1>
<table>
    <tr><th>Poste</th><td>{{ $employee->role ?: '—' }}</td></tr>
    <tr><th>Service</th><td>{{ $employee->department ?: '—' }}</td></tr>
    <tr><th>Adresse e-mail</th><td>{{ $employee->email }}</td></tr>
    <tr><th>Téléphone</th><td>{{ $employee->phone }}</td></tr>
    <tr><th>Adresse</th><td>{{ $employee->address ?: '—' }}</td></tr>
    <tr><th>Embauche</th><td>{{ $employee->hired_at?->format('d/m/Y') ?? '—' }}</td></tr>
    <tr><th>Statut</th><td>{{ $employee->status === 'active' ? 'Actif' : 'Inactif' }}</td></tr>
</table>
</body>
</html>

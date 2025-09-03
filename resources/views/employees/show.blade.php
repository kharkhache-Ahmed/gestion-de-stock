@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-3">Informations de l'employé</h2>
        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>Nom:</strong> {{ $employee->nom }}</li>
            <li class="list-group-item"><strong>Email:</strong> {{ $employee->email ?? '-' }}</li>
            <li class="list-group-item"><strong>Téléphone:</strong> {{ $employee->telephone ?? '-' }}</li>
            <li class="list-group-item"><strong>Poste:</strong> {{ $employee->poste ?? '-' }}</li>
            <li class="list-group-item"><strong>Date d'embauche:</strong> {{ $employee->date_embauche }}</li>
        </ul>

        <h3>Articles Sortis</h3>

        @if ($employee->sorties->isEmpty())
            <p class="text-muted">Aucun article sorti à cet employé.</p>
        @else
            <table class="table table-bordered table-striped">
                <thead class="table-secondary">
                    <tr>
                        <th>Nom de l'article</th>
                        <th>Référence</th>
                        <th>Quantité envoyée</th>
                        <th>Localisation</th>
                        <th>Date de sortie</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employee->sorties as $sortie)
                        <tr>
                            <td>{{ $sortie->article->nom ?? 'N/A' }}</td>
                            <td>{{ $sortie->article->reference ?? 'N/A' }}</td>
                            <td>{{ $sortie->quantite_envoyee }}</td>
                            <td>{{ $sortie->localisation->nom ?? 'N/A' }}</td>
                            <td>{{ $sortie->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
@endsection

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Liste des Articles (Entrées & Sorties)</h2>

    <table>
        <thead>
            <tr>
                <th>Nom Article</th>
                <th>Référence</th>
                <th>Marché</th>
                <th>Quantité</th>
                <th>Localisation</th>
                <th>Employé</th>
                <th>Type</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($articles as $article)
                @php
                    $hasEntree = $article->entrees->isNotEmpty();
                    $hasSortie = $article->sorties->isNotEmpty();
                @endphp

                {{-- Entrées --}}
                @foreach ($article->entrees as $entree)
                    <tr>
                        <td>{{ $article->nom }}</td>
                        <td>{{ $article->reference }}</td>
                        <td>{{ $article->marche->nom ?? '-' }}</td>
                        <td>{{ $entree->quantite_reçue ?? '-' }}</td>
                        <td>{{ $entree->localisation->nom ?? '-' }}</td>
                        <td>-</td>
                        <td>Entrée</td>
                    </tr>
                @endforeach

                {{-- Sorties --}}
                @foreach ($article->sorties as $sortie)
                    <tr>
                        <td>{{ $article->nom }}</td>
                        <td>{{ $article->reference }}</td>
                        <td>{{ $article->marche->nom ?? '-' }}</td>
                        <td>{{ $sortie->quantite_envoyee ?? '-' }}</td>
                        <td>{{ $sortie->localisation->nom ?? '-' }}</td>
                        <td>{{ $sortie->employee->nom ?? '-' }}</td>
                        <td>Sortie</td>
                    </tr>
                @endforeach

                {{-- Aucun mouvement --}}
                @if (!$hasEntree && !$hasSortie)
                    <tr>
                        <td>{{ $article->nom }}</td>
                        <td>{{ $article->reference }}</td>
                        <td>{{ $article->marche->nom ?? '-' }}</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                        <td>Pas de mouvement</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</body>
</html>

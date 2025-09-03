@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card shadow">
        <div class="row g-0">
            <div class="col-md-3 d-flex align-items-center">
                @if ($article['image'])
                    <img src="{{ asset('storage/' . $article['image']) }}" class="img-fluid rounded-start p-3" alt="{{ $article['nom'] }}">
                @else
                    <img src="https://via.placeholder.com/300x300?text=No+Image" class="img-fluid rounded-start p-3" alt="No image">
                @endif
            </div>
            <div class="border-start col-md-5">
                <div class="card-body">
                    <h3 class="card-title mb-4">Article Details</h3>
                    <div class="mb-2"><strong>Nom:</strong> {{ $article['nom'] }}</div>
                    <div class="mb-2"><strong>Référence:</strong> {{ $article['reference'] }}</div>
                    <div class="mb-2"><strong>Numéro de série:</strong> {{ $article['nombre_de_serie'] }}</div>
                    <div class="mb-2"><strong>Date d'achat:</strong> {{ $article['date_d_achat'] }}</div>
                    <div class="mb-2"><strong>Marque:</strong> {{ $article['marque'] }}</div>
                    <div class="mb-2"><strong>Modèle:</strong> {{ $article['model'] }}</div>
                    <div class="mb-2"><strong>Prix d'achat:</strong> {{ $article['prix_d_achat'] }} DH</div>
                    <div class="mb-4">
                        <strong>Quantité disponible:</strong>
                        @if ($article['quantite_disponible'] > 0)
                            {{ $article['quantite_disponible'] }}
                        @else
                            <span class="text-danger fw-bold">Rupture de stock</span>
                        @endif
                    </div>
                    


                    <div class="d-flex gap-2">
                        <a href="{{ route('articles.edit', $article['id']) }}" class="btn btn-outline-primary">
                            <i class="bi bi-pencil-square"></i> Modifier
                        </a>
                        <form method="POST" action="{{ route('articles.destroy', $article['id']) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Confirmer la suppression de cet article ?')" class="btn btn-outline-danger">
                                <i class="bi bi-trash3"></i> Supprimer
                            </button>
                        </form>
                    </div>

                </div>
            </div>
            <div class="border-start col-md-4 p-2">
                <h3>Entrées :</h3>
                <ul>
                    @forelse ($article->entrees as $entree)
                        <li>
                            Localisation: {{ $entree->localisation->nom ?? 'Non localisé' }}<br>
                            Quantité reçue: {{ $entree->quantite_reçue }}<br>
                            Date: {{ $entree->date_de_reçue ?? '-' }}
                        </li>
                    @empty
                        <p class="text-muted">Aucun article trouvé récemment en stock.</p>
                    @endforelse
                </ul>

                <h3>Sorties :</h3>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Localisation</th>
                                <th>Quantité envoyée</th>
                                <th>Employé</th>
                                <th>Utilisateur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sorties as $sortie)
                                <tr>
                                    <td>{{ $sortie->localisation->nom ?? 'Non localisé' }}</td>
                                    <td>{{ $sortie->quantite_envoyee }}</td>
                                    <td>{{ $sortie->employee->nom ?? 'N/A' }}</td>
                                    <td>{{ $sortie->user->name ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <p class="text-muted">Aucun article sortie</p>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                

            </div>
        </div>
    </div>
</div>
@endsection

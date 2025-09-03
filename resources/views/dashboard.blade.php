@extends('layouts.app')

@section('content')
<div class="container py-3">
    <div class="mb-4">
        <div class="row">
            <div class="mb-2 col-md-4">
                <div class="shadow card bg-secondary bg-gradient text-light">
                    <div class="card-body">
                        <h4 class="card-title">Status</h4>
                        <h5 class="card-text">
                            @if (Auth::user()->isAdmin())
                                Admin
                            @else
                                User
                            @endif
                        </h5>
                    </div>
                </div>
            </div>
            
            <div class="mb-2 col-md-4">
                <div class="shadow card bg-success bg-gradient text-light">
                    <div class="card-body">
                        <h4 class="card-title">Total des Articles</h4>
                        <h5 class="card-text">{{$totalArticles}}</h5>
                    </div>
                </div>
            </div>
            
            <div class="mb-2 col-md-4">
                <div class="shadow card bg-primary bg-gradient text-light">
                    <div class="card-body">
                        <h4 class="card-title">Total des Employees</h4>
                        <h5 class="card-text">{{$totalEmployees}}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="border border-dark p-2 mt-2 row g-4">
            <h2 class="text-center">Derniers articles ajoutées</h2>
            @foreach ($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <div class="card card-hover h-100 border border-primary bg-white text-dark shadow-sm">
                        <a href="{{ route('articles.show', $article->id) }}" class="text-decoration-none text-center p-3">
                            @if ($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top w-50 mx-auto d-block" alt="Image of {{ $article->nom }}">
                            @else
                                <img src="https://via.placeholder.com/150" class="card-img-top w-50 mx-auto d-block" alt="No image">
                            @endif
                        </a>
                        <hr class="mx-3">
                        <div class="shadow card-body text-center">
                            <h5 class="card-title mb-3">
                                {{ $article->nom }} {{ $article->marque }} {{ $article->model }}
                            </h5>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-4 mx-auto mt-4">
            {{-- Derniers Articles Entrés --}}
            <div class="col-md-6">
                <div class="card border border-dark shadow-sm h-100">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">🟢 Derniers Articles Entrés</h5>
                    </div>
                    <div class="card-body">
                        @forelse ($lastArticles as $article)
                            <div class="d-flex mb-3 border-bottom pb-2">
                                <div class="me-3">
                                    <img src="{{ asset('storage/' . $article->image) }}"
                                        alt="Image de {{ $article->nom }}"
                                        width="80" height="80"
                                        class="rounded shadow-sm border">
                                </div>
                                <div>
                                    <h6 class="mb-1"><strong>{{ $article->nom }}</strong></h6>
                                    <p class="mb-1 text-muted">
                                        Ref: {{ $article->reference }}<br>
                                        Dernière entrée:
                                        {{ $article->entrees->first()->created_at->format('d/m/Y H:i') ?? 'Non spécifiée' }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center">Aucun article trouvé récemment en stock.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        
            {{-- Derniers Articles Sortis --}}
            <div class="col-md-6">
                <div class="card border border-dark shadow-sm h-100">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">🔴 Derniers Articles Sortis</h5>
                    </div>
                    <div class="card-body">
                        @forelse ($lastSortieArticles as $article)
                            <div class="d-flex mb-3 border-bottom pb-2">
                                <div class="me-3">
                                    <img src="{{ asset('storage/' . $article->image) }}"
                                        alt="Image de {{ $article->nom }}"
                                        width="80" height="80"
                                        class="rounded shadow-sm border">
                                </div>
                                <div>
                                    <h6 class="mb-1"><strong>{{ $article->nom }}</strong></h6>
                                    <p class="mb-1 text-muted">
                                        Ref: {{ $article->reference }}<br>
                                        Dernière sortie:
                                        {{ $article->sorties->first()->created_at->format('d/m/Y H:i') ?? 'Non spécifiée' }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center">Aucune sortie récente d'article.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        
        
        
    </div>
    
</div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="container my-4">

        <div class="row">
            <div class="col-md-4 mb-3">
                <form method="get" action="{{ route('articles.index') }}" class="input-group">
                    <input type="search" name="search" class="form-control" placeholder="Type to search..." value="{{ request('search') }}">
                    <select name="categorie" class="form-select">
                        <option value="">All Categories</option>
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ request('categorie') == $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->nom }}
                            </option>
                        @endforeach
                    </select>
                    @if(request('search')!="" || request('categorie')!="")
                        <div class="">
                            <a href="{{ route('articles.index') }}" class="btn border border-secondary btn-outline-secondary mx-1">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                            </a>
                        </div>
                    @endif
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>

            @if (Auth::user()->isAdmin())
                <div class="col-md-4 mb-3">
                    <a class="btn btn-outline-primary w-100" href="{{ route('articles.exportExcel') }}">
                        Rapport (Excel)
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a class="btn btn-outline-primary w-100" href="{{ route('articles.exportPdf') }}">
                        Rapport (Pdf)
                    </a>
                </div>
            @endif

            <div class="col-md-12 mb-3">
                <a class="btn btn-success w-100" href="{{ route('articles.create') }}">
                    <i class="bi bi-plus-circle"></i> Add article
                </a>
            </div>
        </div>
        
        
        

        <div class="row g-4">
            @forelse ($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <div class="card card-hover h-100 border border-primary bg-white text-dark shadow-sm">
                        <a href="{{ route('articles.show', $article->id) }}" class="text-decoration-none text-center p-3">
                            @if ($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top w-50 mx-auto d-block zoom-img" alt="Image of {{ $article->nom }}">
                            @else
                                <img src="https://via.placeholder.com/150" class="card-img-top w-50 mx-auto d-block zoom-img" alt="No image">
                            @endif
                        </a>
                        <hr class="mx-3">
                        <div class="card-body text-center">
                            <h5 class="card-title mb-3">
                                {{ $article->nom }} {{ $article->marque }} {{ $article->model }}
                            </h5>
                            <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-outline-primary me-2">
                                Modify
                            </a>
                            <form method="POST" action="{{ route('articles.destroy', $article->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this article?')" class="btn btn-outline-danger">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <h1 class="mt-5 text-secondary text-center">Aucun article trouvé</h1>
                <div class="text-center">
                    <a class="btn btn-outline-primary w-25" href="{{route("articles.index")}}">Return</a>
                </div>
            @endforelse
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $articles->links() }}
        </div>
        

    </div>
@endsection

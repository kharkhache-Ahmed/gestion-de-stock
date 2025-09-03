@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h1 class="text-center mb-4">Add Article</h1>

    <form enctype="multipart/form-data" method="POST" action="{{ route('articles.store') }}"
        class="card p-4 shadow border-primary">
        @csrf
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Nom:</label>
                <input value="{{ old('nom') }}" name="nom" class="form-control" type="text" placeholder="Nom de l'article">
                @error('nom')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Reference:</label>
                <input value="{{ old('reference') }}" name="reference" class="form-control" type="text" placeholder="Référence">
                @error('reference')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Nombre de série:</label>
                <input value="{{ old('nombre_de_serie') }}" name="nombre_de_serie" class="form-control" type="text">
                @error('nombre_de_serie')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Date d'achat:</label>
                <input value="{{ old('date_d_achat') }}" name="date_d_achat" class="form-control" type="date">
                @error('date_d_achat')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Marque:</label>
                <input value="{{ old('marque') }}" name="marque" class="form-control" type="text">
                @error('marque')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Modèle:</label>
                <input value="{{ old('model') }}" name="model" class="form-control" type="text">
                @error('model')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Prix d'achat:</label>
                <input value="{{ old('prix_d_achat') }}" name="prix_d_achat" class="form-control" type="text">
                @error('prix_d_achat')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Marché :</label>
                <select name="marche_id" class="form-select">
                    <option value="{{ NULL }}" selected>Selectionner un marché</option>
                    @foreach($marches as $marche)
                        <option value="{{ $marche['id'] }}">{{ $marche['nom'] }}</option>
                    @endforeach
                </select>
                @error('marche_id')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Categorie :</label>
                <select name="categorie_id" class="form-select">
                    <option value="{{ NULL }}" selected>Selectionner un categorie</option>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie['id'] }}">{{ $categorie['nom'] }}</option>
                    @endforeach
                </select>
                @error('categorie_id')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Image:</label>
                <input type="file" class="form-control" name="image">
                @error('image')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary px-5">Add Article</button>
        </div>
    </form>
</div>
@endsection

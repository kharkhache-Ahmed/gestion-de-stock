@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h1 class="text-center mb-4">Edit Article</h1>
    <form enctype="multipart/form-data" method="POST" action="{{ route('articles.update', $article['id']) }}" class="bg-white border rounded shadow p-4 row mx-auto">
        @csrf
        @method("PUT")

        <div class="col-md-3 mb-3">
            <label class="form-label">Nom :</label>
            <input value="{{ $article['nom'] }}" name="nom" class="form-control" type="text" placeholder="Nom article">
            @error('nom')
                <div class="text-danger"><p>{{ $message }}</p></div>
            @enderror
        </div>

        <div class="col-md-3 mb-3">
            <label class="form-label">Reference :</label>
            <input value="{{ $article['reference'] }}" name="reference" class="form-control" type="text" placeholder="Reference article">
            @error('reference')
                <div class="text-danger"><p>{{ $message }}</p></div>
            @enderror
        </div>

        <div class="col-md-3 mb-3">
            <label class="form-label">Nombre de série :</label>
            <input value="{{ $article['nombre_de_serie'] }}" name="nombre_de_serie" class="form-control" type="text" placeholder="Nombre de série">
            @error('nombre_de_serie')
                <div class="text-danger"><p>{{ $message }}</p></div>
            @enderror
        </div>

        <div class="col-md-3 mb-3">
            <label class="form-label">Date d'achat :</label>
            <input value="{{ $article['date_d_achat'] }}" name="date_d_achat" class="form-control" type="date">
            @error('date_d_achat')
                <div class="text-danger"><p>{{ $message }}</p></div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Marque :</label>
            <input value="{{ $article['marque'] }}" name="marque" class="form-control" type="text" placeholder="Marque">
            @error('marque')
                <div class="text-danger"><p>{{ $message }}</p></div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Model :</label>
            <input value="{{ $article['model'] }}" name="model" class="form-control" type="text" placeholder="Model">
            @error('model')
                <div class="text-danger"><p>{{ $message }}</p></div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label">Prix d'achat :</label>
            <input value="{{ $article['prix_d_achat'] }}" name="prix_d_achat" class="form-control" type="text" placeholder="Prix d'achat">
            @error('prix_d_achat')
                <div class="text-danger"><p>{{ $message }}</p></div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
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

        <div class="col-md-6 mb-3">
            <label class="form-label">Image :</label>
            <input type="file" class="form-control" name="image">
            @error('image')
                <div class="text-danger"><p>{{ $message }}</p></div>
            @enderror
        </div>

        <div class="text-center mt-3">
            <button type="submit" class="btn btn-primary w-25">Update Article</button>
        </div>
    </form>
</div>
@endsection

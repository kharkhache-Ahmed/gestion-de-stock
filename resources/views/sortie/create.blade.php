@extends('layouts.app')

@section('content')
    <div class="container-fluid my-5 text-dark">
        <h1 class="text-center mb-4">Gestion des Sorties</h1>
        <form method="POST" action="{{ route('sortie.store') }}" class="p-4 border rounded shadow-sm border-primary bg-white mx-auto" style="max-width: 900px;">
            @csrf
            <div class="row g-3">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Article sortie :</label>
                    <select name="article_id" class="form-select">
                        <option value="{{ NULL }}" selected>Selectionner un article</option>
                        @foreach($articles as $article)
                            <option value="{{ $article['id'] }}">{{ $article['nom'] }} {{ $article['marque'] }} {{ $article['model'] }}</option>
                        @endforeach
                    </select>
                    @error('article_id')
                        <div class="text-danger">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Localisation :</label>
                    <select name="localisation_id" class="form-select">
                        <option value="{{ NULL }}" selected>Selectionner localisation</option>
                        @foreach($localisations as $localisation)
                            <option value="{{ $localisation['id'] }}">{{ $localisation['nom'] }}</option>
                        @endforeach
                    </select>
                    @error('localisation_id')
                        <div class="text-danger">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Date de Sortie :</label>
                    <input value="{{ old('date_de_sortie') }}" name="date_de_sortie" class="form-control" type="date">
                    @error('date_de_sortie')
                        <div class="text-danger">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Quantité envoyée :</label>
                    <input value="{{ old('quantite_envoyee') }}" name="quantite_envoyee" class="form-control" type="text" placeholder="Quantité envoyée">
                    @error('quantite_envoyee')
                        <div class="text-danger">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Employee :</label>
                    <select name="employee_id" class="form-select">
                        <option value="{{ NULL }}" selected>Selectionner employee</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee['id'] }}">{{ $employee['nom'] }}</option>
                        @endforeach
                    </select>
                    @error('employee_id')
                        <div class="text-danger">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>

                <!-- Centered submit button -->
                <div class="col-12 d-flex justify-content-center">
                    <button type="submit" class="mt-2 btn btn-primary w-100">Valider</button>
                </div>
            </div>
        </form>
    </div>
@endsection

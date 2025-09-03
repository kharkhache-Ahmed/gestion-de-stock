@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center text-dark">Modifier le Marché</h1>

    <form method="POST" action="{{ route('marches.update', $march['id']) }}" class="bg-white p-4 border border-primary rounded shadow mx-auto" style="max-width: 600px;">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom :</label>
            <input value="{{ $march['nom'] }}" name="nom" class="form-control" type="text" placeholder="Nom du marché">
            @error('nom')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Référence :</label>
            <input value="{{ $march['reference'] }}" name="reference" class="form-control" type="text" placeholder="Référence du marché">
            @error('reference')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Date de Signature :</label>
            <input value="{{ $march['date_signature'] }}" name="date_signature" class="form-control" type="date">
            @error('date_signature')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Date de Début :</label>
            <input value="{{ $march['date_debut'] }}" name="date_debut" class="form-control" type="date">
            @error('date_debut')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Date de Fin :</label>
            <input value="{{ $march['date_fin'] }}" name="date_fin" class="form-control" type="date">
            @error('date_fin')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection

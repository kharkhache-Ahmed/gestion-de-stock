@extends('layouts.app')

@section('content')
    <div class="m-auto text-dark container-fluid">
        <h1 class="text-center">Add Marche</h1>
        <form method="POST" action="{{ route('marches.store') }}" class="bg-light border-primary p-4 mx-auto w-50" style="border: 1px solid #ccc; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1)">
            @csrf
            <div class="mb-3">
                <label for="nom" class="form-label">Nom :</label>
                <input value="{{ old('nom') }}" name="nom" id="nom" class="form-control" type="text" placeholder="Nom Marche">
                @error('nom')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="reference" class="form-label">Reference :</label>
                <input value="{{ old('reference') }}" name="reference" id="reference" class="form-control" type="text" placeholder="Reference Marche">
                @error('reference')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="date_signature" class="form-label">Date de Signature :</label>
                <input value="{{ old('date_signature') }}" name="date_signature" id="date_signature" class="form-control" type="date">
                @error('date_signature')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="date_debut" class="form-label">Date de Debut :</label>
                <input value="{{ old('date_debut') }}" name="date_debut" id="date_debut" class="form-control" type="date">
                @error('date_debut')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="date_fin" class="form-label">Date de Fin :</label>
                <input value="{{ old('date_fin') }}" name="date_fin" id="date_fin" class="form-control" type="date">
                @error('date_fin')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
            <div class="mt-3 text-center w-100">
                <button type="submit" class="btn w-100 btn-primary">Valider</button>
            </div>
        </form>
    </div>
@endsection

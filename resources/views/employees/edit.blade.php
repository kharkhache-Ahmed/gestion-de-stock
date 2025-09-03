@extends('layouts.app')

@section('content')
    <div class= "mt-5 m-auto text-dark container-fluid">
        <h1 class="text-center mb-4">Edit Employee</h1>
        <form method="POST" action="{{ route('employees.update', $employee['id']) }}" class="p-4 border border-primary shadow-sm rounded bg-light mx-auto w-75">
            @csrf
            @method("PUT")
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label" for="nom">Nom :</label>
                <input value="{{ $employee['nom'] }}" name="nom" class="form-control" type="text" placeholder="Nom de l'employé" id="nom">
                @error('nom')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
            
            <div class="col-md-4 mb-3">
                <label class="form-label" for="email">Email :</label>
                <input value="{{ $employee['email'] }}" name="email" class="form-control" type="text" placeholder="email de l'employé" id="email">
                @error('email')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="telephone">Téléphone :</label>
                <input value="{{ $employee['telephone'] }}" name="telephone" class="form-control" type="text" placeholder="telephone de l'employé" id="telephone">
                @error('telephone')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="poste">Poste :</label>
                <input value="{{ $employee['poste'] }}"name="poste" class="form-control" type="text" placeholder="poste de l'employé" id="poste">
                @error('poste')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="date_embauche">Date d'embauche :</label>
                <input value="{{ $employee['date_embauche'] }}" name="date_embauche" class="form-control" type="date" placeholder="date_embauche de l'employé" id="date d'embauche">
                @error('date_embauche')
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
                        <option value="{{ $localisation['id'] }}"> {{$localisation["etage"]}} - {{ $localisation['nom'] }}</option>
                    @endforeach
                </select>
                @error('localisation_id')
                    <div class="text-danger">
                        <p>{{ $message }}</p>
                    </div>
                @enderror
            </div>
        </div>
            <div class="text-center">
                <button type="submit" class="w-100 mt-3 btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection

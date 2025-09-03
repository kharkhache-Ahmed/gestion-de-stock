@extends('layouts.app')

@section('content')
    <div class="m-auto text-dark container-fluid">
        <h1 class="text-center">Add Employee</h1>
        <form method="POST" action="{{ route('employees.store')}}" class="p-4 shadow-sm rounded border border-primary bg-light mx-auto w-75">
            @csrf
            <div class="row g-3">
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="nom">Nom :</label>
                    <input value="{{ old('nom') }}" name="nom" class="form-control" type="text" placeholder="Nom de l'employé" id="nom">
                    @error('nom')
                        <div class="text-danger">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="email">Email :</label>
                    <input value="{{ old('email') }}" name="email" class="form-control" type="text" placeholder="email de l'employé" id="email">
                    @error('email')
                        <div class="text-danger">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="telephone">Téléphone :</label>
                    <input value="{{ old('telephone') }}" name="telephone" class="form-control" type="text" placeholder="telephone de l'employé" id="telephone">
                    @error('telephone')
                        <div class="text-danger">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="poste">Poste :</label>
                    <input value="{{ old('poste') }}" name="poste" class="form-control" type="text" placeholder="poste de l'employé" id="poste">
                    @error('poste')
                        <div class="text-danger">
                            <p>{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="date_embauche">date d'embauche :</label>
                    <input value="{{ old('date_embauche') }}" name="date_embauche" class="form-control" type="date" placeholder="date_embauche de l'employé" id="date d'embauche">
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
            <div class="mt-3 text-center w-100">
                <button type="submit" class="w-100 btn btn-primary">Valider</button>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4 text-center text-primary">Détails du Marché</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Référence</th>
                        <th>Date de Signature</th>
                        <th>Date de Début</th>
                        <th>Date de Fin</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $march["nom"] }}</td>
                        <td>{{ $march["reference"] }}</td>
                        <td>{{ $march["date_signature"] }}</td>
                        <td>{{ $march["date_debut"] }}</td>
                        <td>{{ $march["date_fin"] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

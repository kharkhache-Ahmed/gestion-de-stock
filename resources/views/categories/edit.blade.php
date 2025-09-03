@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-sm border border-primary">
            <div class="card-header">
                <h4 class="mb-0">Edit Categorie</h4>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('categories.update', $category->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nom" class="form-label">Categorie Name :</label>
                        <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror"
                            value="{{ old('nom', $category->nom) }}" required>

                        @error('nom')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success">Update Categorie</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

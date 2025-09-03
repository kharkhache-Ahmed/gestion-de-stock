@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <div class="card shadow-sm border border-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Category Details</h4>
                <a href="{{ route('categories.index') }}" class="btn btn-light btn-sm">← Back to list</a>
            </div>

            <div class="card-body">
                <h5 class="mb-3"><strong>Name:</strong> {{ $category->nom }}</h5>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary me-2">Edit</a>

                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete this category?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection

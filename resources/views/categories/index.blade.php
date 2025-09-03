@extends('layouts.app')

@section('content')
    <div class="mx-auto container-fluid mt-2">

        <a href="{{ route('categories.create') }}" class="my-2 btn btn-success w-100">
            <i class="bi bi-plus-circle"></i> Add Categorie
        </a>

        @foreach ($categories as $category)
            <div class="mb-3 border border-primary card shadow-sm bg-light">
                <div class="row g-3 card-body">
                    <h4 class="col-lg-9 card-title">{{ $category->nom }}</h4>
                    <div class="col-lg-3 d-flex justify-content-end">
                        {{-- <a href="{{ route('categories.show', $category->id) }}" class="m-1 btn btn-success">Show</a> --}}
                        <a href="{{ route('categories.edit', $category->id) }}" class="m-1 btn btn-primary">Edit</a>
                        <form method="POST" action="{{ route('categories.destroy', $category->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="m-1 btn btn-danger" onclick="return confirm('Delete this category?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="mx-auto container-fluid mt-2">
        <a href="{{ route('marches.create') }}" class="my-2 btn btn-success w-100">
            <i class="bi bi-plus-circle"></i> Add Marche</a>
        @foreach ($marches as $marche)
            <div class="mb-3 border border-primary  card shadow-sm bg-light">
                <div class="row g-3 card-body">
                    <h4 class="col-lg-9 card-title">{{ $marche['nom'] }}</h4>
                    <div class="col-lg-3 d-flex justify-content-end">
                        <a href="{{ route('marches.show', $marche['id']) }}" class="m-1 btn btn-success">Show</a>
                        <a href="{{ route('marches.edit', $marche['id']) }}" class="m-1 btn btn-primary">Edit</a>
                        <form method="POST" action="{{ route('marches.destroy', $marche['id']) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="m-1 btn btn-danger" onclick="return confirm('Delete this Marche?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 mb-3">
                <form method="get" action="{{route("employees.index")}}" class="input-group">
                    @csrf
                        <button class="input-group-text">
                            <i class="bi bi-search"></i>
                        </button>
                        <input type="search" name="search" class="form-control" placeholder="Type to search...">
                </form>
            </div>
            <div class="col-md-6">
                <a class="w-100 btn btn-success mb-4" href="{{ route('employees.create') }}">
                    <i class="bi bi-plus-circle"></i> Add employee
                </a>
            </div>
        </div>
        @forelse ($employees as $employee)
            <div class="border border-primary card mb-4 shadow-lg" style="background-color: #f8f9fa; border-radius: 12px; overflow: hidden;">
                <div class="row g-0">
                    <div class="col-md-8">
                        <div class="card-body">
                            <h4 class="card-title text-dark">{{ $employee["nom"] }} </h4>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-center justify-content-end">
                        <div class="btn-group m-2" role="group" aria-label="Employee Actions">
                            <a href="{{ route('employees.show', $employee['id']) }}" class="btn btn-success me-2">Show</a>
                            <a href="{{ route('employees.edit', $employee['id']) }}" class="btn btn-primary me-2">Edit</a>
                            <form method="POST" action="{{ route('employees.destroy', $employee['id']) }}" onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
                <h1 class="mt-5 text-secondary text-center">Aucun employee trouvé</h1>
                <div class="text-center">
                    <a class="btn btn-outline-primary w-25" href="{{route("employees.index")}}">Return</a>
                </div>
        @endforelse
    </div>
@endsection

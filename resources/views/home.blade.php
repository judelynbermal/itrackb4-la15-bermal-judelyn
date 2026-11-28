@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="container py-4">

    <div class="text-center mb-4">
        <h2 class="fw-bold">Explore Food Collections</h2>
        <p class="text-muted">
            Discover and manage different food items from various restaurants and categories.
        </p>
    </div>

    <div class="row justify-content-center g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-3">
                <h6 class="text-muted">Total Food Items</h6>
                <h2 class="fw-bold text-primary">{{ $foodCount }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-3">
                <h6 class="text-muted">Total Categories</h6>
                <h2 class="fw-bold text-success">{{ $categoryCount }}</h2>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mx-auto" style="max-width: 750px; border-radius: 16px; overflow: hidden;">

        <div class="card-body p-4 p-md-5">

            <div class="row align-items-center g-4">

                <div class="col-md-5 text-center">
                    <img
                        src="{{ asset('images/judelyn.png') }}"
                        alt="Judelyn Bermal"
                        class="img-fluid rounded-circle shadow-sm"
                        style="width: 210px; height: 210px; object-fit: cover;"
                    >
                </div>

                <div class="col-md-7 text-center text-md-start">

                    <span class="badge bg-primary mb-2">Student Profile</span>

                    <h3 class="fw-bold mb-1">Judelyn Z. Bermal</h3>

                    <p class="text-muted mb-3">Student Developer</p>

                    <hr>

                    <div class="mb-2">
                        <span class="text-muted">Course</span>
                        <p class="fw-semibold mb-0">ITRACKB4</p>
                    </div>

                    <div class="mb-2">
                        <span class="text-muted">Year Level</span>
                        <p class="fw-semibold mb-0">4th Year</p>
                    </div>

                    <div>
                        <span class="text-muted">Block</span>
                        <p class="fw-semibold mb-0">C</p>
                    </div>

                </div>

            </div>

            <hr class="my-4">

            <div class="text-center">
                <h5 class="fw-bold">My Food Collection</h5>
                <p class="text-muted">
                    Browse the collection and explore food items from different restaurants.
                </p>

                <a href="{{ route('foods.index') }}" class="btn btn-primary px-4 py-2">
                    View Food Collection
                </a>
            </div>

        </div>
    </div>

</div>

@endsection

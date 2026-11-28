@extends('layouts.app')
 
@section('title', 'Food Products')
 
@section('content')
 
<h2>My Food Products</h2>
 
<p>
    Category ID: {{ $categoryId ?: 'all' }} |
    Restaurant: {{ $restaurant ?: 'all' }}
</p>
 
@can('create', App\Models\Food::class)
    <a href="{{ route('foods.create') }}" class="btn btn-success mb-3">
        + Add Food
    </a>
@endcan
 
@cannot('create', App\Models\Food::class)
    <p class="text-muted small">You are viewing this list in read-only mode.</p>
@endcannot
 
<form action="{{ route('foods.index') }}" method="GET" class="card card-body mb-3">
 
    <div class="row g-3">
 
        <div class="col-md-4">
            <label for="search" class="form-label">Search Food</label>
            <input
                type="text"
                name="search"
                id="search"
                class="form-control"
                placeholder="Enter food name"
                value="{{ $search }}"
            >
        </div>
 
        <div class="col-md-4">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" id="category_id" class="form-select">
                <option value="">All Categories</option>
 
                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
 
        <div class="col-md-4">
            <label for="availability" class="form-label">Availability</label>
            <select name="availability" id="availability" class="form-select">
                <option value="">All Foods</option>
                <option value="1" {{ $availability === '1' ? 'selected' : '' }}>
                    Available
                </option>
                <option value="0" {{ $availability === '0' ? 'selected' : '' }}>
                    Unavailable
                </option>
            </select>
        </div>
 
        <div class="col-md-4">
            <label for="sort" class="form-label">Sort By</label>
            <select name="sort" id="sort" class="form-select">
                <option value="name" {{ $sort === 'name' ? 'selected' : '' }}>
                    Food Name
                </option>
                <option value="price" {{ $sort === 'price' ? 'selected' : '' }}>
                    Price
                </option>
            </select>
        </div>
 
    </div>
 
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">
            Search and Filter
        </button>
 
        <a href="{{ route('foods.index') }}" class="btn btn-secondary">
            Clear Filters
        </a>
    </div>
 
</form>
 
<div class="mb-3">
    <strong>Category:</strong>
    <a href="{{ route('foods.index', ['category_id'=>1]) }}">Burger</a>
    <a href="{{ route('foods.index', ['category_id'=>2]) }}">Breakfast</a>
    <a href="{{ route('foods.index', ['category_id'=>3]) }}">Pasta</a>
    <a href="{{ route('foods.index', ['category_id'=>4]) }}">Seafood</a>
    <a href="{{ route('foods.index', ['category_id'=>5]) }}">Noodles</a>
 
    <br>
 
    <strong>Restaurant:</strong>
    <a href="{{ route('foods.index', ['restaurant'=>'Jollibee']) }}">Jollibee</a>
    <a href="{{ route('foods.index', ['restaurant'=>'Tapsi ni Vivian']) }}">Tapsi ni Vivian</a>
    <a href="{{ route('foods.index', ['restaurant'=>"McDonald's"]) }}">McDonald's</a>
    <a href="{{ route('foods.index', ['restaurant'=>'Lucky Me']) }}">Lucky Me</a>
</div>
 
<div class="table-responsive">
 
    <table class="table table-bordered table-striped">
 
        <thead>
            <tr>
                <th>#</th>
                <th>ID</th>
                <th>Food</th>
                <th>Restaurant</th>
                <th>Category</th>
                <th>Price</th>
                <th>Availability</th>
 
                @can('create', App\Models\Food::class)
                    <th>Action</th>
                @endcan
            </tr>
        </thead>
 
        <tbody>
 
            @forelse ($foods as $item)
 
                <tr>
                    <td>{{ $foods->firstItem() + $loop->index }}</td>
 
                    <td>{{ $item->id }}</td>
 
                    <td>
                        <a href="{{ route('foods.show', $item->id) }}">
                            {{ $item->name }}
                        </a>
                    </td>
 
                    <td>{{ $item->restaurant }}</td>
 
                    <td>{{ $item->category->name }}</td>
 
                    <td>
                        ₱{{ $item->price }}
 
                        @if ($item->price >= 150)
                            <span class="badge bg-warning text-dark">
                                Premium
                            </span>
                        @else
                            <span class="badge bg-success">
                                Affordable
                            </span>
                        @endif
                    </td>
 
                    <td>
                        @if ($item->is_available)
                            <span class="badge bg-success">Available</span>
                        @else
                            <span class="badge bg-danger">Unavailable</span>
                        @endif
                    </td>
 
                    @can('create', App\Models\Food::class)
                        <td>
                            @can('update', $item)
                                <a href="{{ route('foods.edit', $item) }}" class="btn btn-primary btn-sm">
                                    Edit
                                </a>
                            @endcan
 
                            @can('delete', $item)
                                <form
                                    action="{{ route('foods.destroy', $item) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Delete this record?')"
                                >
                                    @csrf
                                    @method('DELETE')
 
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </td>
                    @endcan
                </tr>
 
            @empty
 
                <tr>
                    <td colspan="{{ Gate::allows('create', App\Models\Food::class) ? 8 : 7 }}" class="text-center">
                        No food products are available right now.
                    </td>
                </tr>
 
            @endforelse
 
        </tbody>
 
    </table>
 
    {{ $foods->links() }}
 
</div>
 
@endsection
 
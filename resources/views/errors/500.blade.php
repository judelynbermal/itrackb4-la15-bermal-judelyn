@extends('layouts.app')

@section('content')
    <h1>Something went wrong</h1>
    <p>This is our fault, not yours. We are looking into it. Please try again in a few minutes.</p>
    <a href="{{ route('foods.index') }}">Back to the list</a>
@endsection
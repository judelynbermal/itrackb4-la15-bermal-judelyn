@extends('layouts.app')

@section('content')
    <h1>Page not found</h1>
    <p>Sorry, the page you are looking for does not exist.</p>
    <a href="{{ route('foods.index') }}">Back to the list</a>
@endsection
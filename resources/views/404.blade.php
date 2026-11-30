@extends('layouts.app')

@section('title', '404')

@section('content')
<main class="container py-5 text-center">
    <h1 class="display-5 fw-bold">404</h1>
    <p class="text-muted">The page you are looking for was not found.</p>
    <a href="{{ url('/') }}" class="btn btn-primary"><i class="bi bi-house"></i> Back to home</a>
</main>
@endsection

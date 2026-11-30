@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<main class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 mb-1"><i class="bi bi-speedometer2"></i> Admin Dashboard</h1>
            <p class="text-muted mb-0">Overview of the site.</p>
        </div>
        <a href="{{ url('/admin/users') }}" class="btn btn-primary">
            <i class="bi bi-people"></i> Manage Users
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Total Posts</div>
                    <div class="display-6">{{ $totalPosts ?? '' }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Registered Users</div>
                    <div class="display-6">{{ $totalUsers ?? '' }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Admins</div>
                    <div class="display-6">{{ $totalAdmins ?? '' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ url('/admin/users') }}" class="btn btn-outline-primary">
            <i class="bi bi-people"></i> Users &amp; Roles
        </a>
        <a href="{{ url('/posts') }}" class="btn btn-outline-secondary">
            <i class="bi bi-journal-text"></i> View All Posts
        </a>
        <a href="{{ url('/posts/create') }}" class="btn btn-outline-success">
            <i class="bi bi-plus-circle"></i> New Post
        </a>
    </div>

</main>
@endsection

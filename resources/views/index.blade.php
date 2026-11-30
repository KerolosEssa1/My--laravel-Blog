
@extends('layouts.app')

@section('title', 'Latest Posts')

@section('content')
<main class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <form action="{{ route('posts.index') }}" method="GET">
    <input
        type="text"
        name="search"
        placeholder="Search posts..."
        value="{{ request('search') }}"
    >

    <button type="submit">Search</button>
</form>    
    
    <div>
            <h1 class="h3 mb-1">Latest Posts</h1>
            <p class="text-muted mb-0">
                {{ $posts->total() }} posts published
            </p>
        </div>

        <a href="{{ route('posts.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Post
        </a>
    </div>

    {{-- Search --}}
    <form action="{{ route('posts.index') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search posts..."
                value="{{ request('search') }}">

            <button class="btn btn-outline-primary" type="submit">
                Search
            </button>
        </div>
    </form>

    <div class="row g-4">

        @forelse($posts as $post)

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm post-card">

                    @if($post->image)
                        <img
                            src="{{ $post->image }}"
                            class="card-img-top"
                            alt="{{ $post->title }}"
                            style="height: 200px; object-fit: cover;">
                    @endif

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title">
                            <a
                                href="{{ route('posts.show', $post) }}"
                                class="text-decoration-none text-dark">
                                {{ $post->title }}
                            </a>
                        </h5>

                        <p class="card-text text-muted flex-grow-1">
                            {{ \Illuminate\Support\Str::limit($post->content, 150) }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted">
                                <i class="bi bi-person"></i>
                                {{ $post->user->name ?? 'Unknown' }}

                                &middot;

                                <i class="bi bi-tags"></i>
                                {{ $post->category->name ?? 'Uncategorized' }}

                                &middot;

                                <i class="bi bi-calendar"></i>
                                {{ $post->created_at->format('M d, Y') }}
                            </small>
                        </div>

                    </div>

                    <div class="card-footer bg-white d-flex gap-2">

                        <a
                            href="{{ route('posts.edit', $post) }}"
                            class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>

                        <form
                            action="{{ route('posts.destroy', $post) }}"
                            method="POST"
                            class="ms-auto"
                            onsubmit="return confirm('Delete this post?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i> Delete
                            </button>

                        </form>

                    </div>

                </div>
            </div>

        @empty

            <div class="col-12">
                <p class="text-muted">
                    No posts yet. Be the first to write one!
                </p>
            </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $posts->links('pagination::bootstrap-5') }}
    </div>

</main>
@endsection

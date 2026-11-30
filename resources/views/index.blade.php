@extends('layouts.app')

@section('title', 'Latest Posts')

@section('content')
<main class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h3 mb-1">Latest Posts</h1>
            <p class="text-muted mb-0">{{ count($posts ?? []) }} posts published</p>
        </div>
        <a href="{{ url('/posts/create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Post
        </a>
    </div>

    <div class="row g-4">

        @if(empty($posts))
            <div class="col-12">
                <p class="text-muted">No posts yet. Be the first to write one!</p>
            </div>
        @endif

        @foreach($posts ?? [] as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm post-card">

                    @if(!empty($post['image']))
                        <img
                            src="{{ $post['image'] }}"
                            class="card-img-top"
                            alt="{{ $post['title'] }}"
                            style="height: 200px; object-fit: cover;">
                    @endif

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title">
                            <a
                                href="{{ url('/posts/' . $post['id']) }}"
                                class="text-decoration-none text-dark">
                                {{ $post['title'] }}
                            </a>
                        </h5>

                        <p class="card-text text-muted flex-grow-1">
                            {{ $post['content'] }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted">
                                <i class="bi bi-person"></i>
                                {{ $post['name'] }}

                                &middot;

                                <i class="bi bi-calendar"></i>
                                {{ $post['created_at'] }}
                            </small>
                        </div>

                    </div>

                    <div class="card-footer bg-white d-flex gap-2">
                        <a
                            href="{{ url('/posts/' . $post['id'] . '/edit') }}"
                            class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>

                        <form
                            action="#"
                            method="post"
                            class="ms-auto"
                            onsubmit="return confirm('Delete this post?') && false;">

                            <input
                                type="hidden"
                                name="id"
                                value="{{ $post['id'] }}">

                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach

    </div>

</main>
@endsection

@extends('layouts.app')

@section('title', 'Post')

@section('content')
<main class="container py-4">

    @if(empty($post))
        <div class="alert alert-warning">Post not found.</div>

        <a href="{{ url('/posts') }}" class="btn btn-link px-0">
            <i class="bi bi-arrow-left"></i>
            Back to all posts
        </a>
    @else
        <article class="mx-auto" style="max-width: 800px;">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/posts') }}">Home</a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $post['title'] }}
                    </li>
                </ol>
            </nav>

            <header class="mb-4">
                <h1 class="h2 mb-2">
                    {{ $post['title'] }}
                </h1>

                <p class="text-muted mb-0">
                    <i class="bi bi-person"></i>
                    {{ $post['name'] }}

                    &middot;

                    <i class="bi bi-calendar"></i>
                    {{ $post['created_at'] }}
                </p>
            </header>

            @if(!empty($post['image']))
                <img
                    src="{{ $post['image'] }}"
                    alt="{{ $post['title'] }}"
                    class="i-fluid rounded mb-4 w-100">
            @endif

            <div class="post-content fs-5">
                {!! nl2br(e($post['content'])) !!}
            </div>

            <div class="d-flex gap-2 mt-4 pt-3 border-top">
                <a
                    href="{{ url('/posts/' . $post['id'] . '/edit') }}"
                    class="btn btn-primary">
                    <i class="bi bi-pencil"></i>
                    Edit Post
                </a>

                <form
                    action="#"
                    method="post"
                    onsubmit="return confirm('Delete this post?') && false;">

                    <input
                        type="hidden"
                        name="id"
                        value="{{ $post['id'] }}">

                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i>
                        Delete Post
                    </button>
                </form>
            </div>

            <a href="{{ url('/posts') }}" class="btn btn-link px-0 mt-4">
                <i class="bi bi-arrow-left"></i>
                Back to all posts
            </a>

        </article>
    @endif

</main>
@endsection

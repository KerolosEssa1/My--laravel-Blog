@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="h3 mb-4"><i class="bi bi-pencil-square"></i> Edit Post</h1>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form action="#" method="post" enctype="multipart/form-data" onsubmit="return false;">

                        <input type="hidden" name="id" value="{{ $post['id'] ?? '' }}">

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" name="title" id="title" class="form-control"
                                   value="{{ $post['title'] ?? '' }}" maxlength="200" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea name="content" id="content" class="form-control" rows="10" required>{{ $post['content'] ?? '' }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ !empty($post['image']) ? 'Current Image' : 'Default Image' }}</label>
                            <div>
                                <img src="{{ $post['image'] ?? '' }}"
                                     alt="{{ !empty($post['image']) ? 'Current post image' : 'Default post image' }}"
                                     class="img-fluid rounded border"
                                     style="max-height: 220px;">
                            </div>
                            @if(!empty($post['image']))
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1">
                                    <label class="form-check-label text-danger" for="remove_image">
                                        Remove current image
                                    </label>
                                </div>
                            @else
                                <div class="form-text">No custom image set &mdash; the default image is shown until you upload one.</div>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">
                                {{ !empty($post['image']) ? 'Replace Image' : 'Upload Image' }} <span class="text-muted">(optional)</span>
                            </label>
                            <input type="file" name="image" id="image" class="form-control"
                                   accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">
                                @if(!empty($post['image']))
                                    Leave empty to keep the current image. A new upload takes priority over the remove option.
                                @else
                                    JPEG, PNG or WebP, up to 5 MB.
                                @endif
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Changes</button>
                            <a href="{{ url('/posts/' . ($post['id'] ?? '')) }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

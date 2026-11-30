<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $posts = Post::with(['user', 'category'])
        ->when($request->search, function ($query, $search) {
            $query->where('title', 'LIKE', "%{$search}%");
        })
        ->paginate(10)
        ->withQueryString();

    return view('index', compact('posts'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $temporaryUserId = User::query()->orderBy('id')->value('id');

        return view('add_post', compact('categories', 'temporaryUserId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) $request->input('title')),
        ]);

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $validatedData['image'] = $this->storePostImage($request);
        }

        Post::query()->create($validatedData);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): View
    {
        $post->load(['user', 'category']);

        return view('post', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $temporaryUserId = $post->user_id ?: User::query()->orderBy('id')->value('id');

        return view('edit_post', compact('post', 'categories', 'temporaryUserId'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) $request->input('title')),
        ]);

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,'.$post->id,
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_image' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validatedData['image'] = $this->storePostImage($request);
        } elseif ($request->boolean('remove_image')) {
            $validatedData['image'] = null;
        }

        $post->update($validatedData);

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }

    private function storePostImage(Request $request): string
    {
        $path = Storage::disk('public')->putFile('posts', $request->file('image'));

        if (! is_string($path)) {
            throw new RuntimeException('Failed to store the post image.');
        }

        return '/storage/'.$path;
    }
}

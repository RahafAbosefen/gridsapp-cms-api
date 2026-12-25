<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with(['user:id,name', 'category:id,name_en,name_ar,slug'])->latest();

        // Filter by status if provided (e.g., ?status=published)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category_id if provided
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        return response()->json($query->paginate(10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug',
            'excerpt_en' => 'nullable|string',
            'excerpt_ar' => 'nullable|string',
            'content_en' => 'required|string',
            'content_ar' => 'required|string',
            'featured_image' => 'nullable|string|max:255',
            'status' => 'in:draft,published',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title_en']);
        $validated['published_at'] = ($validated['status'] ?? 'draft') === 'published' ? now() : null;

        $post = Post::create($validated);

        return response()->json($post->load(['user:id,name', 'category:id,name_en,name_ar,slug']), 201);
    }

    public function show(Post $post)
    {
        return response()->json($post->load(['user:id,name', 'category:id,name_en,name_ar,slug']));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'title_en' => 'sometimes|required|string|max:255',
            'title_ar' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:posts,slug,' . $post->id,
            'excerpt_en' => 'nullable|string',
            'excerpt_ar' => 'nullable|string',
            'content_en' => 'sometimes|required|string',
            'content_ar' => 'sometimes|required|string',
            'featured_image' => 'nullable|string|max:255',
            'status' => 'in:draft,published',
        ]);

        if (isset($validated['status']) && $validated['status'] === 'published' && !$post->published_at) {
            $validated['published_at'] = now();
        }

        $post->update($validated);

        return response()->json($post->load(['user:id,name', 'category:id,name_en,name_ar,slug']));
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json(['message' => 'Post deleted successfully']);
    }
}
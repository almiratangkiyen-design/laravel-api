<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Newest post first. "user" is null for guests (the React app shows "Guest User").
    public function index(): JsonResponse
    {
        $posts = Post::with('user:id,name')
            ->latest()
            ->latest('id')
            ->get();

        return response()->json($posts, 200);
    }

    // Anyone can post. If a session exists the post is attached to that user.
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:280'],
        ]);

        $user = $request->user('sanctum');

        $post = Post::create([
            'user_id' => $user ? $user->id : null,
            'message' => $validated['message'],
        ]);

        $post->load('user:id,name');

        return response()->json([
            'message' => 'Post created successfully!',
            'post' => $post,
        ], 201);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostApiController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = Post::latest()->get(['id', 'title', 'body', 'created_at']);

        return response()->json([
            'message' => '投稿データを取得しました。',
            'count' => $posts->count(),
            'data' => $posts,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $post = Post::create($validated);

        return response()->json([
            'message' => '投稿を作成しました。',
            'data' => $post,
        ], 201);
    }
}

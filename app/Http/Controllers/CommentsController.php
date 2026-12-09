<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentsController extends Controller
{
    public function indexByPost($id): JsonResponse
    {
        $post = $this->findPostOrFail($id);

        if ($post instanceof JsonResponse) {
            return $post;
        }

        $comments = Comment::with(['user' => function ($query) {
            $query->select('id', 'name');
        }])
            ->where('post_id', $id)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($comments, 200);
    }

    public function store(Request $request, $id): JsonResponse
    {
        $this->validate($request, [
            'body' => 'required|string',
        ]);

        $post = $this->findPostOrFail($id);

        if ($post instanceof JsonResponse) {
            return $post;
        }

        $userId = auth()->id()
            ?? optional($request->user())->id
            ?? $request->input('user_id');

        if (!$userId) {
            return response()->json(['message' => 'User tidak teridentifikasi'], 401);
        }

        $comment = Comment::create([
            'body'    => $request->input('body'),
            'user_id' => $userId,
            'post_id' => $id,
        ]);

        return response()->json($comment, 201);
    }

    private function findPostOrFail($id): Post|JsonResponse
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['message' => 'Post tidak ditemukan'], 404);
        }

        return $post;
    }
}
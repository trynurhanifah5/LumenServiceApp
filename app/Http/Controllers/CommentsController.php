<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentsController extends Controller
{
    // Publik: ambil semua komentar pada post tertentu beserta nama user
    public function indexByPost($postId)
    {
        $post = Post::find($postId);

        if (!$post) {
            return response()->json(['message' => 'Post tidak ditemukan'], 404);
        }

        $comments = Comment::with(['user' => function ($query) {
            $query->select('id', 'name');
        }])
            ->where('post_id', $postId)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($comments, 200);
    }

    // Terautentikasi (JWT): tambah komentar pada post tertentu
    public function store(Request $request, $postId)
    {
        $this->validate($request, [
            'body' => 'required|string',
        ]);

        $post = Post::find($postId);

        if (!$post) {
            return response()->json(['message' => 'Post tidak ditemukan'], 404);
        }

        $userId = auth()->id() ?? ($request->user()->id ?? $request->input('user_id'));

        if (!$userId) {
            return response()->json(['message' => 'User tidak teridentifikasi'], 401);
        }

        $comment = Comment::create([
            'body'    => $request->input('body'),
            'user_id' => $userId,
            'post_id' => $postId,
        ]);

        return response()->json($comment, 201);
    }
}
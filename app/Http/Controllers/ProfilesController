<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfilesController extends Controller
{
    public function show($id): JsonResponse
    {
        $user = User::with('profile')->find($id);

        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        if (!$user->profile) {
            return response()->json(['message' => 'Profil belum tersedia'], 404);
        }

        return response()->json($user->profile, 200);
    }

    public function upsert(Request $request): JsonResponse
    {
        $this->validate($request, [
            'bio'     => 'nullable|string',
            'address' => 'nullable|string|max:255',
        ]);

        $userId = auth()->id()
            ?? optional($request->user())->id
            ?? $request->input('user_id');

        if (!$userId) {
            return response()->json(['message' => 'User tidak teridentifikasi'], 401);
        }

        $profile = Profile::updateOrCreate(
            ['user_id' => $userId],
            [
                'bio'     => $request->input('bio'),
                'address' => $request->input('address'),
            ]
        );

        return response()->json($profile, 200);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(User::all(), 200);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $cleanUsername = trim($request->validated()['username']);

        $existingUser = User::whereRaw('LOWER(username) = ?', [mb_strtolower($cleanUsername)])->first();

        if ($existingUser) {
            return response()->json($existingUser, 200);
        }

        $user = User::create([
            'username' => $cleanUsername,
        ]);

        return response()->json($user, 201);
    }
}
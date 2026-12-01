<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        $users = User::select('id', 'name', 'email', 'created_at')
            ->latest()
            ->paginate(12);

        return response()->json($users, 200);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json(['data' => $user], 200);
    }
}

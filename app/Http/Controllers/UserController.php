<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function search (Request $request): JsonResponse
    {
        $searchTerm = $request->input('query');
        if ($searchTerm) {
            $user = User::where('name', 'like', '%' . $searchTerm . '%')
                ->orWhere('email', 'like', '%' . $searchTerm . '%')->limit(10)->get();
            return response()->json($user);
        }
        return response()->json([], 422);
    }
}

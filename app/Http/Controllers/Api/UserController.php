<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'doctor',
        ]);

        return response()->json([
            'message' => 'Doctor created successfully.',
            'user' => $user,
        ], 201);
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();

        $user->update([
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user' => $user,
        ]);
    }

    public function index(Request $request)
    {
        $query = User::query()
            ->where('role', 'doctor')
            ->withCount('bookings');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('treatment_id')) {
            $treatmentId = $request->treatment_id;

            $query->whereHas('treatments', function ($q) use ($treatmentId) {
                $q->where('treatments.id', $treatmentId);
            });
        }

        $allowedSorts = ['name', 'email'];
        $sortBy = in_array($request->get('sort_by'), $allowedSorts) ? $request->get('sort_by') : 'name';
        $sortDirection = $request->get('sort_direction') === 'desc' ? 'desc' : 'asc';

        $users = $query
            ->orderBy($sortBy, $sortDirection)
            ->paginate($request->get('per_page', 10));

        return response()->json($users);
    }
}
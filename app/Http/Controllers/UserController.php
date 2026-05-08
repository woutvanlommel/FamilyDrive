<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Household;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $households = $user->households()->pluck('households.id');
        $users = User::whereHas('households', function ($query) use ($households) {
            $query->whereIn('households.id', $households);
        })->with('households')->get();

        return view('users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load('households', 'bookings');
        return view('users.show', compact('user'));
    }

    public function addToHousehold(Request $request)
    {
        $validated = $request->validate([
            'household_id' => 'required|exists:households,id',
            'email' => 'required|email|exists:users',
            'role' => 'required|in:admin,member',
        ]);

        $household = Household::find($validated['household_id']);
        $user = User::where('email', $validated['email'])->first();

        /** @var User $currentUser */
        $currentUser = Auth::user();
        $isAdmin = $currentUser->households()
            ->where('household_id', $household->id)
            ->wherePivot('role', 'admin')
            ->exists();

        if (!$isAdmin) {
            return back()->with('error', 'Only admins can add users!');
        }

        $user->households()->attach($household->id, ['role' => $validated['role']]);

        return back()->with('success', 'User added to household!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingApproval;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingApprovalController extends Controller
{
    public function approve(Booking $booking)
    {
        /** @var User $user */
        $user = Auth::user();
        $isAdmin = $user->households()
            ->where('household_id', $booking->household_id)
            ->wherePivot('role', 'admin')
            ->exists();

        if (!$isAdmin) {
            return redirect()->back()->with('error', 'Only admins can approve bookings!');
        }

        // Create approval record
        BookingApproval::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'status' => 'approved',
        ]);

        // Update booking status
        $booking->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'Booking approved!');
    }

    public function reject(Booking $booking)
    {
        /** @var User $user */
        $user = Auth::user();
        $isAdmin = $user->households()
            ->where('household_id', $booking->household_id)
            ->wherePivot('role', 'admin')
            ->exists();

        if (!$isAdmin) {
            return redirect()->back()->with('error', 'Only admins can reject bookings!');
        }

        // Create rejection record
        BookingApproval::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'status' => 'rejected',
        ]);

        // Update booking status
        $booking->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Booking rejected!');
    }
}

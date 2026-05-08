<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\BookingApproval;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingApproval>
 */
class BookingApprovalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'user_id' => User::factory(),
            'status' => fake()->randomElement(['approved', 'rejected']),
        ];
    }
}

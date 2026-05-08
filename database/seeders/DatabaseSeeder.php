<?php

namespace Database\Seeders;

use App\Models\ApprovalRule;
use App\Models\Booking;
use App\Models\BookingApproval;
use App\Models\Car;
use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $testUser = User::factory()->create([
            'name' => 'Wout',
            'last_name' => 'Vanlommel',
            'email' => 'wout@vanlommel.com',
        ]);

        $users = User::factory(4)->create();
        $allUsers = collect([$testUser])->merge($users);

        $households = Household::factory(3)->create();

        foreach ($households as $household) {
            $householdUsers = $allUsers->random(fake()->numberBetween(2, 4));
            foreach ($householdUsers as $user) {
                $household->users()->attach($user->id, [
                    'role' => $user->id === $testUser->id ? 'admin' : fake()->randomElement(['admin', 'member']),
                ]);
            }

            Car::factory(2)->for($household)->create();

            Booking::factory(5)->create([
                'household_id' => $household->id,
                'user_id' => $householdUsers->random()->id,
                'car_id' => $household->cars()->inRandomOrder()->first()->id,
            ]);

            ApprovalRule::factory(2)->create([
                'household_id' => $household->id,
                'user_id' => $householdUsers->random()->id,
            ]);
        }

        $bookings = Booking::all();
        foreach ($bookings as $booking) {
            if (fake()->boolean(70)) {
                BookingApproval::factory()->create([
                    'booking_id' => $booking->id,
                    'user_id' => $booking->household->users()->wherePivot('role', 'admin')->inRandomOrder()->first()?->id ?? $booking->user_id,
                ]);
            }
        }
    }
}

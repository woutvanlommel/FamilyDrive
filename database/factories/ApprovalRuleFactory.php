<?php

namespace Database\Factories;

use App\Models\ApprovalRule;
use App\Models\Household;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ApprovalRule>
 */
class ApprovalRuleFactory extends Factory
{
    public function definition(): array
    {
        $ruleType = fake()->randomElement(['max_days_ahead', 'fixed_slots']);

        return [
            'household_id' => Household::factory(),
            'user_id' => User::factory(),
            'rule_type' => $ruleType,
            'value' => $ruleType === 'max_days_ahead'
                ? json_encode(['days' => fake()->numberBetween(1, 30)])
                : json_encode(['slots' => fake()->numberBetween(1, 10)]),
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         $statuses = ['pending', 'completed', 'canceled'];

        return [
            'user_id' => $this->faker->numberBetween(1, 24), 
            'status' => $this->faker->randomElement($statuses),
            'view'=> $this->faker->randomNumber(2),
            'created_at' => now(),
            'updated_at' => now(),
           
        ];
    }
}

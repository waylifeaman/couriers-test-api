<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Courier>
 */
class CourierFactory extends Factory
{
    protected $model = Courier::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->unique()->bothify('KUR-####')),
            'name' => $this->faker->name(),
            'phone' => $this->faker->numerify('08##########'),
            'email' => $this->faker->unique()->safeEmail(),
            'vehicle_type' => $this->faker->randomElement(['motorcycle', 'van', 'truck']),
            'license_plate' => strtoupper($this->faker->bothify('? #### ???')),
            'level' => $this->faker->numberBetween(1, 5),
            'is_active' => true,
            'registered_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }
}

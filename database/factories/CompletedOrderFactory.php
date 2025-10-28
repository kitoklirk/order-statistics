<?php

namespace Database\Factories;

use App\Models\CompletedOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompletedOrderFactory extends Factory
{
    protected $model = CompletedOrder::class;

    public function definition(): array
    {
        return [
            'provider_id' => $this->faker->numberBetween(1, 5),
            'service_id' => $this->faker->numberBetween(1, 5),
            'total_time' => $this->faker->randomFloat(2, 1, 8),
            'earnings' => $this->faker->randomFloat(2, 1000, 5000),
            'status' => $this->faker->randomElement([
                'created', 'payed', 'started', 'finished', 'confirmed', 'closed', 'canceled',
            ]),
            'created_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'updated_at' => function (array $attributes) {
                return $attributes['created_at'];
            },
        ];
    }

    public function confirmed(): self
    {
        return $this->state([
            'status' => 'confirmed',
        ]);
    }

    public function forUser(int $userId): self
    {
        return $this->state([
            'provider_id' => $userId,
        ]);
    }

    public function forDate($date): self
    {
        return $this->state([
            'created_at' => $date,
            'updated_at' => $date,
        ]);
    }

    public function recent(): self
    {
        return $this->state([
            'created_at' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ]);
    }
}

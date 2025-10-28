<?php

namespace Database\Seeders;

use App\Models\CompletedOrder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OrdersTableSeeder extends Seeder
{
    public function run(): void
    {
        $userId = auth()->check() ? auth()->id() : 1;
        CompletedOrder::truncate();

        $now = Carbon::now();

        for ($day = 0; $day < 7; $day++) {
            $date = $now->copy()->subDays($day);

            CompletedOrder::factory()
                ->count(rand(1, 5))
                ->confirmed()
                ->forUser($userId)
                ->forDate($date)
                ->create();
        }

        $otherStatuses = ['created', 'payed', 'started', 'finished'];
        for ($i = 0; $i < 10; $i++) {
            CompletedOrder::factory()
                ->state([
                    'status' => $otherStatuses[array_rand($otherStatuses)],
                ])
                ->forUser($userId)
                ->create([
                    'created_at' => $now->copy()->subDays(rand(7, 30)),
                    'updated_at' => $now->copy()->subDays(rand(7, 30)),
                ]);
        }

        CompletedOrder::factory()
            ->count(15)
            ->confirmed()
            ->state([
                'provider_id' => rand(2, 5),
            ])
            ->create([
                'created_at' => $now->copy()->subDays(rand(0, 6)),
                'updated_at' => $now->copy()->subDays(rand(0, 6)),
            ]);

        $this->command->info('Completed orders table seeded successfully!');
        $this->command->info('Total confirmed orders for user '.$userId.': '.
            CompletedOrder::where('provider_id', $userId)->where('status', 'confirmed')->count());
    }
}

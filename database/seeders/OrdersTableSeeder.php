<?php

namespace Database\Seeders;

use App\Models\CompletedOrders;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class OrdersTableSeeder extends Seeder
{
    public function run(): void
    {
        $userId = 1;
        CompletedOrders::truncate();

        for ($day = 0; $day < 7; $day++) {
            $date = Carbon::now()->subDays($day);

            $ordersCount = rand(1, 5);

            for ($i = 0; $i < $ordersCount; $i++) {
                CompletedOrders::create([
                    'provider_id' => $userId,
                    'service_id' => rand(1, 5),
                    'total_time' => (string) rand(1, 8) . '.' . rand(0, 99),
                    'earnings' => (string) rand(1000, 5000) . '.' . rand(0, 99),
                    'status' => 'confirmed',
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
            }
        }

        $otherStatuses = ['created', 'payed', 'started', 'finished'];
        for ($i = 0; $i < 10; $i++) {
            CompletedOrders::create([
                'provider_id' => $userId,
                'service_id' => rand(1, 5),
                'total_time' => (string) rand(1, 8) . '.' . rand(0, 99),
                'earnings' => (string) rand(1000, 5000) . '.' . rand(0, 99),
                'status' => $otherStatuses[array_rand($otherStatuses)],
                'created_at' => Carbon::now()->subDays(rand(7, 30)),
                'updated_at' => Carbon::now()->subDays(rand(7, 30)),
            ]);
        }

        for ($i = 0; $i < 15; $i++) {
            CompletedOrders::create([
                'provider_id' => rand(2, 5),
                'service_id' => rand(1, 5),
                'total_time' => (string) rand(1, 8) . '.' . rand(0, 99),
                'earnings' => (string) rand(1000, 5000) . '.' . rand(0, 99),
                'status' => 'confirmed',
                'created_at' => Carbon::now()->subDays(rand(0, 6)),
                'updated_at' => Carbon::now()->subDays(rand(0, 6)),
            ]);
        }

        $this->command->info('Completed orders table seeded successfully!');
        $this->command->info('Total confirmed orders for user 1: ' .
            CompletedOrders::where('provider_id', 1)->where('status', 'confirmed')->count());
    }
}

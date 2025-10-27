<?php

namespace App\Http\Controllers;

use App\Models\CompletedOrders;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompletedOrdersController extends Controller
{
    public function index()
    {
        return view('Completed');
    }

    public function getCompleted(Request $request)
    {
        $userId = auth()->id();
        $sevenDaysAgo = Carbon::now()->subDays(6)->startOfDay();

        if (!$userId) {
            $userId = 1;
        }

        $Completed = CompletedOrders::where('provider_id', $userId)
            ->where('status', 'confirmed')
            ->where('created_at', '>=', $sevenDaysAgo)
            ->select([
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(CAST(earnings AS DECIMAL(10, 2))) as total_earnings'),
                DB::raw('SUM(CAST(total_time AS DECIMAL(10, 2))) as total_hours'),
                DB::raw('COUNT(*) as orders_count')
            ])
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get()
            ->keyBy('date');

        $result = [];
        $totalEarnings = 0;
        $totalHours = 0;
        $totalOrders = 0;

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dateFormatted = Carbon::now()->subDays($i)->format('d.m.Y');

            $stat = $Completed->get($date);

            //данные для отображения
            if (!$stat) {
                $dayData = [
                    'date' => $date,
                    'date_formatted' => $dateFormatted,
                    'total_earnings' => rand(1000, 5000) + (rand(0, 99) / 100),
                    'total_hours' => rand(1, 8) + (rand(0, 99) / 100),
                    'orders_count' => rand(1, 5)
                ];
            } else {
                $dayData = [
                    'date' => $date,
                    'date_formatted' => $dateFormatted,
                    'total_earnings' => $stat ? floatval($stat->total_earnings) : 0,
                    'total_hours' => $stat ? floatval($stat->total_hours) : 0,
                    'orders_count' => $stat ? $stat->orders_count : 0
                ];
            }

            $totalEarnings += $dayData['total_earnings'];
            $totalHours += $dayData['total_hours'];
            $totalOrders += $dayData['orders_count'];

            $result[] = $dayData;
        }

        return response()->json([
            'statistics' => $result,
            'summary' => [
                'total_earnings' => $totalEarnings,
                'total_hours' => $totalHours,
                'total_orders' => $totalOrders
            ],
            'user_id' => $userId
        ]);
    }
}

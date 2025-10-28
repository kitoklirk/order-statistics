<?php

namespace App\Http\Controllers;

use App\Models\CompletedOrder;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CompletedOrderController extends Controller
{
    public function index()
    {
        return view('completed');
    }

    public function getCompletedData(Request $request): JsonResponse
    {
        try {
            $userId = auth()->id();

            if (!$userId) {
                return response()->json([
                    'error' => 'User not authenticated',
                ], 401);
            }

            $sevenDaysAgo = Carbon::now()->subDays(6)->startOfDay();
            $now = Carbon::now();

            $completedOrders = CompletedOrder::where('provider_id', $userId)
                ->where('status', 'confirmed')
                ->where('created_at', '>=', $sevenDaysAgo)
                ->select([
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(earnings) as total_earnings'),
                    DB::raw('SUM(total_time) as total_hours'),
                    DB::raw('COUNT(*) as orders_count'),
                ])
                ->groupBy('date')
                ->orderBy('date', 'DESC')
                ->get()
                ->keyBy('date');

            $result = [];
            $totalEarnings = 0;
            $totalHours = 0;
            $totalOrders = 0;
            $hasData = false;

            for ($i = 6; $i >= 0; $i--) {
                $currentDate = $now->copy()->subDays($i);
                $date = $currentDate->format('Y-m-d');
                $dateFormatted = $currentDate->format('d.m.Y');

                $stat = $completedOrders->get($date);

                if ($stat) {
                    $dayData = [
                        'date' => $date,
                        'date_formatted' => $dateFormatted,
                        'total_earnings' => floatval($stat->total_earnings),
                        'total_hours' => floatval($stat->total_hours),
                        'orders_count' => $stat->orders_count,
                    ];

                    $totalEarnings += $dayData['total_earnings'];
                    $totalHours += $dayData['total_hours'];
                    $totalOrders += $dayData['orders_count'];
                    $hasData = true;
                } else {
                    $dayData = [
                        'date' => $date,
                        'date_formatted' => $dateFormatted,
                        'total_earnings' => 0,
                        'total_hours' => 0,
                        'orders_count' => 0,
                    ];
                }

                $result[] = $dayData;
            }

            $response = [
                'statistics' => $result,
                'summary' => [
                    'total_earnings' => round($totalEarnings, 2),
                    'total_hours' => round($totalHours, 2),
                    'total_orders' => $totalOrders,
                ],
                'user_id' => $userId,
                'has_data' => $hasData,
                'message' => $hasData ? null : 'No confirmed orders found for the last 7 days',
            ];

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error('Error fetching completed orders data: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to load statistics',
                'message' => 'An error occurred while loading the data'
            ], 500);
        }
    }
}

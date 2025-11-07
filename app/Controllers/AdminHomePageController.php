<?php

namespace App\Controllers;

use App\Models\OrderModel;

class AdminHomePageController extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $today = date('Y-m-d');

        $metrics = $orderModel->select("COALESCE(SUM(CASE
                    WHEN LOWER(status) NOT IN ('refunded','cancelled','canceled') THEN total
                    ELSE 0
                END), 0) as total_sales,
                COUNT(*) as total_orders,
                COALESCE(SUM(CASE
                    WHEN LOWER(status) IN ('cancelled','canceled') THEN GREATEST(total - 10, 0)
                    WHEN LOWER(status) = 'refunded' THEN total
                    ELSE 0
                END), 0) as total_refunds,
                COALESCE(SUM(CASE WHEN LOWER(status) IN ('cancelled','canceled') THEN 1 ELSE 0 END), 0) as total_cancellations")
            ->where('DATE(created_at)', $today)
            ->first();

        return view('Admin/AdminHomePage', [
            'totalSalesToday' => $metrics['total_sales'] ?? 0,
            'totalOrdersToday' => $metrics['total_orders'] ?? 0,
            'totalRefundsToday' => $metrics['total_refunds'] ?? 0,
            'totalCancellationsToday' => $metrics['total_cancellations'] ?? 0,
        ]);
    }
}

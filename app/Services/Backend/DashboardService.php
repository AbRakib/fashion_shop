<?php

namespace App\Services\Backend;

use App\Models\Order\Order;
use App\Models\Sales\Customer;

class DashboardService
{
    public function getDashboardData(): array
    {
        $totalBalance = (float) Order::where('deleted', Order::DELETED_NO)->sum('total');
        $totalOrders = (int) Order::where('deleted', Order::DELETED_NO)->count();
        $totalCustomers = (int) Customer::where('deleted', Customer::DELETED_NO)
            ->where('status', Customer::STATUS_ACTIVE)
            ->count();

        $latestOrders = Order::with(['customer', 'orderItems'])
            ->where('deleted', Order::DELETED_NO)
            ->latest()
            ->take(8)
            ->get()
            ->map(function (Order $order) {
                $order->dashboard_status_label = Order::INVOICE_STATUSS[$order->invoice_status] ?? 'Pending';
                $order->dashboard_status_class = $this->resolveStatusClass($order->invoice_status);
                $order->dashboard_items_count = (int) $order->orderItems->sum('qty');

                return $order;
            });

        return [
            'dashboardStats' => [
                'total_balance' => $totalBalance,
                'total_orders' => $totalOrders,
                'total_customers' => $totalCustomers,
            ],
            'latestOrders' => $latestOrders,
        ];
    }

    private function resolveStatusClass(int $status): string
    {
        return match ($status) {
            Order::ORDER_STATUS_COMPLETED => 'success',
            Order::ORDER_STATUS_CANCEL => 'danger',
            Order::ORDER_STATUS_REFUND => 'warning',
            default => 'secondary',
        };
    }
}

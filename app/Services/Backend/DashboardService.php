<?php

namespace App\Services\Backend;

use App\Models\Accounting\Account;
use App\Models\Order\Order;
use App\Models\Products\Product;
use App\Models\Sales\Customer;

class DashboardService
{
    public function getDashboardData(string $period = 'last_30_days'): array
    {
        $totalBalance = (float) Order::where('deleted', Order::DELETED_NO)->sum('total');
        $totalOrders = (int) Order::where('deleted', Order::DELETED_NO)->count();
        $accountBalance = (float) Account::where('deleted', Account::DELETED_NO)
            ->where('status', Account::STATUS_ACTIVE)
            ->where('type', Account::TYPE_CASH_BANK)
            ->sum('available_balance');
        $totalCustomers = (int) Customer::where('deleted', Customer::DELETED_NO)
            ->where('status', Customer::STATUS_ACTIVE)
            ->count();

        $products = Product::with('productImages')
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE);
        $topSellingProducts = (clone $products)
            ->where('sell_qty', '>', 0)
            ->orderByDesc('sell_qty')
            ->orderBy('id')
            ->take(4)
            ->get();

        if ($topSellingProducts->isEmpty()) {
            $topSellingProducts = $products->inRandomOrder()->take(4)->get();
        }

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
                'account_balance' => $accountBalance,
            ],
            'latestOrders' => $latestOrders,
            'topSellingProducts' => $topSellingProducts,
            'salesOverview' => $this->getSalesOverview($period),
        ];
    }

    public const SALES_PERIODS = [
        'last_30_days' => 'Last 30 days',
        'today' => 'Today',
        'this_week' => 'This week',
        'last_week' => 'Last week',
        'this_month' => 'This month',
        'last_month' => 'Last month',
        'last_6_months' => 'Last 6 months',
        'this_year' => 'This year',
        'last_year' => 'Last year',
    ];

    public function getSalesOverview(string $period = 'last_30_days'): array
    {
        if (!array_key_exists($period, self::SALES_PERIODS)) {
            $period = 'last_30_days';
        }
        $today = today();
        $end = $today->copy();
        $start = match ($period) {
            'today' => $today->copy(),
            'this_week' => $today->copy()->startOfWeek(1),
            'last_week' => $today->copy()->subWeek()->startOfWeek(1),
            'this_month' => $today->copy()->startOfMonth(),
            'last_month' => $today->copy()->subMonthNoOverflow()->startOfMonth(),
            'last_6_months' => $today->copy()->subMonthsNoOverflow(5)->startOfMonth(),
            'this_year' => $today->copy()->startOfYear(),
            'last_year' => $today->copy()->subYear()->startOfYear(),
            default => $today->copy()->subDays(29),
        };
        $end = match ($period) {
            'last_week' => $start->copy()->addDays(6),
            'last_month' => $start->copy()->endOfMonth()->startOfDay(),
            'last_year' => $start->copy()->endOfYear()->startOfDay(),
            default => $end,
        };
        $dayCount = (int) $start->diffInDays($end) + 1;
        $previousStart = $start->copy()->subDays($dayCount);
        $dailyTotals = Order::where('deleted', Order::DELETED_NO)
            ->whereRaw('COALESCE(order_date, created_at) >= ?', [$previousStart])
            ->whereRaw('COALESCE(order_date, created_at) < ?', [$end->copy()->addDay()])
            ->selectRaw('DATE(COALESCE(order_date, created_at)) as sale_date, SUM(total) as sales_total')
            ->groupByRaw('DATE(COALESCE(order_date, created_at))')
            ->pluck('sales_total', 'sale_date');

        $days = [];
        $previousTotal = 0;
        for ($i = 0; $i < $dayCount; $i++) {
            $date = $start->copy()->addDays($i);
            $days[] = [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('M j'),
                'total' => (float) ($dailyTotals[$date->format('Y-m-d')] ?? 0),
            ];
            $previousTotal += (float) ($dailyTotals[$previousStart->copy()->addDays($i)->format('Y-m-d')] ?? 0);
        }

        $total = array_sum(array_column($days, 'total'));

        return [
            'period' => $period,
            'periods' => self::SALES_PERIODS,
            'range_label' => $start->format('M j, Y').' – '.$end->format('M j, Y'),
            'comparison_label' => 'previous '.$dayCount.' '.($dayCount === 1 ? 'day' : 'days'),
            'tick_indices' => array_values(array_unique(array_map(fn ($tick) => (int) round($tick * ($dayCount - 1) / 5), range(0, 5)))),
            'days' => $days,
            'total' => $total,
            'change' => $previousTotal > 0 ? ($total - $previousTotal) / $previousTotal * 100 : ($total > 0 ? null : 0),
            'axis_max' => max(5, ceil(max(array_column($days, 'total')) / 5) * 5),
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

<?php

namespace App\Http\Controllers\Backend\Accounting;

use App\Http\Controllers\BaseController;
use App\Services\Backend\Accounting\ReportService;
use App\Models\Products\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends BaseController
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Reports');
    }

    public function profitLoss(Request $request)
    {
        $this->setActiveMenu('backend.reports.profit_loss');
        $this->setPageTitle('Profit and Loss Report');
        
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $reportData = $this->reportService->getProfitLossReport($startDate, $endDate);

        return $this->view('admin.accounting.report.profit_loss')->with([
            'report' => $reportData,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
    public function productWise(Request $request)
    {
        $this->setActiveMenu('backend.reports.product_wise');
        $this->setPageTitle('Product Wise Report');

        $filters = $request->validate([
            'product_id' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $items = DB::table('order_details as details')
            ->join('orders', 'orders.id', '=', 'details.order_id')
            ->leftJoin('products', 'products.id', '=', 'details.product_id')
            ->where('orders.deleted', 0)->where('orders.status', 1)
            ->where('details.deleted', 0)->where('details.status', 1)
            ->when($filters['product_id'] ?? null, fn ($query, $id) => $query->where('details.product_id', $id))
            ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('orders.order_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('orders.order_date', '<=', $date))
            ->select('orders.id as order_id', 'orders.order_no', 'orders.discount', 'details.product_id', 'products.name as product_name', 'details.sell_price')
            ->selectRaw('SUM(details.qty) as qty, SUM(details.total_amount) as total_amount')
            ->groupBy('orders.id', 'orders.order_no', 'orders.discount', 'details.product_id', 'products.name', 'details.sell_price')
            ->orderByDesc('orders.id')->orderBy('details.product_id')->orderBy('details.sell_price')
            ->paginate(25)->withQueryString();

        return $this->view('admin.accounting.report.product_wise')->with([
            'items' => $items,
            'productOptions' => Product::query()->where('deleted', Product::DELETED_NO)->where('status', Product::STATUS_ACTIVE)->orderBy('name')->orderBy('id')->get(['id', 'name']),
            'selectedProduct' => $filters['product_id'] ?? null,
            'startDate' => $filters['start_date'] ?? '',
            'endDate' => $filters['end_date'] ?? '',
        ]);
    }

    public function stock(Request $request)
    {
        $this->setActiveMenu('backend.reports.stock');
        $this->setPageTitle('Stock Report');

        $filters = $request->validate(['product_id' => 'nullable|integer|min:1']);
        $selectedProduct = $filters['product_id'] ?? null;
        $productOptions = Product::query()
            ->where('deleted', Product::DELETED_NO)->where('status', Product::STATUS_ACTIVE)
            ->orderBy('name')->orderBy('id')->get(['id', 'name']);

        $stockValues = DB::table('purchase_details')
            ->select('product_id')
            ->selectRaw('SUM(available_qty * cost_price) as stock_value')
            ->where('deleted', 0)->where('status', 1)
            ->groupBy('product_id');

        $products = Product::query()
            ->with('category')
            ->leftJoinSub($stockValues, 'stock_values', 'stock_values.product_id', '=', 'products.id')
            ->where('products.deleted', Product::DELETED_NO)
            ->where('products.status', Product::STATUS_ACTIVE)
            ->when($selectedProduct, fn ($query, $id) => $query->where('products.id', $id))
            ->select('products.*', 'stock_values.stock_value')
            ->orderBy('products.name')->orderBy('products.id')
            ->paginate(25)->withQueryString();

        return $this->view('admin.accounting.report.stock')->with([
            'products' => $products,
            'productOptions' => $productOptions,
            'selectedProduct' => $selectedProduct,
        ]);
    }

}

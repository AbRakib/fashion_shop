<?php
namespace App\Http\Controllers\Backend\Order;

use App\Http\Controllers\BaseController;
use App\Models\Order\Order;
use App\Models\Settings\Setting;
use App\Services\Backend\Order\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OrderController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Orders', route('backend.order.index'), 'fa fa-home');
        $this->service = new OrderService();
    }

    public function index(Request $request) {
        $this->addBreadcrumbs('Order List');
        $this->setPageHeaderTitle('Order List');
        $this->setActiveMenu('backend.orders.index');
        return $this->view('admin.order.index');
    }

    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.order._index')
            ->with($data)
            ->render();

        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function create() {
        $this->addBreadcrumbs('Create Order');
        $this->setPageTitle('Create Order');
        $this->setPageHeaderTitle('Create Order');
        $this->setActiveMenu('backend.orders.index');

        return $this->view('admin.order.create')->with($this->service->createData());
    }

    public function store(Request $request) {
        try {
            $this->service->store($request);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }

        return $this->returnAjaxSuccess([], 'Order created successfully');
    }

    public function getAllCustomers(Request $request) {
        return $this->returnAjaxSuccess($this->service->getCustomerData($request), 'Customer List');
    }

    public function getAllProducts(Request $request) {
        return $this->returnAjaxSuccess($this->service->getProducts($request), 'Product List');
    }

    public function details($id) {
        $order = Order::where('id', $id)
            ->where('deleted', Order::DELETED_NO)
            ->with([
                'customer',
                'orderItems.product',
            ])
            ->first();

        if (! $order) {
            return $this->returnAjaxError([], 'Order not found');
        }

        $view = $this->view('admin.order._details')
            ->with(['order' => $order])
            ->render();

        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function invoice($id) {
        $order = Order::where('id', $id)
            ->where('deleted', Order::DELETED_NO)
            ->with([
                'customer',
                'paymentMethod',
                'shippingMethod',
                'payments',
                'orderItems.product',
                'orderItems.variation.details.variationTemplate',
                'orderItems.variation.details.variationTemplateValue',
            ])
            ->firstOrFail();

        $setting = Setting::where('deleted', Setting::DELETED_NO)
            ->where('status', Setting::STATUS_ACTIVE)
            ->first();

        $fileName = 'invoice-' . ($order->order_no ?: $order->id) . '.pdf';

        return Pdf::loadView('admin.order.invoice', [
            'order' => $order,
            'setting' => $setting,
        ])
            ->setPaper('a4')
            ->download($fileName);
    }

    public function edit($id) {
        $this->addBreadcrumbs('Edit Order');
        $this->setPageTitle('Edit Order');
        $this->setPageHeaderTitle('Edit Order');
        $this->setActiveMenu('backend.orders.index');

        try {
            return $this->view('admin.order.edit')->with($this->service->editData($id));
        } catch (\Exception $e) {
            abort(404, $e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        try {
            $this->service->update($request, $id);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }

        return $this->returnAjaxSuccess([], 'Order updated successfully');
    }

    public function updateStatus(Request $request) {
        $data = $this->service->updateStatus($request);
        return $data;
    }

    public function getPaymentData($id) {
        try {
            $data = $this->service->getPaymentData($id);
            $view = $this->view('admin.order.payment._payment_modal_data')
                ->with($data)
                ->render();

            return $this->returnAjaxSuccess(['view' => $view]);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }
    }

    public function getDuePaymentData($id) {
        try {
            $data = $this->service->getPaymentData($id);
            $view = $this->view('admin.order.payment._due_payment_modal_data')
                ->with($data)
                ->render();

            return $this->returnAjaxSuccess(['view' => $view]);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }
    }

    public function storePayment(Request $request, $id) {
        try {
            $this->service->storePayment($request, $id);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }

        return $this->returnAjaxSuccess([], 'Order payment received successfully');
    }

    public function sendCurrier(Request $request) {
        $data = $this->service->sendCurrier($request);
        return $data;
    }

    public function destroy($id) {
        try {
            $this->service->delete($id);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }

        return $this->returnAjaxSuccess([], 'Order deleted successfully');
    }
}

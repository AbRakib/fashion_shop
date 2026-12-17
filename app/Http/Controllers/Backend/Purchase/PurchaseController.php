<?php

namespace App\Http\Controllers\Backend\Purchase;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Services\Backend\Purchase\PurchaseService;
use Illuminate\Http\Request;
use App\Models\Purchase\Purchase;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseController extends BaseController
{
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Purchase');
        $this->setPageTitle('Purchase List');
        $this->setPageHeaderTitle('Purchase List');
        $this->service = new PurchaseService();
    }

    public function index(Request $request) {
        $this->setActiveMenu('backend.purchase.supplier.index');
        return $this->view('admin.purchase.product-purchase.index');
    }
    
    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.purchase.product-purchase._index_filtered')
            ->with($data)
            ->render();

        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function getAllSuppliers(Request $request) {
        $data = $this->service->getSupplierData($request);
        return $this->returnAjaxSuccess($data, 'Supplier List');
    }

    public function getAllProducts() {
        $data = $this->service->getProducts();
        return $this->returnAjaxSuccess($data, 'Product List');
    }

    public function create() {
        $this->setPageTitle('Create Purchase');
        $this->setPageHeaderTitle('Create Purchase');
        $this->setActiveMenu('backend.purchase.index');
        // $data = $this->service->create();
        return $this->view('admin.purchase.product-purchase.create');
    }

    public function edit($id) {
        try {
            $this->setPageTitle('Edit Purchase');
            $this->setPageHeaderTitle('Edit Purchase');
            $this->setActiveMenu('backend.purchase.index');
            $data = $this->service->editData($id);
            return $this->view('admin.purchase.product-purchase.create')->with($data);
        } catch (\Exception $e) {
            return redirect()->route('backend.purchase.index')->with('error', $e->getMessage());
        }
    }

    private function findPurchase($id) {
        return Purchase::where('deleted', Purchase::DELETED_NO)
            ->with(['supplier', 'details.product', 'details.variation'])
            ->findOrFail($id);
    }

    public function details($id) {
        $view = view('admin.purchase.product-purchase._details', ['purchase' => $this->findPurchase($id)])->render();
        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function pdf($id) {
        $purchase = $this->findPurchase($id);
        return Pdf::loadView('admin.purchase.product-purchase.pdf', compact('purchase'))
            ->setPaper('a4')->download('purchase-' . $purchase->purchase_no . '.pdf');
    }

    public function getEditData($id) {
        try {
            $data = $this->service->editData($id);
            return $this->returnAjaxSuccess($data, 'Purchase data');
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }
    }

    public function store(Request $request) {
        try {
            $this->service->store($request);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Purchase created successfully');
    }

    public function update(Request $request, $id) {
        try {
            $this->service->update($request, $id);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }

        return $this->returnAjaxSuccess([], 'Purchase updated successfully');
    }

    public function delete($id) {
        try {
            $this->service->delete($id);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }

        return $this->returnAjaxSuccess([], 'Purchase deleted successfully');
    }
}

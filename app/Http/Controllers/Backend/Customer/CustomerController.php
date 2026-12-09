<?php
namespace App\Http\Controllers\Backend\Customer;

use App\Http\Controllers\BaseController;
use App\Services\Backend\Customer\CustomerService;
use Exception;
use Illuminate\Http\Request;

class CustomerController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('customers', route('backend.customer.index'), 'fa fa-home');
        $this->service = new CustomerService();
    }

    public function index(Request $request) {
        $this->setPageTitle('Customer List');
        $this->addBreadcrumbs('Customer List');
        $this->setActiveMenu('backend.customer.index');
        return $this->view('admin.customer.index');
    }

    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.customer._index')
            ->with($data)
            ->render();

        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function store(Request $request) {
        try {
            $this->service->store($request);
            return $this->returnAjaxSuccess([], 'Customer created successfully');   
        } catch (Exception $error) {
            return $this->returnAjaxError([], $error->getMessage());
        }
    }

    public function edit($id) {
        try {
            $data = $this->service->editData($id);
            $view = $this->view('admin.customer._edit_data')
                ->with($data)
                ->render();
            return $this->returnAjaxSuccess(['view' => $view]);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        try {
            $this->service->update($request, $id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Customer updated successfully');
    }

    public function destroy($id) {
        try {
            $this->service->delete($id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Customer deleted successfully');
    }
}

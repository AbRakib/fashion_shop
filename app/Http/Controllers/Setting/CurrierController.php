<?php
namespace App\Http\Controllers\Setting;

use App\Http\Controllers\BaseController;
use App\Services\Setting\CurrierService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CurrierController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Currier Setup');
        $this->setPageTitle('Currier Setup');
        $this->setPageHeaderTitle('Currier Setup');
        $this->service = new CurrierService();
    }
    public function index() {
        $this->setActiveMenu('backend.currier.index');
        return $this->view('admin.setting.currier.index');
    }

    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.setting.currier._index')
            ->with($data)
            ->render();

        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function update(Request $request) {
        try {
            $this->service->update($request);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Currier updated successfully');
    }
}

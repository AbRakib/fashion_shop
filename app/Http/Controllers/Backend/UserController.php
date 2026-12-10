<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\BaseController;
use App\Services\Backend\UserService;
use Illuminate\Http\Request;

class UserController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Users', route('backend.users.index'), 'fa fa-home');
        $this->service = new UserService();
    }

    public function index(Request $request) {
        $this->addBreadcrumbs('User List');
        $this->setPageTitle('User List');
        $this->setActiveMenu('backend.users.index');
        $data = $this->service->indexFilteredData($request);
        return $this->view('admin.user.index')->with($data);
    }
    
    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.user._index')
            ->with($data)
            ->render();

        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function store(Request $request) {
        try {
            $this->service->store($request);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'User created successfully');
    }

    public function edit($id) {
        try {
            $data = $this->service->editData($id);
            $view = $this->view('admin.user._edit_data')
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
        return $this->returnAjaxSuccess([], 'User updated successfully');
    }

    public function destroy($id) {
        try {
            $this->service->delete($id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'User deleted successfully');
    }
}

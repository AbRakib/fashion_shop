<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OutletController extends BaseController
{
    public function __construct()
    {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Outlets');
        $this->setPageTitle('Outlets');
        $this->setPageHeaderTitle('Outlets');
        $this->setActiveMenu('backend.outlets.index');
    }

    public function index(Request $request)
    {
        $outlets = DB::table('outlets')->where('deleted', false)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->input('search'));
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('address', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%');
                });
            })->orderByDesc('id')->paginate(20)->withQueryString();

        return $this->view('admin.outlets.index')->with(compact('outlets'));
    }

    public function create()
    {
        return $this->view('admin.outlets.form')->with('outlet', null);
    }

    public function store(Request $request)
    {
        DB::table('outlets')->insert($this->validatedData($request) + [
            'status' => 1, 'created_at' => now(), 'created_by' => auth()->id(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Outlet created successfully.'], 201);
        }

        return redirect()->route('backend.outlets.index')->with('success', 'Outlet created successfully.');
    }

    public function edit($id)
    {
        return $this->view('admin.outlets.form')->with('outlet', $this->findOutlet($id));
    }

    public function update(Request $request, $id)
    {
        $this->findOutlet($id);
        DB::table('outlets')->where('id', $id)->where('deleted', false)->update($this->validatedData($request) + [
            'updated_at' => now(), 'updated_by' => auth()->id(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Outlet updated successfully.']);
        }

        return redirect()->route('backend.outlets.index')->with('success', 'Outlet updated successfully.');
    }

    public function destroy($id)
    {
        $this->findOutlet($id);
        DB::table('outlets')->where('id', $id)->where('deleted', false)->update([
            'deleted' => true, 'deleted_at' => now(), 'deleted_by' => auth()->id(),
        ]);

        return redirect()->route('backend.outlets.index')->with('success', 'Outlet deleted successfully.');
    }

    private function findOutlet($id)
    {
        return DB::table('outlets')->where('id', $id)->where('deleted', false)->first() ?? abort(404);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:255'],
            'shopping_hours' => ['required', 'string', 'max:255'],
            'weekly_closed_day' => ['required', 'string', 'max:255'],
            'map_link' => ['required', 'url', 'max:65535'],
        ]);
    }
}

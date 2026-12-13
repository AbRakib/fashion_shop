<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends BaseController
{
    public function __construct()
    {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Pages');
        $this->setPageTitle('Pages');
        $this->setPageHeaderTitle('Pages');
    }

    public function index()
    {
        $this->setActiveMenu('backend.page.index');
        return $this->view('admin.setting.page.index')->with('pages', DB::table('pages')->orderBy('id')->get());
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);
        $data['title'] = $data['title'] ?? '';
        $data['description'] = $data['description'] ?? '';
        $page = DB::table('pages')->where('id', $id)->first();
        abort_unless($page, 404);
        DB::table('pages')->where('id', $id)->update($data + ['updated_at' => now(), 'updated_by' => auth()->id()]);
        return redirect()->route('backend.page.index')->with('success', 'Page updated successfully.');
    }
}

<?php

namespace App\Http\Controllers\Setting;

use App\Helpers\ImageUploadHelper;
use App\Http\Controllers\BaseController;
use App\Models\Settings\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BannerController extends BaseController
{
    public function __construct()
    {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Banners');
        $this->setPageTitle('Banners');
        $this->setPageHeaderTitle('Banners');
    }

    public function index()
    {
        $this->setActiveMenu('backend.banner.index');
        return $this->view('admin.setting.banner.index')->with('banners', Banner::where('deleted', Banner::DELETED_NO)->orderBy('id')->take(2)->get());
    }

    public function filtered(Request $request)
    {
        $banners = Banner::where('deleted', Banner::DELETED_NO)
            ->when($request->keyword_filtered, fn ($query, $keyword) => $query->where('link', 'like', '%'.$keyword.'%'))
            ->latest()->paginate(config('commonData.paginate_limit'));
        return $this->returnAjaxSuccess(['view' => $this->view('admin.setting.banner._index')->with('banners', $banners)->render()]);
    }

    public function store(Request $request)
    {
        $this->validateBanner($request, true);
        if (Banner::where('deleted', Banner::DELETED_NO)->count() >= 2) {
            return response()->json(['message' => 'Only two banners can be uploaded.'], 422);
        }
        $banner = new Banner();
        $banner->image = ImageUploadHelper::storeOriginal($request->file('image'), 'setting/banner')['path'];
        $banner->link = $request->link;
        $banner->status = Banner::STATUS_ACTIVE;
        $banner->deleted = Banner::DELETED_NO;
        $banner->created_by = Auth::id();
        $banner->updated_by = Auth::id();
        $banner->save();
        return $this->returnAjaxSuccess([], 'Banner created successfully');
    }

    public function edit($id)
    {
        $item = Banner::where('deleted', Banner::DELETED_NO)->findOrFail($id);
        return $this->returnAjaxSuccess(['view' => $this->view('admin.setting.banner._edit_data')->with('item', $item)->render()]);
    }

    public function update(Request $request, $id)
    {
        $this->validateBanner($request, false);
        $banner = Banner::where('deleted', Banner::DELETED_NO)->findOrFail($id);
        if ($request->hasFile('image')) {
            $banner->image = ImageUploadHelper::storeOriginal($request->file('image'), 'setting/banner')['path'];
        }
        $banner->link = $request->link;
        $banner->updated_by = Auth::id();
        $banner->save();
        return $this->returnAjaxSuccess([], 'Banner updated successfully');
    }

    public function toggleStatus($id)
    {
        $banner = Banner::where('deleted', Banner::DELETED_NO)->findOrFail($id);
        $banner->status = $banner->status == Banner::STATUS_ACTIVE ? Banner::STATUS_INACTIVE : Banner::STATUS_ACTIVE;
        $banner->updated_by = Auth::id();
        $banner->save();
        return $this->returnAjaxSuccess([], 'Banner status updated successfully');
    }

    public function delete($id)
    {
        $banner = Banner::where('deleted', Banner::DELETED_NO)->findOrFail($id);
        $banner->deleted = Banner::DELETED_YES;
        $banner->deleted_by = Auth::id();
        $banner->deleted_at = now();
        $banner->save();
        return $this->returnAjaxSuccess([], 'Banner deleted successfully');
    }
    private function validateBanner(Request $request, bool $imageRequired): void
    {
        $request->validate([
            'image' => ($imageRequired ? 'required' : 'nullable').'|image|max:5120',
            'link' => 'nullable|string|max:255',
        ]);
    }

}

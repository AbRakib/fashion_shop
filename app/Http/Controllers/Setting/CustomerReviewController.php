<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerReviewController extends BaseController
{
    public function __construct()
    {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Customer Review');
        $this->setPageTitle('Customer Review');
        $this->setPageHeaderTitle('Customer Review');
    }

    public function index(Request $request)
    {
        $this->setActiveMenu('backend.customer-review.index');
        $reviews = DB::table('customer_reviews')
            ->leftJoin('customers', 'customers.id', '=', 'customer_reviews.customer_id')
            ->where('customer_reviews.deleted', false)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->input('search'));
                $query->where(function ($query) use ($search) {
                    $query->where('customers.name', 'like', '%'.$search.'%')
                        ->orWhere('customer_reviews.title', 'like', '%'.$search.'%')
                        ->orWhere('customer_reviews.review_text', 'like', '%'.$search.'%');
                });
            })
            ->select('customer_reviews.*', 'customers.name as customer_name')
            ->orderByDesc('customer_reviews.id')
            ->paginate(20)->withQueryString();
        $customers = DB::table('customers')->where('deleted', false)->orderBy('name')->get(['id', 'name', 'phone']);

        return $this->view('admin.setting.customer-review.index')->with(compact('reviews', 'customers'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        DB::table('customer_reviews')->insert($data + [
            'created_at' => now(), 'created_by' => auth()->id(),
        ]);

        return redirect()->route('backend.customer-review.index')->with('review_created', 'Review created successfully.');
    }

    public function update(Request $request, $id)
    {
        $this->findReview($id);
        $data = $this->validatedData($request);
        DB::table('customer_reviews')->where('id', $id)->where('deleted', false)->update($data + [
            'updated_at' => now(), 'updated_by' => auth()->id(),
        ]);

        return redirect()->route('backend.customer-review.index')->with('success', 'Review updated successfully.');
    }

    public function destroy($id)
    {
        $this->findReview($id);
        DB::table('customer_reviews')->where('id', $id)->where('deleted', false)->update([
            'deleted' => true, 'deleted_at' => now(), 'deleted_by' => auth()->id(),
        ]);

        return redirect()->route('backend.customer-review.index')->with('success', 'Review deleted successfully.');
    }

    private function findReview($id)
    {
        return DB::table('customer_reviews')->where('id', $id)->where('deleted', false)->first() ?? abort(404);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'customer_id' => ['required', Rule::exists('customers', 'id')->where('deleted', false)],
            'title' => ['required', 'string', 'max:255'],
            'review_text' => ['required', 'string'],
            'status' => ['required', Rule::in(['0', '1'])],
        ]);
    }
}

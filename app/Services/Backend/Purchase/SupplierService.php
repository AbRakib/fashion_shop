<?php
namespace App\Services\Backend\Purchase;

use App\Helpers\ImageUploadHelper;
use App\Models\Purchase\Supplier;
use App\Services\Backend\Accounting\OpeningBalanceService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SupplierService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered  = $request->keyword_filtered;
        $data['suppliers'] = Supplier::where('deleted', Supplier::DELETED_NO)
            ->where('status', Supplier::STATUS_ACTIVE)
            ->where(function ($q) use ($keyword_filtered) {
                if ($keyword_filtered != '') {
                    $q->where('name', 'like', '%' . $keyword_filtered . '%')
                        ->orWhere('company_name', 'like', '%' . $keyword_filtered . '%')
                        ->orWhere('phone', 'like', '%' . $keyword_filtered . '%');
                }
            })
            ->latest()
            ->paginate($this->paginate_limit);

        return $data;
    }

    public function store($request) {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:255',
        ]);

        // check duplicate
        $check = Supplier::where('status', Supplier::STATUS_ACTIVE)
            ->where('deleted', Supplier::DELETED_NO)
            ->where('name', $request->name)
            ->first();

        if ($check) {
            throw new \Exception('Supplier already exists');
        }

        $supplier                  = new Supplier();
        $supplier->type            = Supplier::SUPPLIER_TYPE_OTHER;
        $supplier->name            = $request->name;
        $supplier->phone           = $request->phone;
        $supplier->company_name    = $request->company_name ?? null;
        $supplier->email           = $request->email ?? null;
        $supplier->address         = $request->address ?? null;
        $supplier->notes           = $request->notes ?? null;
        $supplier->opening_balance = $request->opening_balance ?? 0;
        $supplier->current_balance = $request->opening_balance ?? 0;

        $imagePath = null;
        if ($request->has('image') && $request->input('image')) {
            $image    = $request->input('image');
            $isBase64 = false;
            if (preg_match('/^data:image\/(\w+);base64,/', $image)) {
                $isBase64 = true;
            }
            $uploadPath = 'purchase/supplier';
            if ($isBase64) {
                $result = ImageUploadHelper::storeBase64Image($image, $uploadPath, null, 'webp');
            } else {
                $file   = $request->file('image');
                $result = ImageUploadHelper::store($file, $uploadPath, null, 'webp');
            }
            $imagePath = $result['path'];
            $supplier->image      = $imagePath;
        }

        $supplier->created_by = Auth::id();
        $supplier->created_at = now();
        $supplier->updated_by = Auth::id();
        $supplier->updated_at = now();
        $supplier->save();

        if (isset($request->opening_balance) && $request->opening_balance > 0) {
            OpeningBalanceService::createOpeningBalanceTransactions('supplier', $supplier->id, $supplier->name, $request->opening_balance);
        }
        return $supplier;
    }

    public function deleteData($id) {
        $supplier = Supplier::where('id', $id)
            ->where('deleted', Supplier::DELETED_NO)
            ->where('status', Supplier::STATUS_ACTIVE)
            ->first();
        if (! $supplier) {
            return false;
        }
        $supplier->deleted    = Supplier::DELETED_YES;
        $supplier->deleted_by = Auth::id();
        $supplier->deleted_at = now();
        $supplier->save();

        return $supplier;
    }

    public function editData($id) {
        $data['item'] = Supplier::where('id', $id)
            ->where('deleted', Supplier::DELETED_NO)
            ->where('status', Supplier::STATUS_ACTIVE)
            ->first();
        if (! $data['item']) {
            throw new \Exception('Supplier not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $supplier = Supplier::where('id', $id)
            ->where('deleted', Supplier::DELETED_NO)
            ->where('status', Supplier::STATUS_ACTIVE)
            ->first();

        if (! $supplier) {
            throw new \Exception('Supplier not found');
        }

        $check_duplicate = Supplier::where('name', $request->name)
            ->where('deleted', Supplier::DELETED_NO)
            ->where('status', Supplier::STATUS_ACTIVE)
            ->where('id', '!=', $id)
            ->first();

        if (! empty($check_duplicate)) {
            throw new \Exception("Supplier already exists");
        }

        $imagePath = $supplier->image;
        if ($request->hasFile('image') || $request->input('image')) {
            $image    = $request->input('image');
            $isBase64 = false;
            if (preg_match('/^data:image\/(\w+);base64,/', $image)) {
                $isBase64 = true;
            }
            $uploadPath = 'purchase/supplier';
            if ($isBase64) {
                $result = ImageUploadHelper::storeBase64Image($image, $uploadPath, null, 'webp');
            } else {
                $file   = $request->file('image');
                $result = ImageUploadHelper::store($file, $uploadPath, null, 'webp');
            }
            $imagePath = $result['path'];
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
        ]);

        $supplier->name       = $request->name;
        $supplier->phone = $request->phone;
        $supplier->company_name = $request->company_name;
        $supplier->email = $request->email;
        $supplier->address = $request->address;
        $supplier->notes = $request->notes;
        $supplier->image = $imagePath;
        $supplier->slug       = Str::slug($request->name);
        $supplier->updated_by = Auth::user()->id;
        $supplier->updated_at = now();
        $supplier->save();

        return $supplier;
    }

    public function delete($id) {
        $supplier = Supplier::where('id', $id)
            ->where('deleted', Supplier::DELETED_NO)
            ->where('status', Supplier::STATUS_ACTIVE)
            ->first();
        if (! $supplier) {
            throw new \Exception('Supplier not found');
        }
        $supplier->deleted    = Supplier::DELETED_YES;
        $supplier->deleted_by = Auth::user()->id;
        $supplier->deleted_at = now();
        $supplier->save();
    }
}

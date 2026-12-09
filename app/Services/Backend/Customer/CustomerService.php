<?php
namespace App\Services\Backend\Customer;

use App\Models\Sales\Customer;
use App\Services\Backend\Accounting\OpeningBalanceService;
use Illuminate\Support\Facades\Auth;

class CustomerService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered  = $request->keyword_filtered;
        $data['customers'] = Customer::where('deleted', Customer::DELETED_NO)
            ->where(function ($q) use ($keyword_filtered) {
                if ($keyword_filtered != '') {
                    $q->where('name', 'like', '%' . $keyword_filtered . '%')
                        ->orWhere('email', 'like', '%' . $keyword_filtered . '%')
                        ->orWhere('phone', 'like', '%' . $keyword_filtered . '%')
                        ->orWhere('address', 'like', '%' . $keyword_filtered . '%');
                }
            })
            ->when(in_array($request->status_filtered, ['0', '1'], true), function ($query) use ($request) {
                $query->where('status', $request->status_filtered);
            })
            ->latest()
            ->paginate($this->paginate_limit);

        return $data;
    }

    public function store($request) {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'phone' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // check duplicate phone
        $check = Customer::where('status', Customer::STATUS_ACTIVE)
            ->where('deleted', Customer::DELETED_NO)
            ->where('phone', $request->phone)
            ->first();

        if ($check) {
            throw new \Exception('Phone already exists');
        }

        $customer = new Customer();
        if ($request->image) {
            $fileName        = time() . '.' . $request->image->extension();
            $path            = $request->image->storeAs('customer', $fileName, 'public');
            $customer->image = 'storage/' . $path;
        }

        $customer->name       = $request->name;
        $customer->email      = $request->email;
        $customer->phone      = $request->phone;
        $customer->address    = $request->address;
        $customer->opening_balance = $request->opening_balance ?? 0;
        $customer->current_balance = $request->opening_balance ?? 0;
        $customer->password   = bcrypt('123456');
        $customer->status     = Customer::STATUS_ACTIVE;
        $customer->created_by = Auth::user()->id;
        $customer->created_at = now();
        $customer->save();

        if (isset($request->opening_balance) && $request->opening_balance > 0) {
            OpeningBalanceService::createOpeningBalanceTransactions('customer', $customer->id, $customer->name, $request->opening_balance);
        }
    }

    public function editData($id) {
        $customer = Customer::where('id', $id)
            ->where('deleted', Customer::DELETED_NO)
            ->first();

        if (! $customer) {
            throw new \Exception('Customer not found');
        }
        $data['customer'] = $customer;
        return $data;
    }

    public function update($request, $id) {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $customer = Customer::where('id', $id)
            ->where('deleted', Customer::DELETED_NO)
            ->first();

        if (! $customer) {
            throw new \Exception('Customer not found');
        }

        if ($request->image) {
            //remove old image
            if ($customer->image) {
                $image_path = public_path($customer->image);
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }
            $fileName        = time() . '.' . $request->image->extension();
            $path            = $request->image->storeAs('customer', $fileName, 'public');
            $customer->image = 'storage/' . $path;
        }

        $customer->name       = $request->name;
        $customer->email      = $request->email;
        $customer->phone      = $request->phone;
        $customer->address    = $request->address;
        $customer->updated_by = Auth::user()->id;
        $customer->updated_at = now();
        $customer->save();
    }

    public function delete($id) {
        $customer = Customer::where('id', $id)
            ->where('deleted', Customer::DELETED_NO)
            ->first();

        if (! $customer) {
            throw new \Exception('Customer not found');
        }

        $customer->status     = Customer::STATUS_INACTIVE;
        $customer->deleted    = Customer::DELETED_YES;
        $customer->deleted_by = Auth::user()->id;
        $customer->deleted_at = now();
        $customer->save();
    }
}

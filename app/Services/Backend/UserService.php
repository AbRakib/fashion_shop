<?php

namespace App\Services\Backend;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UserService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['users'] = User::where('deleted', User::DELETED_NO)
            ->where(function ($q) use ($keyword_filtered){
                if ($keyword_filtered !=''){
                    $q->where('name', 'like', '%'.$keyword_filtered.'%')
                        ->orWhere('email', 'like', '%'.$keyword_filtered.'%')
                        ->orWhere('phone', 'like', '%'.$keyword_filtered.'%');
                }
            })
            ->where('type', '!=', User::USER_TYPE_SUPER_ADMIN)
            ->latest()
            ->paginate($this->paginate_limit);

        return $data;
    }

    public function store($request) {
         $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required',
            'email' => 'required',
            'gender_id' => 'required',
            'password' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = new User();
        $user->type = User::USER_TYPE_ADMIN;
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->gender_id = $request->gender_id;
        $user->password = bcrypt($request->password);

        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->image->extension();
            $path = $request->image->storeAs('users', $fileName, 'public');
            $user->image = 'storage/' . $path;
        }

        $user->created_by = Auth::id();
        $user->created_at = now();
        $user->save();
    }

    public function editData($id) {
        $data['item'] = User::where('id', $id)
            ->where('deleted', User::DELETED_NO)
            ->first();
        if (!$data['item']) {
            throw new \Exception('User not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $user = User::where('id', $id)
            ->where('deleted', User::DELETED_NO)
            ->first();
        if (!$user) {
            throw new \Exception('User not found');
        }
        $check_duplicate = User::where('name', $request->name)
                ->where('deleted', User::DELETED_NO)
                ->where('id', '!=', $id)
                ->first();
        if (!empty($check_duplicate)) {
            throw new \Exception("User already exists");
        }
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->gender_id = $request->gender_id;
        $user->updated_by = Auth::user()->id;
        $user->updated_at = now();
        $user->save();
    }

    public function delete($id) {
        $user = User::where('id', $id)
            ->where('deleted', User::DELETED_NO)
            ->first();
        if (!$user) {
            throw new \Exception('User not found');
        }

        $user->status = User::STATUS_INACTIVE;
        $user->deleted = User::DELETED_YES;
        $user->deleted_by = Auth::user()->id;
        $user->deleted_at = now();
        $user->save();
    }
}

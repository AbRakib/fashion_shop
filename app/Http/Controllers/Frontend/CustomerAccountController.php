<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomerAccountController extends Controller
{
    public function update(Request $request)
    {
        if (!Auth::guard('customer')->check()) {
            return redirect()->route('frontend.home');
        }

        $customer = Auth::guard('customer')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:64',
                Rule::unique('customers', 'phone')->ignore($customer->id),
            ],
            'email' => ['nullable', 'email', 'max:128'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $customer->name = $validated['name'];
        $customer->phone = $validated['phone'];
        $customer->email = $validated['email'] ?? null;
        $customer->address = $validated['address'] ?? null;
        $customer->updated_at = now();

        if (!empty($validated['password'])) {
            $customer->password = bcrypt($validated['password']);
        }

        $customer->save();

        return redirect()
            ->route('frontend.customer.account')
            ->with('account_tab', 'settings')
            ->with('success', 'Profile updated successfully.');
    }
}

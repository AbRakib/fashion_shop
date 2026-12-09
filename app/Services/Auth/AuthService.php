<?php

namespace App\Services\Auth;

use App\Models\Sales\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function checkLogin($request)
    {
        $request->validate([
            'useremail'    => 'required|email',
            'userpassword' => 'required|min:6',
        ]);

        $credentials = [
            'email'    => $request->useremail,
            'password' => $request->userpassword,
        ];
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            if ($request->ajax()) {
                return response()->json([
                    'status'      => 200,
                    'message'     => 'Login successful',
                    'redirectUri' => route('backend.dashboard'),
                ]);
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'status'  => 401,
                'message' => 'Invalid email or password.',
            ]);
        }
    }

    public function customerLogin($request)
    {
        $request->validate([
            'phone'    => 'required',
            'password' => 'required',
        ]);

        $credentials = [
            'phone'    => $request->phone,
            'password' => $request->password,
        ];

        if (Auth::guard('customer')->attempt($credentials)) {
            $request->session()->regenerate();
            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'redirect' => route('frontend.customer.account')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid phone or password.',
            'errors' => ['phone' => ['Invalid phone or password.']]
        ], 422);
    }

    public function customerRegistration($request)
    {
        $request->validate([
            'name'     => 'required',
            'phone'    => 'required|unique:customers,phone',
            'password' => 'required|min:6',
        ]);

        $customer = new Customer();
        $customer->type = Customer::CUSTOMER_TYPE_OTHER;
        $customer->name = $request->name;
        $customer->phone = $request->phone;
        $customer->password = bcrypt($request->password);
        $customer->created_at = now();
        // $customer->created_by = Auth::user()->id; // Cannot assign created_by for self-registration
        $customer->save();

        if ($customer) {
            Auth::guard('customer')->login($customer);
            return response()->json([
                'success' => true,
                'message' => 'Registration successful',
                'redirect' => route('frontend.customer.account')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Registration failed.'
        ], 500);
    }

    public function customerLogout()
    {
        Auth::guard('customer')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('frontend.home');
    }
}

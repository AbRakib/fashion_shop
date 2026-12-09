<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    protected $service;
    public function __construct() {
        $this->service = new AuthService();
    }
    public function login() {
        if (Auth::check()) {
            return redirect()->route('backend.dashboard');
        }
        return view('auth.login');
    }
    public function checkLogin(Request $request) {
        return $this->service->checkLogin($request);
    }
    public function logout(): RedirectResponse {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function customerLogin(Request $request) {
        return $this->service->customerLogin($request);
    }

    public function customerRegistration(Request $request) {
        return $this->service->customerRegistration($request);
    }

    public function customerLogout() {
        return $this->service->customerLogout();
    }
}

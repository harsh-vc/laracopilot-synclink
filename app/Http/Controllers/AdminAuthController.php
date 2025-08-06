<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = [
            'admin@invoiceportal.com' => ['password' => 'admin123', 'pin' => '1234', 'name' => 'Admin User', 'role' => 'Administrator'],
            'user@invoiceportal.com' => ['password' => 'user123', 'pin' => '5678', 'name' => 'Portal User', 'role' => 'User'],
            'demo@invoiceportal.com' => ['password' => 'demo123', 'pin' => '9999', 'name' => 'Demo User', 'role' => 'Demo']
        ];

        $email = $request->input('email');
        $password = $request->input('password');
        $pin = $request->input('pin');

        if (isset($credentials[$email])) {
            $user = $credentials[$email];
            if ($user['password'] === $password && (!$pin || $user['pin'] === $pin)) {
                session([
                    'admin_logged_in' => true,
                    'admin_user' => [
                        'email' => $email,
                        'name' => $user['name'],
                        'role' => $user['role']
                    ]
                ]);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withErrors(['Invalid credentials']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login');
    }
}
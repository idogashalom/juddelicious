<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Show admin login form
     */
    public function loginForm()
    {
        // Redirect if already logged in as admin
        if (session()->has('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    /**
     * Handle static admin login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Static Credentials (Requirement)
        $adminEmail = 'admin@juddelicious.com';
        $adminPassword = 'admin12345';

        if ($request->email === $adminEmail && $request->password === $adminPassword) {
            // Set admin session
            session(['admin_logged_in' => true]);
            session(['admin_email' => $adminEmail]);
            
            // Redirect to admin dashboard
            return redirect()->route('admin.dashboard');
        }

        // Redirect back with error
        return back()->withErrors([
            'email' => 'Invalid admin credentials.',
        ])->onlyInput('email');
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        // Clear admin session
        session()->forget(['admin_logged_in', 'admin_email']);
        
        return redirect()->route('admin.login');
    }
}

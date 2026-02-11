<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $totalOrders = $user->orders()->count();
        $recentOrders = $user->orders()->latest()->take(3)->get();
        return view('dashboard.index', compact('user', 'totalOrders', 'recentOrders'));
    }

    public function orders()
    {
        $orders = auth()->user()->orders()->latest()->get();
        return view('dashboard.orders', compact('orders'));
    }

    public function profile()
    {
        return view('dashboard.profile');
    }

    public function profileUpdate(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|different:current_password',
        ]);

        $user->name = $request->name;

        if ($request->filled('new_password')) {
            if (!\Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'The provided password does not match your current password.']);
            }
            $user->password = \Hash::make($request->new_password);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }
}

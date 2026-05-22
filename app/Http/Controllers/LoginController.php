<?php

namespace App\Http\Controllers;

use App\Models\Administrator;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Operator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Session::get('logged_in')) {
            $role = Session::get('role');

            if ($role === 'customer') {
                return redirect()->route('customer.dashboard');
            }

            if ($role === 'driver') {
                return redirect()->route('driver.dashboard');
            }

            if ($role === 'operator') {
                return redirect()->route('operator.dashboard');
            }

            if ($role === 'administrator') {
                return redirect()->route('admin.dashboard');
            }
        }

        return view('guest.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = $request->email;
        $password = $request->password;

        // Cek di Customer
        $customer = Customer::where('email', $email)->first();

        if ($customer && Hash::check($password, $customer->password)) {
            Session::regenerate();
            Session::put('logged_in', true);
            Session::put('user', $customer);
            Session::put('role', 'customer');

            return redirect()->route('customer.dashboard');
        }

        // Cek di Driver
        $driver = Driver::where('email', $email)->first();

        if ($driver && Hash::check($password, $driver->password)) {
            Session::regenerate();
            Session::put('logged_in', true);
            Session::put('user', $driver);
            Session::put('role', 'driver');

            return redirect()->route('driver.dashboard');
        }

        // Cek di Operator
        $operator = Operator::where('email', $email)->first();

        if ($operator && Hash::check($password, $operator->password)) {
            Session::regenerate();
            Session::put('logged_in', true);
            Session::put('user', $operator);
            Session::put('role', 'operator');

            return redirect()->route('operator.dashboard');
        }

        // Cek di Administrator
        $admin = Administrator::where('email', $email)->first();

        if ($admin && Hash::check($password, $admin->password)) {
            Session::regenerate();
            Session::put('logged_in', true);
            Session::put('user', $admin);
            Session::put('role', 'administrator');

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Email atau password salah');
    }
}
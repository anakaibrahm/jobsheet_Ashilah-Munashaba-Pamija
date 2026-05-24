<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DriverController extends Controller
{
    protected function ensureDriver()
    {
        if (!Session::get('logged_in') || Session::get('role') !== 'driver') {
            return redirect()->route('login')->with('error', 'Akses driver ditolak');
        }

        return null;
    }

    protected function getDriverFromSession(): ?Driver
    {
        $user = Session::get('user');

        if ($user instanceof Driver) {
            return Driver::find($user->id);
        }

        if (is_array($user) && isset($user['id'])) {
            return Driver::find($user['id']);
        }

        if (is_object($user) && isset($user->id)) {
            return Driver::find($user['id']);
        }

        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->ensureDriver()) {
            return $redirect;
        }

        $driver = $this->getDriverFromSession();

        if (!$driver) {
            return redirect()->route('login')->with('error', 'Akses driver ditolak');
        }

        $stats = [
            'dikirim' => Order::where('driver_id', $driver->id)
                ->where('status', 'Dikirim')
                ->count(),

            'selesai' => Order::where('driver_id', $driver->id)
                ->where('status', 'Selesai')
                ->count(),
        ];

        $orders = Order::with(['customer', 'phone'])
            ->where('driver_id', $driver->id)
            ->where('status', 'Dikirim')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('driver.dashboard', compact('stats', 'orders'));
    }

    public function orders()
    {
        if ($redirect = $this->ensureDriver()) {
            return $redirect;
        }

        $driver = $this->getDriverFromSession();

        if (!$driver) {
            return redirect()->route('login')->with('error', 'Akses driver ditolak');
        }

        $dikirimOrders = Order::with(['customer', 'phone'])
            ->where('driver_id', $driver->id)
            ->where('status', 'Dikirim')
            ->orderBy('created_at', 'desc')
            ->get();

        $selesaiOrders = Order::with(['customer', 'phone'])
            ->where('driver_id', $driver->id)
            ->where('status', 'Selesai')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('driver.order', compact('dikirimOrders', 'selesaiOrders'));
    }

    public function completeOrder(Request $request, $id)
    {
        if ($redirect = $this->ensureDriver()) {
            return $redirect;
        }

        $driver = $this->getDriverFromSession();

        if (!$driver) {
            return redirect()->route('login')->with('error', 'Akses driver ditolak');
        }

        $order = Order::findOrFail($id);

        if ($order->driver_id !== $driver->id) {
            return back()->with('error', 'Anda tidak dapat mengubah pesanan ini.');
        }

        if ($order->status !== 'Dikirim') {
            return back()->with('error', 'Hanya pesanan dengan status Dikirim yang dapat dikonfirmasi.');
        }

        $order->status = 'Selesai';

        $order->save();

        return back()->with('success', 'Pesanan berhasil dikonfirmasi selesai.');
    }
}
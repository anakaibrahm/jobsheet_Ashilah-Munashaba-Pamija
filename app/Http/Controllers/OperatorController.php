<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class OperatorController extends Controller
{
    protected function ensureOperator()
    {
        if (!Session::get('logged_in') || Session::get('role') !== 'operator') {
            return redirect()->route('login')->with('error', 'Akses operator ditolak');
        }

        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->ensureOperator()) {
            return $redirect;
        }

        $stats = [
            'drivers' => Driver::count(),
            'diproses' => Order::whereIn('status', ['Menunggu persetujuan operator', 'Diproses'])->count(),
            'dikirim' => Order::where('status', 'Dikirim')->count(),
            'selesai' => Order::where('status', 'Selesai')->count(),
        ];

        return view('operator.dashboard', compact('stats'));
    }

    public function orders()
    {
        if ($redirect = $this->ensureOperator()) {
            return $redirect;
        }

        $orders = Order::with(['customer', 'phone', 'driver'])
            ->whereIn('status', ['Menunggu persetujuan operator', 'Diproses', 'Dikirim', 'Selesai'])
            ->orderBy('created_at', 'desc')
            ->get();

        $drivers = Driver::orderBy('nama')->get();

        return view('operator.order', compact('orders', 'drivers'));
    }

    public function updateOrder(Request $request, $id)
    {
        if ($redirect = $this->ensureOperator()) {
            return $redirect;
        }

        $order = Order::findOrFail($id);

        if ($order->status === 'Selesai') {
            return back()->with('error', 'Pesanan selesai tidak dapat diubah');
        }

        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'status' => 'required|string',
        ]);

        $driver = Driver::findOrFail($request->input('driver_id'));

        $order->driver_id = $driver->id;

        if (in_array($order->status, ['Menunggu persetujuan operator', 'Diproses'], true)) {
            $status = $request->input('status');

            if (!in_array($status, ['Dikirim', 'Ditolak'], true)) {
                return back()->with('error', 'Status tidak valid untuk pesanan ini');
            }

            $order->status = $status;
        }

        if ($order->status === 'Dikirim') {
            $order->status = 'Dikirim';
        }

        $order->save();

        return back()->with('success', 'Informasi pesanan berhasil diperbarui');
    }
}
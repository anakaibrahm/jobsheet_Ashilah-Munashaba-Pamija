<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Driver;
use App\Models\Operator;
use App\Models\Order;
use App\Models\Phone;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CustomerController extends Controller
{
    protected function ensureCustomer()
    {
        if (!Session::get('logged_in') || Session::get('role') !== 'customer') {

            return redirect()
                ->route('login')
                ->with('error', 'Akses customer ditolak');

        }

        return null;
    }

    protected function getCustomerFromSession(): ?Customer
    {
        $user = Session::get('user');

        if ($user instanceof Customer) {

            return Customer::find($user->id);

        }

        if (is_array($user) && isset($user['id'])) {

            return Customer::find($user['id']);

        }

        if (is_object($user) && isset($user->id)) {

            return Customer::find($user->id);

        }

        return null;
    }

    protected function calculateDiscount(Customer $customer): int
    {
        if (!$customer->created_at || !$customer->orders()->exists()) {

            return 0;

        }

        $years = $customer->created_at->diffInYears(Carbon::now());

        if ($years < 1) {

            return 0;

        }

        return $years * 5;
    }

    public function dashboard(Request $request)
    {
        if ($redirect = $this->ensureCustomer()) {

            return $redirect;

        }

        $customer = $this->getCustomerFromSession();

        if (!$customer) {

            return redirect()
                ->route('login')
                ->with('error', 'Akses customer ditolak');

        }

        $latestPhones = Phone::orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        $ongoingOrders = Order::with([
                'phone',
                'operator',
                'driver'
            ])
            ->where('customer_id', $customer->id)
            ->whereIn('status', [
                'Menunggu persetujuan operator',
                'Diproses',
                'Dikirim'
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        $discountPercentage = $this->calculateDiscount($customer);

        return view('customer.dashboard', compact(
            'latestPhones',
            'ongoingOrders',
            'discountPercentage'
        ));
    }

    public function katalog(Request $request)
    {
        if ($redirect = $this->ensureCustomer()) {

            return $redirect;

        }

        $query = Phone::query();

        if ($request->filled('search')) {

            $query->where(function ($subQuery) use ($request) {

                $subQuery->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('brand', 'like', '%' . $request->search . '%')
                    ->orWhere('cpu', 'like', '%' . $request->search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $request->search . '%');

            });

        }

        if ($request->filled('ram')) {

            $query->where('ram', $request->ram);

        }

        if ($request->filled('rom')) {

            $query->where('rom', $request->rom);

        }

        if ($request->filled('baterai')) {

            $battery = (int) $request->baterai;

            if ($battery === 3000) {

                $query->whereBetween('baterai', [3000, 4000]);

            } elseif ($battery === 4000) {

                $query->whereBetween('baterai', [4000, 5000]);

            } elseif ($battery === 5000) {

                $query->where('baterai', '>=', 5000);

            }

        }

        if ($request->filled('price_range')) {

            $range = $request->price_range;

            switch ($range) {

                case '1-2':

                    $query->whereBetween('harga', [1000000, 2000000]);

                    break;

                case '2-3':

                    $query->whereBetween('harga', [2000000, 3000000]);

                    break;

                case '3-4':

                    $query->whereBetween('harga', [3000000, 4000000]);

                    break;

                case '4-5':

                    $query->whereBetween('harga', [4000000, 5000000]);

                    break;

                case 'above-5':

                    $query->where('harga', '>', 5000000);

                    break;

            }

        }

        if ($request->filled('os')) {

            $query->where('os', $request->os);

        }

        if ($request->filled('tahun')) {

            $query->where('tahun', $request->tahun);

        }

        $phones = $query->orderBy('created_at', 'desc')->get();

        return view('customer.katalog', compact('phones'));
    }

    public function order(Request $request)
    {
        if ($redirect = $this->ensureCustomer()) {

            return $redirect;

        }

        $customer = $this->getCustomerFromSession();

        if (!$customer) {

            return redirect()
                ->route('login')
                ->with('error', 'Akses customer ditolak');

        }

        $orders = Order::with([
                'phone',
                'operator',
                'driver'
            ])
            ->where('customer_id', $customer->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.order', compact('orders'));
    }

    public function storeOrder(Request $request)
    {
        if ($redirect = $this->ensureCustomer()) {

            return $redirect;

        }

        $customer = $this->getCustomerFromSession();

        if (!$customer) {

            return redirect()
                ->route('login')
                ->with('error', 'Akses customer ditolak');

        }

        $validated = $request->validate([
            'phone_id' => 'required|exists:phones,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $phone = Phone::findOrFail($validated['phone_id']);

        if ($validated['jumlah'] > $phone->stok) {

            return back()->with(
                'error',
                'Jumlah melebihi stok yang tersedia.'
            );

        }

        $operator = Operator::inRandomOrder()->first();

        $discountPercentage = $this->calculateDiscount($customer);

        $harga = $phone->harga;

        $subtotal = $harga * $validated['jumlah'];

        $diskon = (int) floor(
            $subtotal * ($discountPercentage / 100)
        );

        $totalHarga = $subtotal - $diskon;

        $phone->decrement('stok', $validated['jumlah']);

        Order::create([
            'customer_id' => $customer->id,
            'operator_id' => $operator?->id,
            'driver_id' => null,
            'phone_id' => $phone->id,
            'jumlah' => $validated['jumlah'],
            'harga' => $harga,
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total_harga' => $totalHarga,
            'status' => 'Menunggu persetujuan operator',
        ]);

        return redirect()
            ->route('customer.order')
            ->with(
                'success',
                'Pesanan berhasil dibuat, menunggu persetujuan operator.'
            );
    }
}
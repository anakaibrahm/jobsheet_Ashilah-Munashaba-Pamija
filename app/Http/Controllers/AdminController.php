<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Driver;
use App\Models\Operator;
use App\Models\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    protected function ensureAdmin()
    {
        if (!Session::get('logged_in') || Session::get('role') !== 'administrator') {
            return redirect()->route('login')->with('error', 'Akses admin ditolak');
        }

        return null;
    }

    protected array $userTypes = [
        'customer' => 'Customer',
        'driver' => 'Driver',
        'operator' => 'Operator',
    ];

    protected function getUserModel(string $type)
    {
        return match ($type) {
            'driver' => Driver::class,
            'operator' => Operator::class,
            default => Customer::class,
        };
    }

    protected function normalizeUserType(?string $type): string
    {
        if (!array_key_exists($type, $this->userTypes)) {
            return 'customer';
        }

        return $type;
    }

    public function dashboard()
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $stats = [
            'phones' => Phone::count(),
            'customers' => Customer::count(),
            'drivers' => Driver::count(),
            'operators' => Operator::count(),
        ];

        $latestUsers = Customer::orderBy('created_at', 'desc')->limit(5)->get();

        $chartLabels = Phone::query()->limit(6)->pluck('nama')->toArray();

        $chartValues = Phone::query()->limit(6)->pluck('stok')->toArray();

        return view('admin.dashboard', compact(
            'stats',
            'latestUsers',
            'chartLabels',
            'chartValues'
        ));
    }

    public function handphoneIndex(Request $request)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $query = Phone::query();

        if ($request->filled('q')) {
            $query->where('nama', 'like', '%' . $request->q . '%');
        }

        $phones = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.handphone.index', [
            'phones' => $phones,
            'q' => $request->q,
        ]);
    }

    public function handphoneCreate()
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        return view('admin.handphone.create');
    }

    public function handphoneStore(Request $request)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'cpu' => 'required|string|max:255',
            'ram' => 'required|string|max:255',
            'rom' => 'required|string|max:255',
            'baterai' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'os' => 'required|in:Android,iOS',
            'tahun' => 'required|digits:4',
            'deskripsi' => 'required|string',
        ]);

        Phone::create($validated);

        return redirect()->route('admin.handphone.index')
            ->with('success', 'Handphone berhasil ditambahkan');
    }

    public function handphoneEdit($id)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $phone = Phone::findOrFail($id);

        return view('admin.handphone.edit', compact('phone'));
    }

    public function handphoneUpdate(Request $request, $id)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $phone = Phone::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'cpu' => 'required|string|max:255',
            'ram' => 'required|string|max:255',
            'rom' => 'required|string|max:255',
            'baterai' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'os' => 'required|in:Android,iOS',
            'tahun' => 'required|digits:4',
            'deskripsi' => 'required|string',
        ]);

        $phone->update($validated);

        return redirect()->route('admin.handphone.index')
            ->with('success', 'Handphone berhasil diperbarui');
    }

    public function handphoneDestroy($id)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $phone = Phone::findOrFail($id);

        $phone->delete();

        return back()->with('success', 'Handphone berhasil dihapus');
    }

    public function userIndex(Request $request)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $type = $this->normalizeUserType($request->query('type', 'customer'));

        $model = $this->getUserModel($type);

        $query = $model::query();

        if ($request->filled('q')) {
            $query->where(function ($sub) use ($request) {
                $sub->where('nama', 'like', '%' . $request->q . '%')
                    ->orWhere('email', 'like', '%' . $request->q . '%')
                    ->orWhere('no_hp', 'like', '%' . $request->q . '%');
            });
        }

        $users = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.user.index', [
            'users' => $users,
            'q' => $request->q,
            'type' => $type,
            'types' => $this->userTypes,
        ]);
    }

    public function userCreate(Request $request)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $type = $this->normalizeUserType($request->query('type', 'customer'));

        return view('admin.user.create', [
            'type' => $type,
            'types' => $this->userTypes,
        ]);
    }

    public function userStore(Request $request)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $type = $this->normalizeUserType($request->input('type', 'customer'));

        $model = $this->getUserModel($type);

        $rules = [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:' . (new $model)->getTable() . ',email',
            'password' => 'required|string|min:6',
            'no_hp' => 'nullable|string|max:20',
        ];

        if ($type === 'driver') {
            $rules['plat_kendaraan'] = 'required|string|max:255';
            $rules['jenis_kendaraan'] = 'required|string|max:255';
        }

        if ($type === 'operator') {
            $rules['shift_kerja'] = 'required|string|max:255';
        }

        if ($type === 'customer') {
            $rules['jenis_kelamin'] = 'nullable|string|max:20';
        }

        $validated = $request->validate($rules);

        $validated['password'] = Hash::make($validated['password']);

        $model::create($validated);

        return redirect()->route('admin.user.index', ['type' => $type])
            ->with('success', ucfirst($type) . ' berhasil ditambahkan');
    }

    public function userEdit(Request $request, $id)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $type = $this->normalizeUserType($request->query('type', 'customer'));

        $model = $this->getUserModel($type);

        $user = $model::findOrFail($id);

        return view('admin.user.edit', [
            'user' => $user,
            'type' => $type,
            'types' => $this->userTypes,
        ]);
    }

    public function userUpdate(Request $request, $id)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $type = $this->normalizeUserType($request->input('type', 'customer'));

        $model = $this->getUserModel($type);

        $user = $model::findOrFail($id);

        $rules = [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:' . $user->getTable() . ',email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'no_hp' => 'nullable|string|max:20',
        ];

        if ($type === 'driver') {
            $rules['plat_kendaraan'] = 'required|string|max:255';
            $rules['jenis_kendaraan'] = 'required|string|max:255';
        }

        if ($type === 'operator') {
            $rules['shift_kerja'] = 'required|string|max:255';
        }

        if ($type === 'customer') {
            $rules['jenis_kelamin'] = 'nullable|string|max:20';
        }

        $validated = $request->validate($rules);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.user.index', ['type' => $type])
            ->with('success', ucfirst($type) . ' berhasil diperbarui');
    }

    public function userDestroy(Request $request, $id)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $type = $this->normalizeUserType($request->input('type', 'customer'));

        $model = $this->getUserModel($type);

        $user = $model::findOrFail($id);

        $user->delete();

        return back()->with('success', ucfirst($type) . ' berhasil dihapus');
    }
}
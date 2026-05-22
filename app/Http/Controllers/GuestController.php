<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phone;

class GuestController extends Controller
{
    // Halaman Beranda
    public function beranda()
    {
        // Ambil 4 HP terbaru
        $phones = Phone::latest()->take(4)->get();

        return view('guest.beranda', compact('phones'));
    }

    // Halaman Katalog
    public function katalog(Request $request)
    {
        $query = Phone::query();

        // Search nama HP
        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // Filter OS
        if ($request->os) {
            $query->where('os', $request->os);
        }

        // Filter RAM
        if ($request->ram) {
            $query->where('ram', $request->ram);
        }

        // Filter ROM
        if ($request->rom) {
            $query->where('rom', $request->rom);
        }

        // Filter Harga
        if ($request->harga == 'termurah') {
            $query->orderBy('harga', 'asc');
        }

        if ($request->harga == 'tertinggi') {
            $query->orderBy('harga', 'desc');
        }

        $phones = $query->get();

        return view('guest.katalog', compact('phones'));
    }

    // Halaman Tentang
    public function tentang()
    {
        return view('guest.tentang');
    }
}
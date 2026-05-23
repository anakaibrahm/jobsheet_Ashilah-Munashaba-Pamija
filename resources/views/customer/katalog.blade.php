@extends('layouts.customer.layout')

@section('title', 'Katalog Handphone')

@section('content')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">

    <div>

        <h4 class="mb-1">Katalog Handphone</h4>

        <p class="text-muted mb-0">
            Cari dan filter handphone berdasarkan RAM, ROM, atau spesifikasi lain.
        </p>

    </div>

    <form class="row g-2" method="GET" action="/customer/katalog">

        <div class="col-12 col-sm-4">

            <input
                type="search"
                name="search"
                class="form-control"
                placeholder="Cari handphone..."
                value="{{ request('search') }}"
            >

        </div>

        <div class="col-6 col-sm-2">

            <select name="ram" class="form-select">

                <option value="">Semua RAM</option>

                <option value="4GB" {{ request('ram') == '4GB' ? 'selected' : '' }}>
                    4GB
                </option>

                <option value="6GB" {{ request('ram') == '6GB' ? 'selected' : '' }}>
                    6GB
                </option>

                <option value="8GB" {{ request('ram') == '8GB' ? 'selected' : '' }}>
                    8GB
                </option>

                <option value="12GB" {{ request('ram') == '12GB' ? 'selected' : '' }}>
                    12GB
                </option>

            </select>

        </div>

        <div class="col-6 col-sm-2">

            <select name="rom" class="form-select">

                <option value="">Semua ROM</option>

                <option value="64GB" {{ request('rom') == '64GB' ? 'selected' : '' }}>
                    64GB
                </option>

                <option value="128GB" {{ request('rom') == '128GB' ? 'selected' : '' }}>
                    128GB
                </option>

                <option value="256GB" {{ request('rom') == '256GB' ? 'selected' : '' }}>
                    256GB
                </option>

                <option value="512GB" {{ request('rom') == '512GB' ? 'selected' : '' }}>
                    512GB
                </option>

            </select>

        </div>

        <div class="col-6 col-sm-2">

            <select name="baterai" class="form-select">

                <option value="">Semua Baterai</option>

                <option value="3000" {{ request('baterai') == '3000' ? 'selected' : '' }}>
                    3000-4000 mAh
                </option>

                <option value="4000" {{ request('baterai') == '4000' ? 'selected' : '' }}>
                    4000-5000 mAh
                </option>

                <option value="5000" {{ request('baterai') == '5000' ? 'selected' : '' }}>
                    &gt; 5000 mAh
                </option>

            </select>

        </div>

        <div class="col-6 col-sm-2">

            <select name="price_range" class="form-select">

                <option value="">Semua Harga</option>

                <option value="1-2" {{ request('price_range') == '1-2' ? 'selected' : '' }}>
                    1-2 Juta
                </option>

                <option value="2-3" {{ request('price_range') == '2-3' ? 'selected' : '' }}>
                    2-3 Juta
                </option>

                <option value="3-4" {{ request('price_range') == '3-4' ? 'selected' : '' }}>
                    3-4 Juta
                </option>

                <option value="4-5" {{ request('price_range') == '4-5' ? 'selected' : '' }}>
                    4-5 Juta
                </option>

                <option value="above-5" {{ request('price_range') == 'above-5' ? 'selected' : '' }}>
                    &gt; 5 Juta
                </option>

            </select>

        </div>

        <div class="col-6 col-sm-2">

            <select name="os" class="form-select">

                <option value="">Semua OS</option>

                <option value="Android" {{ request('os') == 'Android' ? 'selected' : '' }}>
                    Android
                </option>

                <option value="iOS" {{ request('os') == 'iOS' ? 'selected' : '' }}>
                    iOS
                </option>

            </select>

        </div>

        <div class="col-6 col-sm-2">

            <select name="tahun" class="form-select">

                <option value="">Semua Tahun</option>

                <option value="2021" {{ request('tahun') == '2021' ? 'selected' : '' }}>
                    2021
                </option>

                <option value="2022" {{ request('tahun') == '2022' ? 'selected' : '' }}>
                    2022
                </option>

                <option value="2023" {{ request('tahun') == '2023' ? 'selected' : '' }}>
                    2023
                </option>

                <option value="2024" {{ request('tahun') == '2024' ? 'selected' : '' }}>
                    2024
                </option>

                <option value="2025" {{ request('tahun') == '2025' ? 'selected' : '' }}>
                    2025
                </option>

                <option value="2026" {{ request('tahun') == '2026' ? 'selected' : '' }}>
                    2026
                </option>

            </select>

        </div>

        <div class="col-6 col-sm-2">

            <button type="submit" class="btn btn-primary w-100">
                Terapkan
            </button>

        </div>

        <div class="col-6 col-sm-2">

            <a href="/customer/katalog" class="btn btn-secondary w-100">
                Reset
            </a>

        </div>

    </form>

</div>

@if(!empty($phones) && count($phones))

    <div class="row g-4">

        @foreach($phones as $phone)

            <div class="col-md-6 col-xl-4">

                <div class="card h-100">

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title">
                            {{ $phone->nama ?? $phone['nama'] ?? 'Nama Handphone' }}
                        </h5>

                        <p class="mb-2">
                            RAM:
                            {{ $phone->ram ?? $phone['ram'] ?? 'N/A' }}
                            ·
                            ROM:
                            {{ $phone->rom ?? $phone['rom'] ?? 'N/A' }}
                        </p>

                        <p class="mb-2">
                            Harga:
                            Rp {{ number_format($phone->harga ?? $phone['harga'] ?? 0, 0, ',', '.') }}
                        </p>

                        <p class="mb-3">
                            Stok:
                            <strong>
                                {{ $phone->stok ?? $phone['stok'] ?? 0 }}
                            </strong>
                        </p>

                        <div class="mt-auto d-flex gap-2 flex-wrap">

                            <button
                                class="btn btn-outline-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#detailPhone{{ $loop->index }}"
                            >
                                Lihat detail
                            </button>

                            <button
                                class="btn btn-primary btn-sm {{ ($phone->stok ?? $phone['stok'] ?? 0) <= 0 ? 'disabled' : '' }}"
                                data-bs-toggle="modal"
                                data-bs-target="#orderPhone{{ $loop->index }}"
                            >
                                Pesan
                            </button>

                        </div>

                    </div>

                </div>

            </div>

            <div
                class="modal fade"
                id="detailPhone{{ $loop->index }}"
                tabindex="-1"
                aria-labelledby="detailPhoneLabel{{ $loop->index }}"
                aria-hidden="true"
            >

                <div class="modal-dialog modal-lg modal-dialog-centered">

                    <div class="modal-content">

                        <div class="modal-header">

                            <h5
                                class="modal-title"
                                id="detailPhoneLabel{{ $loop->index }}"
                            >
                                Detail {{ $phone->nama ?? $phone['nama'] ?? 'Handphone' }}
                            </h5>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                            ></button>

                        </div>

                        <div class="modal-body">

                            <dl class="row">

                                <dt class="col-sm-4">Nama</dt>

                                <dd class="col-sm-8">
                                    {{ $phone->nama ?? $phone['nama'] ?? '-' }}
                                </dd>

                                <dt class="col-sm-4">Brand</dt>

                                <dd class="col-sm-8">
                                    {{ $phone->brand ?? $phone['brand'] ?? '-' }}
                                </dd>

                                <dt class="col-sm-4">RAM</dt>

                                <dd class="col-sm-8">
                                    {{ $phone->ram ?? $phone['ram'] ?? '-' }}
                                </dd>

                                <dt class="col-sm-4">ROM</dt>

                                <dd class="col-sm-8">
                                    {{ $phone->rom ?? $phone['rom'] ?? '-' }}
                                </dd>

                                <dt class="col-sm-4">Harga</dt>

                                <dd class="col-sm-8">
                                    Rp {{ number_format($phone->harga ?? $phone['harga'] ?? 0, 0, ',', '.') }}
                                </dd>

                                <dt class="col-sm-4">Stok</dt>

                                <dd class="col-sm-8">
                                    {{ $phone->stok ?? $phone['stok'] ?? 0 }}
                                </dd>

                                <dt class="col-sm-4">Keterangan</dt>

                                <dd class="col-sm-8">
                                    {{ $phone->keterangan ?? $phone['keterangan'] ?? 'Informasi detail belum tersedia.' }}
                                </dd>

                            </dl>

                        </div>

                        <div class="modal-footer">

                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal"
                            >
                                Tutup
                            </button>

                            <button
                                type="button"
                                class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#orderPhone{{ $loop->index }}"
                                data-bs-dismiss="modal"
                                {{ ($phone->stok ?? $phone['stok'] ?? 0) <= 0 ? 'disabled' : '' }}
                            >
                                Pesan Sekarang
                            </button>

                        </div>

                    </div>

                </div>

            </div>

            <div
                class="modal fade"
                id="orderPhone{{ $loop->index }}"
                tabindex="-1"
                aria-labelledby="orderPhoneLabel{{ $loop->index }}"
                aria-hidden="true"
            >

                <div class="modal-dialog modal-dialog-centered">

                    <div class="modal-content">

                        <form method="POST" action="/customer/order">

                            @csrf

                            <input
                                type="hidden"
                                name="phone_id"
                                value="{{ $phone->id ?? $phone['id'] ?? '' }}"
                            >

                            <div class="modal-header">

                                <h5
                                    class="modal-title"
                                    id="orderPhoneLabel{{ $loop->index }}"
                                >
                                    Pesan {{ $phone->nama ?? $phone['nama'] ?? 'Handphone' }}
                                </h5>

                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"
                                ></button>

                            </div>

                            <div class="modal-body">

                                <p class="mb-3">
                                    Stok saat ini:
                                    <strong>
                                        {{ $phone->stok ?? $phone['stok'] ?? 0 }}
                                    </strong>
                                </p>

                                <div class="mb-3">

                                    <label
                                        for="jumlah{{ $loop->index }}"
                                        class="form-label"
                                    >
                                        Jumlah
                                    </label>

                                    <input
                                        type="number"
                                        id="jumlah{{ $loop->index }}"
                                        name="jumlah"
                                        min="1"
                                        max="{{ $phone->stok ?? $phone['stok'] ?? 0 }}"
                                        value="1"
                                        class="form-control jumlah-input"
                                        data-phone-price="{{ $phone->harga ?? $phone['harga'] ?? 0 }}"
                                        data-loop="{{ $loop->index }}"
                                        {{ ($phone->stok ?? $phone['stok'] ?? 0) <= 0 ? 'disabled' : '' }}
                                    >

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Harga Satuan
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="hargaSatuan{{ $loop->index }}"
                                        value="Rp {{ number_format($phone->harga ?? $phone['harga'] ?? 0, 0, ',', '.') }}"
                                        disabled
                                    >

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Subtotal
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="subtotal{{ $loop->index }}"
                                        value="Rp {{ number_format($phone->harga ?? $phone['harga'] ?? 0, 0, ',', '.') }}"
                                        disabled
                                    >

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Diskon
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="diskon{{ $loop->index }}"
                                        value="Rp 0"
                                        disabled
                                    >

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Total Harga
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="totalHarga{{ $loop->index }}"
                                        value="Rp {{ number_format($phone->harga ?? $phone['harga'] ?? 0, 0, ',', '.') }}"
                                        disabled
                                    >

                                </div>

                            </div>

                            <div class="modal-footer">

                                <button
                                    type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal"
                                >
                                    Tutup
                                </button>

                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                    {{ ($phone->stok ?? $phone['stok'] ?? 0) <= 0 ? 'disabled' : '' }}
                                >
                                    Pesan sekarang
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="alert alert-secondary">
        Tidak ada handphone yang sesuai kriteria.
    </div>

@endif

<script>

document.querySelectorAll('.jumlah-input').forEach(input => {

    input.addEventListener('change', function() {
        updatePrice(this);
    });

    input.addEventListener('input', function() {
        updatePrice(this);
    });

});

function updatePrice(element)
{
    const jumlah = parseInt(element.value) || 1;

    const hargaSatuan = parseInt(element.dataset.phonePrice);

    const loopIndex = element.dataset.loop;

    const subtotal = hargaSatuan * jumlah;

    const diskon = 0;

    const totalHarga = subtotal - diskon;

    document.getElementById(`subtotal${loopIndex}`).value =
        'Rp ' + subtotal.toLocaleString('id-ID');

    document.getElementById(`diskon${loopIndex}`).value =
        'Rp ' + diskon.toLocaleString('id-ID');

    document.getElementById(`totalHarga${loopIndex}`).value =
        'Rp ' + totalHarga.toLocaleString('id-ID');
}

</script>

@endsection
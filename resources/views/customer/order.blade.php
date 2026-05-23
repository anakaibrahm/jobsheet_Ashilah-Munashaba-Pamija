@extends('layouts.customer.layout')

@section('title', 'Order Saya')

@section('content')

@php

$ordersCollection = collect($orders ?? []);

$diproses = $ordersCollection->whereIn('status', [
    'Menunggu persetujuan operator',
    'Diproses'
]);

$dikirim = $ordersCollection->where('status', 'Dikirim');

$selesai = $ordersCollection->where('status', 'Selesai');

@endphp

<div class="mb-4">

    <h4>Order Saya</h4>

    <p class="text-muted mb-0">
        Lihat status pesanan kamu dalam tiga kategori:
        diproses, dikirim, dan selesai.
    </p>

</div>

<ul class="nav nav-tabs mb-3" role="tablist">

    <li class="nav-item" role="presentation">

        <button
            class="nav-link active"
            id="diproses-tab"
            data-bs-toggle="tab"
            data-bs-target="#diproses"
            type="button"
            role="tab"
            aria-controls="diproses"
            aria-selected="true"
        >
            Diproses
        </button>

    </li>

    <li class="nav-item" role="presentation">

        <button
            class="nav-link"
            id="dikirim-tab"
            data-bs-toggle="tab"
            data-bs-target="#dikirim"
            type="button"
            role="tab"
            aria-controls="dikirim"
            aria-selected="false"
        >
            Dikirim
        </button>

    </li>

    <li class="nav-item" role="presentation">

        <button
            class="nav-link"
            id="selesai-tab"
            data-bs-toggle="tab"
            data-bs-target="#selesai"
            type="button"
            role="tab"
            aria-controls="selesai"
            aria-selected="false"
        >
            Selesai
        </button>

    </li>

</ul>

<div class="tab-content">

    <div
        class="tab-pane fade show active"
        id="diproses"
        role="tabpanel"
        aria-labelledby="diproses-tab"
    >

        @if($diproses->count())

            @foreach($diproses as $order)

                <div class="card mb-3">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-start mb-2">

                            <div>

                                <h5 class="card-title mb-1">
                                    {{ $order->phone->nama ?? $order['phone']['nama'] ?? 'Handphone' }}
                                </h5>

                                <p class="text-muted mb-1">
                                    Status:
                                    {{ $order->status ?? 'Diproses' }}
                                </p>

                            </div>

                            <span class="badge bg-warning text-dark">
                                Diproses
                            </span>

                        </div>

                        <p class="mb-1">
                            Jumlah:
                            {{ $order->jumlah ?? $order['jumlah'] ?? 1 }}
                        </p>

                        <p class="mb-1">
                            Total Harga:
                            Rp {{ number_format($order->total_harga ?? $order['total_harga'] ?? 0, 0, ',', '.') }}
                        </p>

                        @if(!empty($order->operator) || !empty($order['operator']))

                            <div class="mt-3 border-top pt-3">

                                <h6>Informasi Operator</h6>

                                <p class="mb-1">
                                    Nama:
                                    {{ $order->operator->nama ?? $order['operator']['nama'] ?? 'Operator belum ditentukan' }}
                                </p>

                                <p class="mb-0 text-muted">
                                    No HP:
                                    {{ $order->operator->no_hp ?? $order['operator']['no_hp'] ?? '-' }}
                                </p>

                            </div>

                        @endif

                        @if(!empty($order->driver) || !empty($order['driver']))

                            <div class="mt-3 border-top pt-3">

                                <h6>Informasi Driver</h6>

                                <p class="mb-1">
                                    Nama:
                                    {{ $order->driver->nama ?? $order['driver']['nama'] ?? 'Driver belum ditentukan' }}
                                </p>

                                <p class="mb-1 text-muted">
                                    No HP:
                                    {{ $order->driver->no_hp ?? $order['driver']['no_hp'] ?? '-' }}
                                </p>

                                <p class="mb-1 text-muted">
                                    Plat:
                                    {{ $order->driver->plat_kendaraan ?? $order['driver']['plat_kendaraan'] ?? '-' }}
                                </p>

                                <p class="mb-0 text-muted">
                                    Jenis Kendaraan:
                                    {{ $order->driver->jenis_kendaraan ?? $order['driver']['jenis_kendaraan'] ?? '-' }}
                                </p>

                            </div>

                        @endif

                    </div>

                </div>

            @endforeach

        @else

            <div class="alert alert-secondary">
                Belum ada pesanan yang sedang diproses.
            </div>

        @endif

    </div>

    <div
        class="tab-pane fade"
        id="dikirim"
        role="tabpanel"
        aria-labelledby="dikirim-tab"
    >

        @if($dikirim->count())

            @foreach($dikirim as $order)

                <div class="card mb-3">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-start mb-2">

                            <div>

                                <h5 class="card-title mb-1">
                                    {{ $order->phone->nama ?? $order['phone']['nama'] ?? 'Handphone' }}
                                </h5>

                                <p class="text-muted mb-1">
                                    Status:
                                    {{ $order->status ?? 'Dikirim' }}
                                </p>

                            </div>

                            <span class="badge bg-info text-dark">
                                Dikirim
                            </span>

                        </div>

                        <p class="mb-1">
                            Jumlah:
                            {{ $order->jumlah ?? $order['jumlah'] ?? 1 }}
                        </p>

                        <p class="mb-1">
                            Total Harga:
                            Rp {{ number_format($order->total_harga ?? $order['total_harga'] ?? 0, 0, ',', '.') }}
                        </p>

                        @if(!empty($order->operator) || !empty($order['operator']))

                            <div class="mt-3 border-top pt-3">

                                <h6>Informasi Operator</h6>

                                <p class="mb-1">
                                    Nama:
                                    {{ $order->operator->nama ?? $order['operator']['nama'] ?? 'Operator belum ditentukan' }}
                                </p>

                                <p class="mb-0 text-muted">
                                    No HP:
                                    {{ $order->operator->no_hp ?? $order['operator']['no_hp'] ?? '-' }}
                                </p>

                            </div>

                        @endif

                        @if(!empty($order->driver) || !empty($order['driver']))

                            <div class="mt-3 border-top pt-3">

                                <h6>Informasi Driver</h6>

                                <p class="mb-1">
                                    Nama:
                                    {{ $order->driver->nama ?? $order['driver']['nama'] ?? 'Driver belum ditentukan' }}
                                </p>

                                <p class="mb-1 text-muted">
                                    No HP:
                                    {{ $order->driver->no_hp ?? $order['driver']['no_hp'] ?? '-' }}
                                </p>

                                <p class="mb-1 text-muted">
                                    Plat:
                                    {{ $order->driver->plat_kendaraan ?? $order['driver']['plat_kendaraan'] ?? '-' }}
                                </p>

                                <p class="mb-0 text-muted">
                                    Jenis Kendaraan:
                                    {{ $order->driver->jenis_kendaraan ?? $order['driver']['jenis_kendaraan'] ?? '-' }}
                                </p>

                            </div>

                        @endif

                    </div>

                </div>

            @endforeach

        @else

            <div class="alert alert-secondary">
                Belum ada pesanan yang dikirim.
            </div>

        @endif

    </div>

    <div
        class="tab-pane fade"
        id="selesai"
        role="tabpanel"
        aria-labelledby="selesai-tab"
    >

        @if($selesai->count())

            @foreach($selesai as $order)

                <div class="card mb-3">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-start mb-2">

                            <div>

                                <h5 class="card-title mb-1">
                                    {{ $order->phone->nama ?? $order['phone']['nama'] ?? 'Handphone' }}
                                </h5>

                                <p class="text-muted mb-1">
                                    Status:
                                    {{ $order->status ?? 'Selesai' }}
                                </p>

                            </div>

                            <span class="badge bg-success">
                                Selesai
                            </span>

                        </div>

                        <p class="mb-1">
                            Jumlah:
                            {{ $order->jumlah ?? $order['jumlah'] ?? 1 }}
                        </p>

                        <p class="mb-1">
                            Total Harga:
                            Rp {{ number_format($order->total_harga ?? $order['total_harga'] ?? 0, 0, ',', '.') }}
                        </p>

                    </div>

                </div>

            @endforeach

        @else

            <div class="alert alert-secondary">
                Belum ada pesanan yang selesai.
            </div>

        @endif

    </div>

</div>

@endsection
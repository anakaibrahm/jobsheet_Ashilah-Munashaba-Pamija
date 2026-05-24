@extends('layouts.operator.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Manajemen Pesanan</h4>
        <p class="text-muted mb-0">
            Lihat pesanan masuk dan kelola proses pengiriman.
        </p>
    </div>
</div>

{{-- Alert Success --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Alert Error --}}
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@php
    $diprosesOrders = $orders->whereIn('status', [
        'Menunggu persetujuan operator',
        'Diproses'
    ]);

    $dikirimOrders = $orders->where('status', 'Dikirim');

    $selesaiOrders = $orders->where('status', 'Selesai');
@endphp

{{-- Tabs --}}
<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation">
        <button
            class="nav-link active"
            id="diproses-tab"
            data-bs-toggle="tab"
            data-bs-target="#diproses"
            type="button"
            role="tab"
        >
            Diproses
            <span class="badge bg-secondary">
                {{ $diprosesOrders->count() }}
            </span>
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
        >
            Dikirim
            <span class="badge bg-secondary">
                {{ $dikirimOrders->count() }}
            </span>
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
        >
            Selesai
            <span class="badge bg-secondary">
                {{ $selesaiOrders->count() }}
            </span>
        </button>
    </li>
</ul>

<div class="tab-content">

    {{-- TAB DIPROSES --}}
    <div
        class="tab-pane fade show active"
        id="diproses"
        role="tabpanel"
        aria-labelledby="diproses-tab"
    >
        <div class="card shadow-sm border-0">
            <div class="card-body">

                @if($diprosesOrders->isEmpty())
                    <p class="text-muted">
                        Tidak ada pesanan yang diproses saat ini.
                    </p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Customer</th>
                                    <th>Handphone</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Driver</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($diprosesOrders as $order)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ optional($order->customer)->nama ?? '-' }}</td>
                                        <td>{{ optional($order->phone)->nama ?? '-' }}</td>
                                        <td>{{ $order->jumlah }}</td>
                                        <td>{{ $order->status }}</td>
                                        <td>{{ optional($order->driver)->nama ?? '-' }}</td>

                                        <td>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#orderModal{{ $order->id }}"
                                            >
                                                Lihat Selengkapnya
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- TAB DIKIRIM --}}
    <div
        class="tab-pane fade"
        id="dikirim"
        role="tabpanel"
        aria-labelledby="dikirim-tab"
    >
        <div class="card shadow-sm border-0">
            <div class="card-body">

                @if($dikirimOrders->isEmpty())
                    <p class="text-muted">
                        Tidak ada pesanan dalam status dikirim.
                    </p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Customer</th>
                                    <th>Handphone</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Driver</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($dikirimOrders as $order)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ optional($order->customer)->nama ?? '-' }}</td>
                                        <td>{{ optional($order->phone)->nama ?? '-' }}</td>
                                        <td>{{ $order->jumlah }}</td>
                                        <td>{{ $order->status }}</td>
                                        <td>{{ optional($order->driver)->nama ?? '-' }}</td>

                                        <td>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#orderModal{{ $order->id }}"
                                            >
                                                Lihat Selengkapnya
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- TAB SELESAI --}}
    <div
        class="tab-pane fade"
        id="selesai"
        role="tabpanel"
        aria-labelledby="selesai-tab"
    >
        <div class="card shadow-sm border-0">
            <div class="card-body">

                @if($selesaiOrders->isEmpty())
                    <p class="text-muted">
                        Tidak ada pesanan selesai.
                    </p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Customer</th>
                                    <th>Handphone</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Driver</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($selesaiOrders as $order)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ optional($order->customer)->nama ?? '-' }}</td>
                                        <td>{{ optional($order->phone)->nama ?? '-' }}</td>
                                        <td>{{ $order->jumlah }}</td>
                                        <td>{{ $order->status }}</td>
                                        <td>{{ optional($order->driver)->nama ?? '-' }}</td>

                                        <td>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-secondary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#orderModal{{ $order->id }}"
                                            >
                                                Lihat Selengkapnya
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>

</div>

{{-- MODAL DETAIL ORDER --}}
@foreach($orders as $order)
    <div
        class="modal fade"
        id="orderModal{{ $order->id }}"
        tabindex="-1"
        aria-labelledby="orderModalLabel{{ $order->id }}"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5
                        class="modal-title"
                        id="orderModalLabel{{ $order->id }}"
                    >
                        Detail Pesanan #{{ $order->id }}
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>

                <div class="modal-body">

                    {{-- Informasi --}}
                    <div class="row mb-3">

                        <div class="col-md-6">
                            <h6>Informasi Customer</h6>

                            <p class="mb-1">
                                <strong>Nama:</strong>
                                {{ optional($order->customer)->nama ?? '-' }}
                            </p>

                            <p class="mb-1">
                                <strong>Email:</strong>
                                {{ optional($order->customer)->email ?? '-' }}
                            </p>

                            <p class="mb-1">
                                <strong>No HP:</strong>
                                {{ optional($order->customer)->no_hp ?? '-' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <h6>Informasi Handphone</h6>

                            <p class="mb-1">
                                <strong>Nama HP:</strong>
                                {{ optional($order->phone)->nama ?? '-' }}
                            </p>

                            <p class="mb-1">
                                <strong>Jumlah:</strong>
                                {{ $order->jumlah }}
                            </p>

                            <p class="mb-1">
                                <strong>Harga:</strong>
                                Rp {{ number_format($order->harga, 0, ',', '.') }}
                            </p>
                        </div>

                    </div>

                    {{-- Detail Harga --}}
                    <div class="row mb-3">

                        <div class="col-md-6">
                            <p class="mb-1">
                                <strong>Subtotal:</strong>
                                Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                            </p>

                            <p class="mb-1">
                                <strong>Diskon:</strong>
                                Rp {{ number_format($order->diskon, 0, ',', '.') }}
                            </p>

                            <p class="mb-1">
                                <strong>Total Harga:</strong>
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p class="mb-1">
                                <strong>Status:</strong>
                                {{ $order->status }}
                            </p>

                            <p class="mb-1">
                                <strong>Driver:</strong>
                                {{ optional($order->driver)->nama ?? '-' }}
                            </p>
                        </div>

                    </div>

                    {{-- FORM UPDATE --}}
                    @if($order->status !== 'Selesai')

                        <form
                            action="{{ route('operator.order.update', $order->id) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PUT')

                            {{-- Driver --}}
                            <div class="mb-3">
                                <label
                                    for="driver_id_{{ $order->id }}"
                                    class="form-label"
                                >
                                    Pilih Driver
                                </label>

                                <select
                                    class="form-select"
                                    id="driver_id_{{ $order->id }}"
                                    name="driver_id"
                                    required
                                >
                                    <option value="">Pilih Driver</option>

                                    @foreach($drivers as $driver)
                                        <option
                                            value="{{ $driver->id }}"
                                            {{ $driver->id === $order->driver_id ? 'selected' : '' }}
                                        >
                                            {{ $driver->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Status --}}
                            @if(
                                in_array(
                                    $order->status,
                                    ['Menunggu persetujuan operator', 'Diproses'],
                                    true
                                )
                            )
                                <div class="mb-3">
                                    <label
                                        for="status_{{ $order->id }}"
                                        class="form-label"
                                    >
                                        Pilih Status
                                    </label>

                                    <select
                                        class="form-select"
                                        id="status_{{ $order->id }}"
                                        name="status"
                                        required
                                    >
                                        <option
                                            value="Dikirim"
                                            {{ $order->status === 'Dikirim' ? 'selected' : '' }}
                                        >
                                            Dikirim
                                        </option>

                                        <option
                                            value="Ditolak"
                                            {{ $order->status === 'Ditolak' ? 'selected' : '' }}
                                        >
                                            Ditolak
                                        </option>
                                    </select>
                                </div>
                            @else
                                <input
                                    type="hidden"
                                    name="status"
                                    value="{{ $order->status }}"
                                >
                            @endif

                            <div class="text-end">
                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                >
                                    Simpan Perubahan
                                </button>
                            </div>

                        </form>

                    @else

                        <div class="alert alert-secondary mb-0">
                            Pesanan selesai. Status tidak dapat diubah.
                        </div>

                    @endif

                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection
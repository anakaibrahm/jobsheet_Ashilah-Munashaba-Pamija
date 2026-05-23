@extends('layouts.customer.layout')

@section('title', 'Dashboard Customer')

@section('content')

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card mb-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div>
                        <h4 class="card-title mb-1">Handphone Terbaru</h4>

                        <p class="text-muted mb-0">
                            Lihat koleksi terbaru dan pilih handphone favoritmu.
                        </p>
                    </div>

                    <a href="/customer/katalog" class="btn btn-sm btn-primary">
                        Lihat selengkapnya
                    </a>

                </div>

                @if(!empty($latestPhones) && count($latestPhones))

                    <div class="row g-3">

                        @foreach($latestPhones as $phone)

                            <div class="col-md-6">

                                <div class="border rounded p-3 h-100">

                                    <h5 class="mb-1">
                                        {{ $phone->nama ?? $phone['nama'] ?? 'Nama HP' }}
                                    </h5>

                                    <p class="mb-2 text-muted small">
                                        {{ $phone->brand ?? $phone['brand'] ?? 'Brand' }}
                                        ·
                                        {{ $phone->ram ?? $phone['ram'] ?? 'RAM' }}
                                        /
                                        {{ $phone->rom ?? $phone['rom'] ?? 'ROM' }}
                                    </p>

                                    <p class="mb-2">
                                        Stok tersedia:
                                        <strong>
                                            {{ $phone->stok ?? $phone['stok'] ?? 0 }}
                                        </strong>
                                    </p>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="alert alert-secondary mb-0">
                        Belum ada handphone terbaru yang ditampilkan.
                    </div>

                @endif

            </div>

        </div>

        @if(!empty($discountPercentage))

            <div class="alert alert-success">

                Selamat! Kamu berhak mendapatkan diskon
                <strong>{{ $discountPercentage }}%</strong>
                karena akun aktif dan pembelian selama lebih dari satu tahun.

            </div>

        @endif

    </div>

    <div class="col-lg-4">

        @if(!empty($ongoingOrders) && count($ongoingOrders))

            <div class="card">

                <div class="card-body">

                    <h5 class="card-title mb-3">
                        Pesanan Sedang Berlangsung
                    </h5>

                    @foreach($ongoingOrders as $order)

                        <div class="mb-3 border-bottom pb-3">

                            <h6 class="mb-1">
                                {{ $order->phone->nama ?? $order['phone']['nama'] ?? 'Handphone' }}
                            </h6>

                            <p class="mb-1 small text-muted">
                                Status:
                                {{ $order->status ?? $order['status'] ?? 'Diproses' }}
                            </p>

                            <p class="mb-1">
                                Jumlah:
                                {{ $order->jumlah ?? $order['jumlah'] ?? 1 }}
                            </p>

                            <a href="/customer/order" class="text-decoration-none">
                                Lihat detail order
                            </a>

                        </div>

                    @endforeach

                </div>

            </div>

        @endif

    </div>

</div>

@endsection
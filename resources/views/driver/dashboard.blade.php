@extends('layouts.driver.layout')

@section('content')

<div class="row g-4">

    <div class="col-sm-6 col-xl-4">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6 class="text-muted">
                    Pesanan Dikirim
                </h6>

                <h2 class="mb-0">
                    {{ $stats['dikirim'] }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-sm-6 col-xl-4">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6 class="text-muted">
                    Pesanan Selesai
                </h6>

                <h2 class="mb-0">
                    {{ $stats['selesai'] }}
                </h2>

            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm border-0 mt-4">

    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">

        <div>

            <h5 class="card-title">
                Pesanan Sedang Dikirim
            </h5>

            <p class="card-text text-muted mb-0">
                Lihat detail pesanan yang sedang dalam proses pengiriman.
            </p>

        </div>

        <a href="{{ route('driver.order') }}"
            class="btn btn-primary">

            Lihat Daftar Pesanan
        </a>

    </div>

</div>

<div class="card shadow-sm border-0 mt-4">

    <div class="card-body">

        <h5 class="card-title mb-3">
            Pesanan Dikirim
        </h5>

        @if($orders->isEmpty())

            <p class="text-muted">
                Tidak ada pesanan yang sedang dikirim.
            </p>

        @else

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Customer</th>
                            <th>Handphone</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($orders as $order)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ optional($order->customer)->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ optional($order->phone)->nama ?? '-' }}
                                </td>

                                <td>{{ $order->jumlah }}</td>

                                <td>{{ $order->status }}</td>

                                <td>

                                    <button type="button"
                                        class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#orderModal{{ $order->id }}">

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

@foreach($orders as $order)

<div class="modal fade"
    id="orderModal{{ $order->id }}"
    tabindex="-1"
    aria-labelledby="orderModalLabel{{ $order->id }}"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title"
                    id="orderModalLabel{{ $order->id }}">

                    Detail Pesanan #{{ $order->id }}
                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                </button>

            </div>

            <div class="modal-body">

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

                    </div>

                </div>

                <div class="text-end">

                    <button type="button"
                        class="btn btn-success"
                        data-bs-toggle="modal"
                        data-bs-target="#confirmModal{{ $order->id }}">

                        Konfirmasi
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="modal fade"
    id="confirmModal{{ $order->id }}"
    tabindex="-1"
    aria-labelledby="confirmModalLabel{{ $order->id }}"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title"
                    id="confirmModalLabel{{ $order->id }}">

                    Konfirmasi Penyelesaian
                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                </button>

            </div>

            <div class="modal-body">

                <p>
                    Apakah Anda ingin menyelesaikan orderan ini?
                </p>

            </div>

            <div class="modal-footer">

                <button type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Tidak
                </button>

                <form action="{{ route('driver.order.complete', $order->id) }}"
                    method="post"
                    class="mb-0">

                    @csrf

                    <button type="submit"
                        id="confirmYesButton{{ $order->id }}"
                        class="btn btn-primary"
                        disabled>

                        Iya (5 detik)
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endforeach

@endsection

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    @foreach($orders as $order)

        (function() {

            var button =
                document.getElementById('confirmYesButton{{ $order->id }}');

            var modal =
                document.getElementById('confirmModal{{ $order->id }}');

            if (!button || !modal) return;

            modal.addEventListener('shown.bs.modal', function () {

                button.disabled = true;

                var countdown = 5;

                button.textContent = 'Iya (' + countdown + ' detik)';

                var interval = setInterval(function () {

                    countdown -= 1;

                    if (countdown <= 0) {

                        button.disabled = false;

                        button.textContent = 'Iya';

                        clearInterval(interval);

                    } else {

                        button.textContent =
                            'Iya (' + countdown + ' detik)';
                    }

                }, 1000);

            });

        })();

    @endforeach

});

</script>

@endpush
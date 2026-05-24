@extends('layouts.driver.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Daftar Pesanan Driver</h4>
        <p class="text-muted mb-0">
            Kelola pesanan yang dikirim dan lihat detail status.
        </p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

{{-- Tabs --}}
<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation">
        <button
            class="nav-link active"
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

    {{-- Tab Dikirim --}}
    <div
        class="tab-pane fade show active"
        id="dikirim"
        role="tabpanel"
        aria-labelledby="dikirim-tab"
    >
        <div class="card shadow-sm border-0">
            <div class="card-body">

                @if($dikirimOrders->isEmpty())
                    <p class="text-muted">
                        Tidak ada pesanan sedang dikirim.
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
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($dikirimOrders as $order)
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

    {{-- Tab Selesai --}}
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
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($selesaiOrders as $order)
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

{{-- Modal Detail --}}
@foreach($dikirimOrders->concat($selesaiOrders) as $order)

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

                @if($order->status === 'Dikirim')

                    <div class="text-end">
                        <button
                            type="button"
                            class="btn btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#confirmModal{{ $order->id }}"
                        >
                            Konfirmasi
                        </button>
                    </div>

                    {{-- Modal Konfirmasi --}}
                    <div
                        class="modal fade"
                        id="confirmModal{{ $order->id }}"
                        tabindex="-1"
                        aria-labelledby="confirmModalLabel{{ $order->id }}"
                        aria-hidden="true"
                    >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5
                                        class="modal-title"
                                        id="confirmModalLabel{{ $order->id }}"
                                    >
                                        Konfirmasi Penyelesaian
                                    </h5>

                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"
                                    ></button>
                                </div>

                                <div class="modal-body">
                                    <p>
                                        Apakah Anda ingin menyelesaikan orderan ini?
                                    </p>
                                </div>

                                <div class="modal-footer">

                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal"
                                    >
                                        Tidak
                                    </button>

                                    <form
                                        action="{{ route('driver.order.complete', $order->id) }}"
                                        method="POST"
                                        class="mb-0"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            id="confirmYesButton{{ $order->id }}"
                                            class="btn btn-primary"
                                            disabled
                                        >
                                            Iya (5 detik)
                                        </button>
                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>

                @else

                    <div class="alert alert-secondary mb-0">
                        Pesanan selesai. Data tidak dapat diubah.
                    </div>

                @endif

            </div>
        </div>
    </div>
</div>

@endforeach
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    @foreach($dikirimOrders as $order)

        let button{{ $order->id }} =
            document.getElementById('confirmYesButton{{ $order->id }}');

        if (button{{ $order->id }}) {

            let countdown{{ $order->id }} = 5;
            let interval{{ $order->id }};

            document
                .querySelector(
                    '[data-bs-target="#confirmModal{{ $order->id }}"]'
                )
                .addEventListener('click', function () {

                    button{{ $order->id }}.disabled = true;

                    countdown{{ $order->id }} = 5;

                    button{{ $order->id }}.textContent =
                        'Iya (' + countdown{{ $order->id }} + ' detik)';

                    interval{{ $order->id }} = setInterval(function () {

                        countdown{{ $order->id }}--;

                        if (countdown{{ $order->id }} <= 0) {

                            button{{ $order->id }}.disabled = false;
                            button{{ $order->id }}.textContent = 'Iya';

                            clearInterval(interval{{ $order->id }});

                        } else {

                            button{{ $order->id }}.textContent =
                                'Iya (' +
                                countdown{{ $order->id }} +
                                ' detik)';
                        }

                    }, 1000);

                });
        }

    @endforeach

});
</script>
@endpush
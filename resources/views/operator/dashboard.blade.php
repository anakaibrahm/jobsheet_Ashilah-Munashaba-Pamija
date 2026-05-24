@extends('layouts.operator.layout')

@section('content')

<div class="row g-4">

    <div class="col-sm-6 col-xl-3">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6 class="text-muted">
                    Jumlah Driver
                </h6>

                <h2 class="mb-0">
                    {{ $stats['drivers'] }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-sm-6 col-xl-3">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h6 class="text-muted">
                    Pesanan Diproses
                </h6>

                <h2 class="mb-0">
                    {{ $stats['diproses'] }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-sm-6 col-xl-3">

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

    <div class="col-sm-6 col-xl-3">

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
                Kelola Pesanan Operator
            </h5>

            <p class="card-text text-muted mb-0">
                Klik tombol di bawah untuk melihat semua pesanan dan melanjutkan proses pengiriman.
            </p>

        </div>

        <a href="{{ route('operator.order') }}"
            class="btn btn-primary">

            Lihat Pesanan
        </a>

    </div>

</div>

@endsection
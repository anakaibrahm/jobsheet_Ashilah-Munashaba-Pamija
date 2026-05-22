@extends('layouts.admin.layout')

@section('content')

<div class="row mb-4">
    <div class="col-12">

        <h1 class="h3">Dashboard Admin</h1>

        <p class="text-muted">
            Ringkasan pengelolaan handphone dan daftar user terbaru.
        </p>

    </div>
</div>

<div class="row g-4">

    <div class="col-lg-8">

        <div class="card shadow-sm">
            <div class="card-body">

                <h4 class="card-title">
                    Grafik Stok Handphone
                </h4>

                <p class="text-muted small">
                    Ringkasan stok handphone berdasarkan produk.
                </p>

                <canvas id="stockChart"></canvas>

            </div>
        </div>

    </div>

    <div class="col-lg-4">

        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <h4 class="card-title mb-4">
                    Statistik Cepat
                </h4>

                <div class="row g-3">

                    <div class="col-6">

                        <div class="border rounded p-3 text-center">

                            <small class="text-muted d-block">
                                Handphone
                            </small>

                            <h3>{{ $stats['phones'] }}</h3>

                        </div>

                    </div>

                    <div class="col-6">

                        <div class="border rounded p-3 text-center">

                            <small class="text-muted d-block">
                                Customer
                            </small>

                            <h3>{{ $stats['customers'] }}</h3>

                        </div>

                    </div>

                    <div class="col-6">

                        <div class="border rounded p-3 text-center">

                            <small class="text-muted d-block">
                                Driver
                            </small>

                            <h3>{{ $stats['drivers'] }}</h3>

                        </div>

                    </div>

                    <div class="col-6">

                        <div class="border rounded p-3 text-center">

                            <small class="text-muted d-block">
                                Operator
                            </small>

                            <h3>{{ $stats['operators'] }}</h3>

                        </div>

                    </div>

                </div>

            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <h4 class="card-title mb-4">
                    Daftar Customer Terbaru
                </h4>

                <table class="table">

                    <thead>

                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Tanggal</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($latestUsers as $user)

                            <tr>

                                <td>{{ $user->nama }}</td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3"
                                    class="text-center text-muted">

                                    Belum ada data.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const ctx = document.getElementById('stockChart');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: @json($chartLabels),

            datasets: [{
                label: 'Stok Handphone',
                data: @json($chartValues),
                borderWidth: 1
            }]
        },

        options: {
            responsive: true,

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

</script>

@endsection
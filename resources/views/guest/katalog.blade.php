@extends('layouts.guest.layout')
asset('css/guest.css')

@section('content')

<section class="catalog-section">

    <div class="container">

        <h1 class="section-title mb-5">
            Katalog HP NexaPhone
        </h1>

        {{-- FILTER --}}
        <form method="GET" class="filter-box">

            <div class="row g-3">

                <div class="col-md-3">

                    <input type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari HP...">

                </div>

                <div class="col-md-2">

                    <select name="harga" class="form-select">
                        <option value="">Harga</option>
                        <option value="termurah">Termurah</option>
                        <option value="tertinggi">Tertinggi</option>
                    </select>

                </div>

                <div class="col-md-2">

                    <select name="os" class="form-select">
                        <option value="">OS</option>
                        <option value="Android">Android</option>
                        <option value="iOS">iOS</option>
                    </select>

                </div>

                <div class="col-md-2">

                    <select name="ram" class="form-select">
                        <option value="">RAM</option>
                        <option value="4 GB">4 GB</option>
                        <option value="8 GB">8 GB</option>
                        <option value="12 GB">12 GB</option>
                    </select>

                </div>

                <div class="col-md-2">

                    <select name="rom" class="form-select">
                        <option value="">ROM</option>
                        <option value="128 GB">128 GB</option>
                        <option value="256 GB">256 GB</option>
                        <option value="512 GB">512 GB</option>
                    </select>

                </div>

                <div class="col-md-1">

                    <button class="btn btn-primary w-100">
                        Cari
                    </button>

                </div>

            </div>
        </form>

        {{-- LIST HP --}}
        <div class="row g-4 mt-4">

            @foreach($phones as $phone)

            <div class="col-md-6 col-lg-4">

                <div class="phone-card">

                    <div class="phone-icon">

                        @if($phone->os == 'Android')
                            <i class="bi bi-android2 phone-logo"></i>
                        @else
                            <i class="bi bi-apple phone-logo"></i>
                        @endif

                    </div>

                    <h4>{{ $phone->nama }}</h4>

                    <p class="phone-price">
                        Rp{{ number_format($phone->harga,0,',','.') }}
                    </p>

                    <div class="phone-spec">

                        <p><strong>CPU:</strong> {{ $phone->cpu }}</p>
                        <p><strong>RAM:</strong> {{ $phone->ram }}</p>
                        <p><strong>ROM:</strong> {{ $phone->rom }}</p>
                        <p><strong>Baterai:</strong> {{ $phone->baterai }}</p>
                        <p><strong>Stok:</strong> {{ $phone->stok }}</p>
                        <p><strong>Tahun:</strong> {{ $phone->tahun }}</p>

                    </div>

                </div>
            </div>

            @endforeach

        </div>
    </div>
</section>

@endsection
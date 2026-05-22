@extends('layouts.guest.layout')
asset('css/guest.css')

@section('content')

{{-- HERO --}}
<section class="hero-section section-divider-bottom">
    <div class="container">

        <div class="row align-items-center min-vh-100">

            <div class="col-lg-6">

                <h1 class="hero-title">
                    Selamat Datang di NexaPhone
                </h1>

                <p class="hero-text">
                    Toko smartphone terpercaya dengan layanan cepat,
                    aman, dan profesional dalam kota.
                </p>

                <div class="d-flex gap-3 mt-4">

                    <a href="/katalog" class="btn btn-primary btn-lg">
                        Lihat Katalog
                    </a>

                    <a href="#" class="btn btn-warning btn-lg">
                        Daftar Sekarang
                    </a>

                </div>
            </div>

            <div class="col-lg-6">

                <div class="hero-image-wrapper">

                    <img
                    src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=1200&auto=format&fit=crop"
                    alt="NexaPhone Hero"
                    class="hero-image">

                </div>
            </div>

        </div>
    </div>
</section>
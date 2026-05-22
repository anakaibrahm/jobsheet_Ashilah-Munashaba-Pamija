@extends('layouts.guest.layout')
asset('css/guest.css')

@section('content')

<section class="about-section section-padding">

    <div class="container">

        {{-- TITLE --}}
        <div class="text-center mb-5">

            <h1 class="section-title">
                Tentang NexaPhone
            </h1>

            <p class="about-subtitle">
                NexaPhone hadir sebagai toko smartphone modern
                dengan layanan cepat, aman, dan terpercaya
                untuk kebutuhan masyarakat dalam kota.
            </p>

        </div>

        <div class="row g-4">

            {{-- PROFIL --}}
            <div class="col-lg-6">

                <div class="about-card h-100">

                    <div class="about-icon">
                        <i class="bi bi-shop"></i>
                    </div>

                    <h3>Profil Perusahaan</h3>

                    <p>
                        NexaPhone adalah toko smartphone yang
                        menyediakan berbagai pilihan HP Android
                        dan iPhone dengan kualitas original,
                        harga kompetitif, dan pelayanan profesional.
                    </p>

                    <p>
                        Kami juga menyediakan layanan pemesanan
                        dan pengantaran langsung dalam kota
                        agar pelanggan lebih mudah mendapatkan
                        smartphone impiannya.
                    </p>

                </div>
            </div>

            {{-- VISI MISI --}}
            <div class="col-lg-6">

                <div class="about-card h-100">

                    <div class="about-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>

                    <h3>Visi</h3>

                    <p>
                        Menjadi toko smartphone terpercaya
                        dan modern dengan pelayanan terbaik
                        di kota.
                    </p>

                    <hr>

                    <h3>Misi</h3>

                    <ul class="mission-list">

                        <li>
                            Menjual produk smartphone berkualitas
                            dan original.
                        </li>

                        <li>
                            Memberikan pelayanan cepat,
                            ramah, dan profesional.
                        </li>

                        <li>
                            Menyediakan pengiriman aman
                            dan tepat waktu.
                        </li>

                        <li>
                            Mempermudah pelanggan dalam
                            membeli smartphone secara online.
                        </li>

                    </ul>

                </div>
            </div>

            {{-- KONTAK --}}
            <div class="col-12">

                <div class="about-contact-box">

                    <h3 class="mb-4">
                        Hubungi Kami
                    </h3>

                    <div class="row g-4">

                        <div class="col-md-4">

                            <div class="contact-mini-card">

                                <i class="bi bi-geo-alt-fill"></i>

                                <h5>Alamat</h5>

                                <p>
                                    Padang, Sumatera Barat
                                </p>

                            </div>
                        </div>

                        <div class="col-md-4">

                            <div class="contact-mini-card">

                                <i class="bi bi-whatsapp"></i>

                                <h5>WhatsApp</h5>

                                <p>
                                    0812-3456-7890
                                </p>

                            </div>
                        </div>

                        <div class="col-md-4">

                            <div class="contact-mini-card">

                                <i class="bi bi-envelope-fill"></i>

                                <h5>Email</h5>

                                <p>
                                    nexaphone@gmail.com
                                </p>

                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
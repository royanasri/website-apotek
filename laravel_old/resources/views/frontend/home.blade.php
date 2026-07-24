@extends('layouts.frontend')

@section('title', 'Beranda')

@push('styles')
<style>
    .hero { background: linear-gradient(135deg, var(--light-bg), #e8f5e9); padding: 5rem 0; }
    .hero img { max-width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    .section-title { position: relative; margin-bottom: 3rem; text-align: center; }
    .section-title::after { content: ''; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 50px; height: 3px; background: var(--primary); }
    .card-product { border: none; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: transform 0.3s; }
    .card-product:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    .card-product img { height: 200px; object-fit: cover; }
    .card-product .badge { position: absolute; top: 10px; right: 10px; }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="badge bg-primary mb-3 px-3 py-2 rounded-pill">Pelayanan 24 Jam</span>
                <h1 class="display-4 fw-bold mb-4">Kesehatan Anda Adalah <span style="color: var(--primary);">Prioritas Utama</span> Kami</h1>
                <p class="lead mb-4 text-muted">Apotek terpercaya dengan pelayanan terbaik, obat terlengkap, dan konsultasi kesehatan langsung dari ahlinya.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('products') }}" class="btn btn-primary btn-lg">Pesan Obat</a>
                    <a href="{{ route('services') }}" class="btn btn-outline-primary btn-lg">Tebus Resep</a>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800&auto=format&fit=crop&q=80" alt="Apotek Sehat">
            </div>
        </div>
    </div>
</section>

<!-- Layanan Section -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Layanan Unggulan Kami</h2>
        <div class="row g-4 mt-2">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center p-4 border rounded-4 bg-white h-100 card-product">
                    <div class="display-4 text-primary mb-3"><i class="fas fa-pills"></i></div>
                    <h5>Penjualan Obat</h5>
                    <p class="text-muted">Tersedia berbagai macam obat bebas dan resep dokter dengan kualitas terjamin.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center p-4 border rounded-4 bg-white h-100 card-product">
                    <div class="display-4 text-primary mb-3"><i class="fas fa-stethoscope"></i></div>
                    <h5>Konsultasi Apoteker</h5>
                    <p class="text-muted">Konsultasi langsung dengan apoteker profesional kami untuk keluhan Anda.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center p-4 border rounded-4 bg-white h-100 card-product">
                    <div class="display-4 text-primary mb-3"><i class="fas fa-motorcycle"></i></div>
                    <h5>Delivery Order</h5>
                    <p class="text-muted">Layanan antar obat cepat dan aman langsung ke rumah Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

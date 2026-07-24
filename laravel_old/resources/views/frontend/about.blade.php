@extends('layouts.frontend')

@section('title', 'Tentang Kami')

@section('content')
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=800&auto=format&fit=crop" class="img-fluid rounded-4 shadow" alt="Tentang Apotek Sehat">
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0" data-aos="fade-left">
                <h5 class="text-primary fw-bold">Tentang Kami</h5>
                <h2 class="display-6 fw-bold mb-4">Melayani Keluarga Anda Sejak 2010</h2>
                <p class="lead">Apotek Sehat berdedikasi untuk menyediakan layanan kesehatan terbaik dengan obat-obatan yang terjamin keasliannya dan harga yang terjangkau.</p>
                <p class="text-muted mb-4">Kami percaya bahwa kesehatan adalah investasi terbaik untuk masa depan. Dengan apoteker yang kompeten dan fasilitas pelayanan yang nyaman, kami selalu siap memberikan konsultasi gratis bagi setiap masalah kesehatan yang keluarga Anda hadapi.</p>
                
                <div class="row text-center mt-4">
                    <div class="col-4">
                        <h3 class="text-primary fw-bold">10+</h3>
                        <p class="text-muted small">Tahun Pengalaman</p>
                    </div>
                    <div class="col-4">
                        <h3 class="text-primary fw-bold">50k+</h3>
                        <p class="text-muted small">Pelanggan Puas</p>
                    </div>
                    <div class="col-4">
                        <h3 class="text-primary fw-bold">100%</h3>
                        <p class="text-muted small">Obat Asli</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visi Misi -->
        <div class="row g-4 mt-5">
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4">
                        <div class="d-inline-block bg-primary bg-opacity-10 text-primary p-3 rounded-circle mb-3">
                            <i class="fas fa-eye fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Visi Kami</h4>
                        <p class="text-muted">Menjadi apotek terdepan dan terpercaya dalam mewujudkan masyarakat yang lebih sehat melalui penyediaan produk kesehatan yang lengkap, terjamin, dan pelayanan bermutu tinggi.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4">
                        <div class="d-inline-block bg-primary bg-opacity-10 text-primary p-3 rounded-circle mb-3">
                            <i class="fas fa-bullseye fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Misi Kami</h4>
                        <ul class="text-muted list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Menyediakan obat dan alat kesehatan yang asli.</li>
                            <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Memberikan edukasi dan konsultasi gratis oleh tenaga farmasi profesional.</li>
                            <li><i class="fas fa-check text-primary me-2"></i> Meningkatkan kualitas pelayanan dengan inovasi layanan digital.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

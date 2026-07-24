@extends('layouts.frontend')

@section('title', 'Hubungi Kami')

@section('content')
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="fw-bold display-6 mb-3">Mari Terhubung!</h2>
                <div class="bg-primary mb-4" style="height: 3px; width: 60px;"></div>
                <p class="text-muted mb-5">Punya pertanyaan, kritik, atau saran untuk peningkatan pelayanan kami? Jangan ragu untuk menghubungi tim Apotek Sehat melalui form ini atau kontak kami langsung.</p>
                
                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-4 shadow-sm">
                    <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-map-marker-alt fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Alamat Lengkap</h5>
                        <p class="text-muted mb-0">Jl. Kesehatan No. 123, Kel. Suka Damai, Jakarta Pusat, DKI Jakarta 10110</p>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-4 shadow-sm">
                    <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-phone-alt fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Telepon & WhatsApp</h5>
                        <p class="text-muted mb-0">+62 812 3456 7890</p>
                    </div>
                </div>

                <div class="d-flex align-items-center p-3 bg-light rounded-4 shadow-sm">
                    <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-envelope fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Email</h5>
                        <p class="text-muted mb-0">info@apoteksehat.com</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-5">
                        <h4 class="fw-bold mb-4 text-center">Kirim Pesan</h4>
                        <form action="#" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
                                <input type="text" class="form-control form-control-lg border-light bg-light" placeholder="Masukkan nama..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Email</label>
                                <input type="email" class="form-control form-control-lg border-light bg-light" placeholder="Masukkan email..." required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted small fw-bold">Pesan Anda</label>
                                <textarea class="form-control border-light bg-light" rows="5" placeholder="Tulis pesan..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill shadow">Kirim Pesan <i class="fas fa-paper-plane ms-2"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-5 rounded-4 overflow-hidden shadow-sm pt-4" data-aos="zoom-in" data-aos-offset="0">
            <!-- Dummy Google Maps Frame -->
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1m3!1d126920.24056263595!2d106.75877478051772!3d-6.229740114008129!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f8e853d2e38d%3A0x301576d14feb9e0!2sJakarta%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1704250000000!5m2!1sid!2sid" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>
@endsection

@extends('layouts.frontend')

@section('title', 'Galeri')

@section('content')
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-down">
            <h2 class="fw-bold display-6">Galeri Kami</h2>
            <div class="mx-auto bg-primary mt-2" style="height: 3px; width: 60px;"></div>
            <p class="text-muted mt-3">Melihat lebih dekat fasilitas dan pelayanan di Apotek Sehat.</p>
        </div>

        <div class="row g-3">
            <div class="col-md-4 col-12" data-aos="zoom-in" data-aos-delay="100">
                <div class="overflow-hidden rounded-4 position-relative hover-zoom" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800&auto=format&fit=crop" class="w-100 h-100 object-fit-cover transition-all" alt="Fasad Apotek" style="transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                        <h5 class="text-white mb-0">Tampak Depan</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-8 col-12" data-aos="zoom-in" data-aos-delay="200">
                <div class="overflow-hidden rounded-4 position-relative hover-zoom" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&auto=format&fit=crop" class="w-100 h-100 object-fit-cover transition-all" alt="Ruang Pelayanan" style="transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                        <h5 class="text-white mb-0">Ruang Pelayanan & Konsultasi</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-12" data-aos="zoom-in" data-aos-delay="300">
                <div class="overflow-hidden rounded-4 position-relative hover-zoom" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1631549916768-4119b2e5f926?w=800&auto=format&fit=crop" class="w-100 h-100 object-fit-cover transition-all" alt="Gudang Obat" style="transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                        <h5 class="text-white mb-0">Manajemen Stok Terorganisir</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-12" data-aos="zoom-in" data-aos-delay="400">
                <div class="overflow-hidden rounded-4 position-relative hover-zoom" style="height: 250px;">
                    <img src="https://images.unsplash.com/photo-1585435557343-3b092031a831?w=800&auto=format&fit=crop" class="w-100 h-100 object-fit-cover transition-all" alt="Edukasi Pasien" style="transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                        <h5 class="text-white mb-0">Edukasi Gratis ke Pasien</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@extends('layouts.frontend')

@section('title', 'Blog Kesehatan')

@section('content')
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-down">
            <h2 class="fw-bold display-6">Artikel Kesehatan</h2>
            <div class="mx-auto bg-primary mt-2" style="height: 3px; width: 60px;"></div>
            <p class="text-muted mt-3">Dapatkan tips dan artikel terbaru seputar gaya hidup sehat.</p>
        </div>

        <div class="row g-4">
            <!-- Article 1 -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
                    <img src="https://images.unsplash.com/photo-1505576399279-565b52d4ac71?w=800&auto=format&fit=crop" class="card-img-top rounded-top-4" style="height: 200px; object-fit: cover;" alt="Blog">
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="badge bg-primary align-self-start mb-2">Tips Sehat</span>
                        <h4 class="fw-bold mb-3"><a href="#" class="text-dark text-decoration-none hover-primary">Cara Menjaga Imun di Musim Pancaroba</a></h4>
                        <p class="text-muted small mb-3"><i class="far fa-calendar-alt me-1"></i> 10 Jan 2024</p>
                        <p class="text-muted mb-4">Musim pancaroba membuat tubuh rentan terkena penyakit. Berikut adalah beberapa tips efektif yang bisa dilakukan...</p>
                        <a href="#" class="mt-auto fw-bold text-primary text-decoration-none">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Article 2 -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
                    <img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=800&auto=format&fit=crop" class="card-img-top rounded-top-4" style="height: 200px; object-fit: cover;" alt="Blog">
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="badge bg-success align-self-start mb-2">Edukasi Obat</span>
                        <h4 class="fw-bold mb-3"><a href="#" class="text-dark text-decoration-none hover-primary">Pentingnya Menghabiskan Obat Antibiotik</a></h4>
                        <p class="text-muted small mb-3"><i class="far fa-calendar-alt me-1"></i> 15 Feb 2024</p>
                        <p class="text-muted mb-4">Sering merasa sudah sembuh dan berhenti minum antibiotik? Hati-hati, hal tersebut dapat menyebabkan resistensi...</p>
                        <a href="#" class="mt-auto fw-bold text-primary text-decoration-none">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <!-- Article 3 -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
                    <img src="https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=800&auto=format&fit=crop" class="card-img-top rounded-top-4" style="height: 200px; object-fit: cover;" alt="Blog">
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="badge bg-warning text-dark align-self-start mb-2">Pola Makan</span>
                        <h4 class="fw-bold mb-3"><a href="#" class="text-dark text-decoration-none hover-primary">Pilihan Makanan Pengehamil Gula Darah</a></h4>
                        <p class="text-muted small mb-3"><i class="far fa-calendar-alt me-1"></i> 20 Mar 2024</p>
                        <p class="text-muted mb-4">Bagi penderita diabetes atau yang ingin menjaga kadar gula darah, memilih menu makanan yang tepat sangat penting...</p>
                        <a href="#" class="mt-auto fw-bold text-primary text-decoration-none">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

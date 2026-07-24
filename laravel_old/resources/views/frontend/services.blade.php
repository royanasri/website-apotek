@extends('layouts.frontend')

@section('title', 'Layanan Kami')

@section('content')
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-down">
            <h2 class="fw-bold display-6">Layanan Kami</h2>
            <div class="mx-auto bg-primary mt-2" style="height: 3px; width: 60px;"></div>
            <p class="text-muted mt-3">Berbagai layanan kesehatan komprehensif yang kami sediakan untuk Anda.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift" style="transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;">
                    <div class="card-body text-center p-4" onmouseover="this.parentElement.style.transform='translateY(-10px)'; this.parentElement.style.boxShadow='0 15px 30px rgba(0,0,0,0.1)';" onmouseout="this.parentElement.style.transform='translateY(0)'; this.parentElement.style.boxShadow='0 5px 15px rgba(0,0,0,0.05)';">
                        <div class="display-4 text-primary mb-3"><i class="fas fa-file-prescription"></i></div>
                        <h4 class="fw-bold mb-3">Tebus Resep</h4>
                        <p class="text-muted text-sm">Layanan penebusan resep dokter dengan obat yang dijamin 100% keasliannya dan harga wajar.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm rounded-4" style="transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;">
                    <div class="card-body text-center p-4" onmouseover="this.parentElement.style.transform='translateY(-10px)'; this.parentElement.style.boxShadow='0 15px 30px rgba(0,0,0,0.1)';" onmouseout="this.parentElement.style.transform='translateY(0)'; this.parentElement.style.boxShadow='0 5px 15px rgba(0,0,0,0.05)';">
                        <div class="display-4 text-primary mb-3"><i class="fas fa-user-md"></i></div>
                        <h4 class="fw-bold mb-3">Konsultasi Apoteker</h4>
                        <p class="text-muted text-sm">Dapatkan arahan mengenai dosis, efek samping, dan cara penggunaan obat yang tepat dari Apoteker kami.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm rounded-4" style="transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;">
                    <div class="card-body text-center p-4" onmouseover="this.parentElement.style.transform='translateY(-10px)'; this.parentElement.style.boxShadow='0 15px 30px rgba(0,0,0,0.1)';" onmouseout="this.parentElement.style.transform='translateY(0)'; this.parentElement.style.boxShadow='0 5px 15px rgba(0,0,0,0.05)';">
                        <div class="display-4 text-primary mb-3"><i class="fas fa-motorcycle"></i></div>
                        <h4 class="fw-bold mb-3">Delivery Obat</h4>
                        <p class="text-muted text-sm">Pesan secara online dan obat akan langsung diantar ke rumah Anda dengan cepat dan aman.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="card h-100 border-0 shadow-sm rounded-4" style="transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;">
                    <div class="card-body text-center p-4" onmouseover="this.parentElement.style.transform='translateY(-10px)'; this.parentElement.style.boxShadow='0 15px 30px rgba(0,0,0,0.1)';" onmouseout="this.parentElement.style.transform='translateY(0)'; this.parentElement.style.boxShadow='0 5px 15px rgba(0,0,0,0.05)';">
                        <div class="display-4 text-primary mb-3"><i class="fas fa-heartbeat"></i></div>
                        <h4 class="fw-bold mb-3">Cek Tensi & Gula Darah</h4>
                        <p class="text-muted text-sm">Kami melayani pemeriksaan tensi darah, gula darah, asam urat, dan kolesterol dengan akurat.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="500">
                <div class="card h-100 border-0 shadow-sm rounded-4" style="transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;">
                    <div class="card-body text-center p-4" onmouseover="this.parentElement.style.transform='translateY(-10px)'; this.parentElement.style.boxShadow='0 15px 30px rgba(0,0,0,0.1)';" onmouseout="this.parentElement.style.transform='translateY(0)'; this.parentElement.style.boxShadow='0 5px 15px rgba(0,0,0,0.05)';">
                        <div class="display-4 text-primary mb-3"><i class="fas fa-notes-medical"></i></div>
                        <h4 class="fw-bold mb-3">Penyediaan Alkes</h4>
                        <p class="text-muted text-sm">Menjual berbagai perlengkapan dan alat kesehatan untuk perawatan di rumah tanggan Anda.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="600">
                <div class="card h-100 border-0 shadow-sm rounded-4" style="transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;">
                    <div class="card-body text-center p-4" onmouseover="this.parentElement.style.transform='translateY(-10px)'; this.parentElement.style.boxShadow='0 15px 30px rgba(0,0,0,0.1)';" onmouseout="this.parentElement.style.transform='translateY(0)'; this.parentElement.style.boxShadow='0 5px 15px rgba(0,0,0,0.05)';">
                        <div class="display-4 text-primary mb-3"><i class="fas fa-capsules"></i></div>
                        <h4 class="fw-bold mb-3">Obat & Suplemen Bebas</h4>
                        <p class="text-muted text-sm">Dapatkan suplemen vitamin dan obat bebas terlengkap agar menjaga imun dan stamina tubuh tetap fit.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

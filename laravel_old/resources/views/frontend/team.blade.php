@extends('layouts.frontend')

@section('title', 'Tim Kami')

@section('content')
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-down">
            <h2 class="fw-bold display-6">Tim Profesional Kami</h2>
            <div class="mx-auto bg-primary mt-2" style="height: 3px; width: 60px;"></div>
            <p class="text-muted mt-3">Ditangani oleh para profesional yang tersertifikasi di bidang farmasi.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Team 1 -->
            <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center pb-4">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=800&auto=format&fit=crop" class="card-img-top rounded-top-4 object-fit-cover" style="height: 350px;" alt="Apoteker Penanggung Jawab">
                    <div class="card-body mt-3">
                        <h4 class="fw-bold mb-1">Dr. Sarah Wijaya, S.Farm., Apt.</h4>
                        <p class="text-primary mb-3">Apoteker Penanggung Jawab</p>
                        <p class="text-muted small px-3">Lulusan Universitas terkemuka dengan pengalaman lebih dari 10 tahun di industri farmasi.</p>
                        <div class="d-flex justify-content-center gap-2 mt-3">
                            <a href="#" class="btn btn-light rounded-circle text-primary shadow-sm"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="btn btn-light rounded-circle text-primary shadow-sm"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Team 2 -->
            <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center pb-4">
                    <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=800&auto=format&fit=crop" class="card-img-top rounded-top-4 object-fit-cover" style="height: 350px;" alt="Asisten Apoteker">
                    <div class="card-body mt-3">
                        <h4 class="fw-bold mb-1">Ahmad Fauzi, S.Farm.</h4>
                        <p class="text-primary mb-3">Asisten Apoteker</p>
                        <p class="text-muted small px-3">Ahli dalam meracik resep dokter secara teliti dan memberikan pelayanan prima.</p>
                        <div class="d-flex justify-content-center gap-2 mt-3">
                            <a href="#" class="btn btn-light rounded-circle text-primary shadow-sm"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="btn btn-light rounded-circle text-primary shadow-sm"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team 3 -->
            <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center pb-4">
                    <img src="https://images.unsplash.com/photo-1594824436998-058b22a0139e?w=800&auto=format&fit=crop" class="card-img-top rounded-top-4 object-fit-cover" style="height: 350px;" alt="Staf Medis">
                    <div class="card-body mt-3">
                        <h4 class="fw-bold mb-1">Linda Kusuma, Amd.Kep.</h4>
                        <p class="text-primary mb-3">Staf Konsultasi Kesehatan</p>
                        <p class="text-muted small px-3">Berperan penting dalam melayani screening kesehatan gratis bagi pelanggan setia kami.</p>
                        <div class="d-flex justify-content-center gap-2 mt-3">
                            <a href="#" class="btn btn-light rounded-circle text-primary shadow-sm"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="btn btn-light rounded-circle text-primary shadow-sm"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

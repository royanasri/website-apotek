@extends('layouts.frontend')

@section('title', 'Produk Kami')

@section('content')
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="row mb-4 align-items-center">
            <div class="col-md-6" data-aos="fade-right">
                <h2 class="fw-bold display-6 mb-0">Daftar Produk</h2>
                <div class="bg-primary mt-2" style="height: 3px; width: 60px;"></div>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0" data-aos="fade-left">
                <form class="d-flex" role="search">
                    <input class="form-control me-2 rounded-pill px-4" type="search" placeholder="Cari obat..." aria-label="Search">
                    <button class="btn btn-primary rounded-pill px-4" type="submit">Cari</button>
                </form>
            </div>
        </div>

        <div class="row g-4">
            @forelse($products as $product)
            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="transition: transform 0.3s;">
                    <div style="height: 200px; background: #e9ecef; display: flex; align-items: center; justify-content: center; position: relative;">
                        <!-- Placeholder for image, in real case use $product->image -->
                        <i class="fas fa-pills fa-4x text-muted opacity-25"></i>
                        <span class="badge bg-success position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill">Tersedia</span>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <p class="text-primary small fw-bold mb-1"><i class="fas fa-tag"></i> {{ $product->category->name ?? 'Obat' }}</p>
                        <h5 class="fw-bold mb-2 text-truncate" title="{{ $product->name }}">{{ $product->name }}</h5>
                        <h4 class="text-success fw-bold mt-auto mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h4>
                        <button class="btn btn-outline-primary rounded-pill w-100 fw-bold">Pesan Sekarang</button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 py-5 text-center">
                <div class="text-muted fa-3x mb-3"><i class="fas fa-box-open"></i></div>
                <h4 class="text-muted">Belum ada produk yang ditampilkan</h4>
            </div>
            @endforelse
        </div>

        @if(isset($products) && $products->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</section>
@endsection

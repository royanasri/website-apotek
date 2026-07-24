@extends('layouts.frontend')

@section('title', 'Tanya Jawab (FAQ)')

@section('content')
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-down">
            <h2 class="fw-bold display-6">Frequently Asked Questions</h2>
            <div class="mx-auto bg-primary mt-2" style="height: 3px; width: 60px;"></div>
            <p class="text-muted mt-3">Jawaban untuk pertanyaan yang sering diajukan oleh pelanggan.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="accordion accordion-flush shadow-sm rounded-4 overflow-hidden" id="accordionFAQ">
                    @forelse($faqs as $faq)
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold py-4 bg-white text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $loop->index }}">
                                {{ $faq->question }}
                            </button>
                        </h2>
                        <div id="faq{{ $loop->index }}" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body text-muted pb-4 bg-white">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold py-4 bg-white text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq-demo1">
                                Apakah apotek melayani resep dari dokter manapun?
                            </button>
                        </h2>
                        <div id="faq-demo1" class="accordion-collapse collapse show" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body text-muted pb-4 bg-white">
                                Ya, kami melayani penebusan obat menggunakan resep dari dokter manapun, klinik, atau rumah sakit selama resep tersebut sah dan bukan obat terlarang.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border-0 border-top border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold py-4 bg-white text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq-demo2">
                                Apakah ada layanan delivery obat ke rumah?
                            </button>
                        </h2>
                        <div id="faq-demo2" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body text-muted pb-4 bg-white">
                                Betul, kami menyediakan fasilitas Delivery Obat untuk mempermudah Anda. Proses order bisa langsung melalui WhatsApp dan obat akan kami antar di hari yang sama.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold py-4 bg-white text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq-demo3">
                                Bagaimana cara konsultasi dengan apoteker?
                            </button>
                        </h2>
                        <div id="faq-demo3" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body text-muted pb-4 bg-white">
                                Anda bisa datang langsung ke apotek kami untuk konsultasi gratis, atau bisa menghubungi kami via Live Chat / WA kapan saja pada jam operasional.
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

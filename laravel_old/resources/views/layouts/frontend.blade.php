<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Sehat - @yield('title', 'Kesehatan Anda Prioritas Kami')</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #2E7D32;
            --secondary: #4FC3F7;
            --accent: #81C784;
            --text: #37474F;
            --bg: #FFFFFF;
            --light-bg: #F5F9F6;
        }
        body { font-family: 'Inter', sans-serif; color: var(--text); background: var(--bg); overflow-x: hidden; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', sans-serif; font-weight: 600; }
        
        /* Navbar Sticky Glassmorphism */
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .navbar-brand { font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--primary); font-size: 1.5rem; }
        .nav-link { font-weight: 500; color: var(--text); padding: 0.5rem 1rem; transition: color 0.3s; }
        .nav-link:hover, .nav-link.active { color: var(--primary); }
        .btn-primary { background-color: var(--primary); border: none; padding: 0.5rem 1.5rem; border-radius: 50px; font-weight: 500; transition: all 0.3s; }
        .btn-primary:hover { background-color: #246227; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(46, 125, 50, 0.3); }
        
        /* Footer */
        footer { background: var(--text); color: white; padding: 4rem 0 2rem; margin-top: 5rem; }
        footer a { color: var(--accent); text-decoration: none; transition: color 0.3s; }
        footer a:hover { color: white; }
        
        /* Floats */
        .floating-wa { position: fixed; bottom: 30px; right: 30px; background: #25D366; color: white; font-size: 2rem; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(37, 211, 102, 0.4); z-index: 1000; transition: all 0.3s; }
        .floating-wa:hover { color: white; transform: scale(1.1); }
        
        /* Loading Animation */
        #loader { position: fixed; top:0; left:0; width:100%; height:100%; background:white; z-index:9999; display:flex; justify-content:center; align-items:center; }
        .spinner { width: 50px; height: 50px; border: 5px solid var(--accent); border-top: 5px solid var(--primary); border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Loader -->
    <div id="loader"><div class="spinner"></div></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><i class="fas fa-notes-medical"></i> Apotek Sehat</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('services') }}">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products') }}">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('faq') }}">FAQ</a></li>
                </ul>
                <div class="d-flex">
                    <a href="{{ route('login') }}" class="btn btn-primary"><i class="fas fa-sign-in-alt me-2"></i>Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="margin-top: 76px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>Apotek Sehat</h5>
                    <p class="text-white-50">Melayani kebutuhan kesehatan Anda dengan sepenuh hati, profesional, dan terpercaya.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Tautan Berguna</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('products') }}">Semua Produk</a></li>
                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Kontak Kami</h5>
                    <p class="text-white-50"><i class="fas fa-map-marker-alt me-2"></i> Jl. Kesehatan No. 123, Jakarta</p>
                    <p class="text-white-50"><i class="fas fa-phone me-2"></i> +62 812 3456 7890</p>
                    <p class="text-white-50"><i class="fas fa-envelope me-2"></i> info@apoteksehat.com</p>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center text-white-50">
                &copy; {{ date('Y') }} Apotek Sehat. By Advanced Agentic AI.
            </div>
        </div>
    </footer>

    <!-- Floating WA -->
    <a href="https://wa.me/6281234567890" class="floating-wa" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 800 });
        window.addEventListener('load', () => { setTimeout(() => { document.getElementById('loader').style.display = 'none'; }, 500); });
    </script>
    @stack('scripts')
</body>
</html>

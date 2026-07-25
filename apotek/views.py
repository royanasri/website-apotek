from django.shortcuts import render, redirect
from django.contrib.auth import authenticate, login as auth_login, logout as auth_logout
from django.contrib.auth.decorators import login_required
from django.contrib import messages
from django.core.paginator import Paginator
from .models import Category, Product, Service, Faq, Testimonial, Contact


# ============================================================
# FRONTEND VIEWS — Halaman Publik
# ============================================================

def home(request):
    """
    Halaman Beranda.
    Menampilkan layanan unggulan (6), produk terbaru (8),
    dan testimonial yang sudah disetujui admin (6).
    """
    services     = Service.objects.all()[:6]
    products     = Product.objects.filter(status='active').order_by('-created_at')[:8]
    testimonials = Testimonial.objects.filter(status='approved').order_by('-created_at')[:6]

    context = {
        'services'    : services,
        'products'    : products,
        'testimonials': testimonials,
    }
    return render(request, 'frontend/home.html', context)


def about(request):
    """
    Halaman Tentang Kami.
    Menampilkan informasi profil apotek secara statis.
    """
    return render(request, 'frontend/about.html')


def services_view(request):
    """
    Halaman Layanan.
    Menampilkan semua layanan yang tersedia dari database.
    """
    services = Service.objects.all()
    return render(request, 'frontend/services.html', {'services': services})


def products_view(request):
    """
    Halaman Produk.
    Fitur:
    - Pencarian berdasarkan nama produk (query parameter ?q=)
    - Filter berdasarkan kategori (query parameter ?category=)
    - Pagination 12 produk per halaman
    """
    query    = request.GET.get('q', '')
    category_slug = request.GET.get('category', '')

    product_list = Product.objects.filter(status='active').order_by('-created_at')
    categories   = Category.objects.all()

    # Filter by search query
    if query:
        product_list = product_list.filter(name__icontains=query)

    # Filter by category
    if category_slug:
        product_list = product_list.filter(category__slug=category_slug)

    # Pagination — 12 produk per halaman
    paginator  = Paginator(product_list, 12)
    page_number = request.GET.get('page')
    products   = paginator.get_page(page_number)

    context = {
        'products'     : products,
        'categories'   : categories,
        'query'        : query,
        'category_slug': category_slug,
    }
    return render(request, 'frontend/products.html', context)


def gallery_view(request):
    """
    Halaman Galeri.
    Menampilkan foto-foto apotek secara statis.
    """
    return render(request, 'frontend/gallery.html')


def team_view(request):
    """
    Halaman Tim Kami.
    Menampilkan profil tim apoteker secara statis.
    """
    return render(request, 'frontend/team.html')


def blog_view(request):
    """
    Halaman Blog / Artikel Kesehatan.
    """
    return render(request, 'frontend/blog.html')


def faq_view(request):
    """
    Halaman FAQ (Frequently Asked Questions).
    Menampilkan semua pertanyaan dan jawaban dari database dalam format accordion.
    """
    faqs = Faq.objects.all()
    return render(request, 'frontend/faq.html', {'faqs': faqs})


def contact_view(request):
    """
    Halaman Kontak.
    - GET  : Menampilkan form kontak dan form testimonial
    - POST : Menyimpan pesan ke tabel Contact di database
             dan menampilkan flash message sukses.
    """
    if request.method == 'POST':
        name    = request.POST.get('name')
        email   = request.POST.get('email')
        subject = request.POST.get('subject', 'Hubungi Kami')
        message = request.POST.get('message')

        Contact.objects.create(
            name=name,
            email=email,
            subject=subject,
            message=message
        )
        messages.success(request, 'Pesan Anda berhasil dikirim! Kami akan merespons secepatnya.')
        return redirect('contact')

    return render(request, 'frontend/contact.html')


def submit_testimonial(request):
    """
    Endpoint untuk submit ulasan/testimonial dari pelanggan.
    - Hanya menerima metode POST
    - Status awal: 'pending' (harus disetujui admin terlebih dahulu)
    - Mendukung upload foto profil (opsional)
    """
    if request.method == 'POST':
        name   = request.POST.get('name')
        rating = request.POST.get('rating', 5)
        review = request.POST.get('review')
        image  = request.FILES.get('image', None)

        Testimonial.objects.create(
            name=name,
            rating=rating,
            review=review,
            image=image,
            status='pending'  # Belum tayang sampai disetujui admin
        )
        messages.success(
            request,
            'Ulasan Anda berhasil dikirim dan akan segera ditinjau oleh Admin!'
        )

    return redirect('contact')


# ============================================================
# AUTH VIEWS — Autentikasi
# ============================================================

def show_login(request):
    """
    Halaman Login Admin.
    - Mendukung login dengan email ATAU username
    - Jika sudah login, langsung redirect ke dashboard
    """
    if request.user.is_authenticated:
        return redirect('admin_dashboard')

    if request.method == 'POST':
        email    = request.POST.get('email')
        password = request.POST.get('password')

        # Django menggunakan username sebagai default identifier.
        # Kita coba cari user berdasarkan email terlebih dahulu.
        from django.contrib.auth.models import User
        try:
            user_obj = User.objects.get(email=email)
            username = user_obj.username
        except User.DoesNotExist:
            username = email  # Fallback: gunakan input sebagai username

        user = authenticate(request, username=username, password=password)
        if user is not None:
            auth_login(request, user)
            messages.success(request, f'Selamat datang kembali, {user.username}!')
            return redirect('admin_dashboard')
        else:
            messages.error(request, 'Email atau password salah. Silakan coba lagi.')

    return render(request, 'auth/login.html')


def do_logout(request):
    """
    Endpoint Logout.
    Menghapus sesi login dan redirect ke halaman beranda.
    """
    auth_logout(request)
    messages.info(request, 'Anda berhasil keluar dari sistem.')
    return redirect('home')


# ============================================================
# ADMIN VIEWS — Panel Manajemen (dilindungi login)
# ============================================================

@login_required(login_url='login')
def admin_dashboard(request):
    """
    Dashboard Admin.
    Menampilkan ringkasan statistik website:
    - Jumlah total produk
    - Jumlah kategori
    - Pesan kontak yang belum dibaca
    - Testimonial yang menunggu persetujuan
    - Produk yang kehabisan stok
    """
    stats = {
        'total_products'      : Product.objects.count(),
        'active_products'     : Product.objects.filter(status='active').count(),
        'total_categories'    : Category.objects.count(),
        'total_services'      : Service.objects.count(),
        'unread_contacts'     : Contact.objects.filter(is_read=False).count(),
        'total_contacts'      : Contact.objects.count(),
        'pending_testimonials': Testimonial.objects.filter(status='pending').count(),
        'approved_testimonials': Testimonial.objects.filter(status='approved').count(),
        'out_of_stock'        : Product.objects.filter(stock=0, status='active').count(),
    }

    # 5 produk terbaru
    latest_products = Product.objects.order_by('-created_at')[:5]

    # 5 pesan terbaru yang belum dibaca
    latest_contacts  = Contact.objects.filter(is_read=False).order_by('-created_at')[:5]

    # 5 testimonial menunggu persetujuan
    pending_testimonials = Testimonial.objects.filter(status='pending').order_by('-created_at')[:5]

    context = {
        'stats'               : stats,
        'latest_products'     : latest_products,
        'latest_contacts'     : latest_contacts,
        'pending_testimonials': pending_testimonials,
    }
    return render(request, 'admin/dashboard.html', context)

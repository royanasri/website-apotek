# 📋 IMPLEMENTASI KODE — WEBSITE APOTEK SEHAT
### Dibuat oleh: Royana Sri | UAS Pemrograman Web

---

## 🏗️ STRUKTUR PROGRAM

```
website-apotek/
│
├── core/                        # Konfigurasi Proyek Django
│   ├── settings.py              # Pengaturan database, app, middleware
│   ├── urls.py                  # URL routing utama
│   ├── wsgi.py                  # Entry point WSGI server
│   └── asgi.py                  # Entry point ASGI server
│
├── apotek/                      # Aplikasi Utama (Django App)
│   ├── models.py                # Definisi Model Data (ORM)
│   ├── views.py                 # Logika Bisnis / Controller
│   ├── urls.py                  # Routing URL apotek
│   ├── admin.py                 # Registrasi model ke Django Admin
│   ├── apps.py                  # Konfigurasi aplikasi
│   ├── templatetags/
│   │   └── apotek_filters.py    # Custom Template Filter (currency, WA order)
│   └── migrations/              # Histori migrasi database
│
├── templates/                   # Semua Template HTML
│   ├── layouts/
│   │   ├── frontend.html        # Layout utama halaman publik
│   │   └── admin.html           # Layout panel admin custom
│   ├── frontend/
│   │   ├── home.html            # Halaman Beranda
│   │   ├── about.html           # Halaman Tentang Kami
│   │   ├── services.html        # Halaman Layanan
│   │   ├── products.html        # Halaman Produk + Keranjang
│   │   ├── gallery.html         # Halaman Galeri
│   │   ├── team.html            # Halaman Tim
│   │   ├── faq.html             # Halaman FAQ (Accordion)
│   │   ├── contact.html         # Halaman Kontak + Testimonial
│   │   └── blog.html            # Halaman Blog
│   ├── admin/
│   │   └── dashboard.html       # Halaman Dashboard Admin
│   └── auth/
│       └── login.html           # Halaman Login
│
├── static/                      # File statis (CSS, JS, gambar lokal)
├── media/                       # File upload dari user (gambar produk, dll)
├── manage.py                    # CLI Django
├── db.sqlite3                   # Database SQLite
└── .env                         # Variabel lingkungan (SECRET_KEY, dll)
```

---

## 🔧 TEKNOLOGI YANG DIGUNAKAN

| Komponen | Teknologi |
|---|---|
| **Framework Backend** | Django 4.x (Python) |
| **CMS** | Django CMS |
| **Database** | SQLite3 (bisa diganti PostgreSQL) |
| **Frontend Styling** | Bootstrap 5.3 |
| **Ikon** | Font Awesome 6.4 |
| **Animasi** | AOS (Animate On Scroll) |
| **Font** | Google Fonts (Poppins, Inter) |
| **Deployment** | WSGI/ASGI compatible |

---

## 📦 PENJELASAN MODEL DATA (models.py)

### 1. `Category` — Kategori Produk
```python
class Category(models.Model):
    name = models.CharField(max_length=255)        # Nama kategori (misal: Obat Keras)
    slug = models.SlugField(unique=True, blank=True) # URL-friendly otomatis dari name
    description = models.TextField(null=True)       # Deskripsi opsional

    def save(self, *args, **kwargs):
        if not self.slug:
            self.slug = slugify(self.name)  # Auto-generate slug
        super().save(*args, **kwargs)
```
**Fungsi:** Menyimpan kategori obat. Slug dibuat otomatis dari nama menggunakan `slugify()`.

---

### 2. `Product` — Produk / Obat
```python
class Product(models.Model):
    STATUS_CHOICES = (('active', 'Active'), ('inactive', 'Inactive'))
    
    category  = models.ForeignKey(Category, on_delete=models.CASCADE) # Relasi ke Category
    name      = models.CharField(max_length=255)        # Nama obat
    slug      = models.SlugField(unique=True, blank=True)
    image     = models.ImageField(upload_to='products/') # Gambar disimpan ke /media/products/
    price     = models.DecimalField(max_digits=15, decimal_places=2) # Harga
    stock     = models.IntegerField(default=0)           # Jumlah stok
    discount  = models.DecimalField(default=0)           # Diskon (%)
    status    = models.CharField(choices=STATUS_CHOICES, default='active')
    created_at = models.DateTimeField(auto_now_add=True) # Dibuat otomatis
    updated_at = models.DateTimeField(auto_now=True)     # Update otomatis
```
**Relasi:** Setiap produk memiliki **ForeignKey ke Category** (Many-to-One). Jika Category dihapus, semua produk di dalamnya ikut terhapus (`CASCADE`).

---

### 3. `Service` — Layanan Apotek
```python
class Service(models.Model):
    name        = models.CharField(max_length=255)  # Nama layanan
    icon        = models.CharField(max_length=100)  # Nama ikon FontAwesome (fa-pills)
    description = models.TextField()                # Deskripsi layanan
```
**Fungsi:** Menyimpan data layanan yang ditampilkan di halaman Beranda dan Layanan.

---

### 4. `Faq` — Pertanyaan Umum
```python
class Faq(models.Model):
    question = models.CharField(max_length=255)  # Pertanyaan
    answer   = models.TextField()                # Jawaban
```
**Fungsi:** Data FAQ yang tampil dalam format Accordion Bootstrap di halaman FAQ.

---

### 5. `Testimonial` — Ulasan Pelanggan
```python
class Testimonial(models.Model):
    STATUS_CHOICES = (('pending', 'Pending'), ('approved', 'Approved'), ('rejected', 'Rejected'))
    
    name    = models.CharField(max_length=255)
    image   = models.ImageField(upload_to='testimonials/', null=True, blank=True)
    rating  = models.IntegerField(default=5)    # Rating 1-5 bintang
    review  = models.TextField()
    status  = models.CharField(choices=STATUS_CHOICES, default='pending') # Moderasi admin
```
**Fitur Moderasi:** Setiap ulasan baru berstatus `pending`. Admin harus mengubahnya menjadi `approved` agar tampil di website.

---

### 6. `Contact` — Pesan Kontak
```python
class Contact(models.Model):
    name      = models.CharField(max_length=255)
    email     = models.EmailField()
    subject   = models.CharField(max_length=255, default="Hubungi Kami")
    message   = models.TextField()
    reply     = models.TextField(null=True, blank=True)  # Kolom balasan admin
    is_read   = models.BooleanField(default=False)       # Status baca
    created_at = models.DateTimeField(auto_now_add=True)
```
**Fungsi:** Menyimpan pesan yang masuk dari form kontak. Admin bisa membalas dan menandai sudah dibaca.

---

## 🧠 PENJELASAN VIEWS (views.py)

### Halaman Publik (Frontend)

```python
# ✅ Beranda — menampilkan 6 layanan, 8 produk terbaru, 6 testimonial approved
def home(request):
    services     = Service.objects.all()[:6]
    products     = Product.objects.filter(status='active').order_by('-created_at')[:8]
    testimonials = Testimonial.objects.filter(status='approved').order_by('-created_at')[:6]
    return render(request, 'frontend/home.html', context)

# ✅ Halaman Produk — dengan fitur pencarian (Q parameter) dan Pagination 12 item/halaman
def products_view(request):
    query = request.GET.get('q', '')
    product_list = Product.objects.filter(status='active').order_by('-created_at')
    if query:
        product_list = product_list.filter(name__icontains=query)  # Case-insensitive search
    paginator = Paginator(product_list, 12)  # 12 item per halaman
    products = paginator.get_page(request.GET.get('page'))
    return render(request, 'frontend/products.html', context)

# ✅ Halaman Kontak — menyimpan pesan ke database via POST
def contact_view(request):
    if request.method == 'POST':
        Contact.objects.create(
            name=request.POST.get('name'),
            email=request.POST.get('email'),
            message=request.POST.get('message')
        )
        messages.success(request, 'Pesan Anda berhasil dikirim!')
        return redirect('contact')
    return render(request, 'frontend/contact.html')

# ✅ Submit Testimonial — dengan upload foto opsional
def submit_testimonial(request):
    if request.method == 'POST':
        Testimonial.objects.create(
            name=request.POST.get('name'),
            rating=request.POST.get('rating', 5),
            review=request.POST.get('review'),
            image=request.FILES.get('image', None),
            status='pending'  # Harus disetujui admin dulu
        )
        messages.success(request, 'Ulasan Anda berhasil dikirim!')
    return redirect('contact')
```

### Autentikasi (Auth)

```python
# ✅ Login — mendukung email ATAU username
def show_login(request):
    if request.user.is_authenticated:
        return redirect('admin_dashboard')  # Jika sudah login, langsung ke dashboard
    if request.method == 'POST':
        email = request.POST.get('email')
        password = request.POST.get('password')
        try:
            user_obj = User.objects.get(email=email)  # Cari user by email
            username = user_obj.username
        except User.DoesNotExist:
            username = email  # Fallback: gunakan email sebagai username
        user = authenticate(request, username=username, password=password)
        if user:
            auth_login(request, user)
            return redirect('admin_dashboard')
        else:
            messages.error(request, 'Email atau password salah.')
    return render(request, 'auth/login.html')

# ✅ Dashboard Admin — dilindungi decorator @login_required
@login_required(login_url='login')
def admin_dashboard(request):
    stats = {
        'total_products'  : Product.objects.count(),
        'total_categories': Category.objects.count(),
    }
    return render(request, 'admin/dashboard.html', {'stats': stats})
```

---

## 🔗 PENJELASAN URL ROUTING

### core/urls.py — URL Utama
```python
urlpatterns = [
    path('', include('apotek.urls')),   # Semua URL apotek didaftarkan di sini
    path('admin/', admin.site.urls),    # Panel Admin bawaan Django
    path('', include('cms.urls')),      # URL untuk Django CMS
]
# Tambahan: serve media files saat DEBUG=True
```

### apotek/urls.py — URL Aplikasi
```
URL              | Nama Route         | View
-----------------|--------------------|--------------------
/                | home               | views.home
/tentang         | about              | views.about
/layanan         | services           | views.services_view
/produk          | products           | views.products_view
/galeri          | gallery            | views.gallery_view
/tim             | team               | views.team_view
/faq             | faq                | views.faq_view
/kontak          | contact            | views.contact_view
/testimonial     | submit_testimonial | views.submit_testimonial
/login           | login              | views.show_login
/logout          | logout             | views.do_logout
/admin/dashboard | admin_dashboard    | views.admin_dashboard
```

---

## 🎨 PENJELASAN TEMPLATE (HTML)

### Arsitektur Template (Template Inheritance)

```
layouts/frontend.html          ← Base Template Induk
    ├── frontend/home.html     ← extends induk, override {% block content %}
    ├── frontend/products.html ← extends induk + block scripts
    ├── frontend/contact.html  ← extends induk
    ├── frontend/faq.html      ← extends induk
    └── ... (semua halaman lainnya)

layouts/admin.html             ← Base Template Admin
    └── admin/dashboard.html  ← extends admin
```

**Keuntungan:** Navbar, footer, CSS, dan script global hanya ditulis sekali di file `layouts/frontend.html`. Setiap halaman hanya perlu menulis konten spesifiknya saja.

---

### layouts/frontend.html — Fitur Utama

| Fitur | Implementasi |
|---|---|
| **Glassmorphism Navbar** | `backdrop-filter: blur(10px)` + `position: fixed` |
| **Loading Screen** | `#loader` div dengan animasi `@keyframes spin` |
| **Status Buka/Tutup** | JavaScript membaca jam WIB (UTC+7), tampil di badge navbar |
| **Floating WhatsApp** | Tombol bulat hijau fixed di pojok kanan bawah |
| **AOS Animations** | `data-aos="fade-up"` pada elemen, init di akhir body |
| **CSS Variables** | `--primary`, `--secondary`, `--accent` untuk konsistensi warna |
| **Responsive** | Bootstrap 5 grid + `navbar-expand-lg` |

---

### frontend/products.html — Fitur Keranjang Belanja

```javascript
// ✅ Data keranjang disimpan di localStorage browser
let cart = JSON.parse(localStorage.getItem('apotek_cart') || '[]');

// ✅ Tambah produk ke keranjang
function addToCart(id, name, price) {
    const existing = cart.find(item => item.id == id);
    if (existing) {
        existing.quantity += 1;  // Jika sudah ada, tambah qty
    } else {
        cart.push({ id, name, price, quantity: 1 });  // Jika baru, tambahkan
    }
    saveCart();
}

// ✅ Checkout — generate pesan WhatsApp otomatis berisi detail pesanan
function checkoutCart() {
    let message = 'Halo Apotek Sehat, saya ingin memesan:\n\n';
    cart.forEach((item, idx) => {
        message += `${idx+1}. ${item.name} (${item.quantity}x) - Rp ${(item.price*item.quantity).toLocaleString('id-ID')}\n`;
    });
    message += `\nTotal: Rp ${total.toLocaleString('id-ID')}`;
    window.open('https://wa.me/6287778363079?text=' + encodeURIComponent(message), '_blank');
}
```

**Alur Keranjang:**  
`addToCart()` → `saveCart()` → `updateCartUI()` → Tampil di drawer → `checkoutCart()` → Buka WhatsApp

---

## 🛠️ CUSTOM TEMPLATE TAGS (apotek_filters.py)

```python
# Filter 1: Format harga ke Rupiah Indonesia
@register.filter(name='currency')
def currency(value):
    val = float(value)
    formatted = f"{val:,.0f}"                    # Format dengan koma
    return f"Rp {formatted.replace(',', '.')}"   # Ganti koma jadi titik (format ID)

# Contoh: {{ product.price|currency }} → menghasilkan: "Rp 15.000"

# Filter 2: Generate link WhatsApp dengan pesan pemesanan otomatis
@register.filter(name='whatsapp_order')
def whatsapp_order(product_name):
    message = f"Halo Admin Apotek Sehat 👋\n\nSaya ingin memesan:\n🛒 *{product_name}*\n\nMohon info ketersediaan."
    encoded = quote(message)
    return f"https://wa.me/{APOTEK_WHATSAPP}?text={encoded}"

# Contoh: <a href="{{ product.name|whatsapp_order }}"> → URL WhatsApp siap kirim
```

---

## ⚙️ KONFIGURASI DJANGO (settings.py)

```python
INSTALLED_APPS = [
    'djangocms_admin_style',  # Tema admin Django CMS (harus pertama)
    'django.contrib.admin',   # Panel admin bawaan
    'django.contrib.auth',    # Sistem autentikasi user
    'django.contrib.sessions',# Manajemen sesi login
    'django.contrib.messages',# Flash messages (success/error)
    'cms', 'menus', 'treebeard', 'sekizai',  # Komponen Django CMS
    'apotek.apps.ApotekConfig',              # Aplikasi kita
]

DATABASES = {
    'default': {
        'ENGINE': 'django.db.backends.sqlite3',
        'NAME': BASE_DIR / 'db.sqlite3',  # File database lokal
    }
}

MEDIA_URL  = '/media/'                    # URL untuk akses file upload
MEDIA_ROOT = BASE_DIR / 'media'          # Folder penyimpanan file upload
STATIC_URL = '/static/'                  # URL untuk file statis
TIME_ZONE  = 'Asia/Jakarta'             # Zona waktu Indonesia
LANGUAGE_CODE = 'id'                    # Bahasa default Indonesia
```

---

## 🔐 SISTEM KEAMANAN

| Fitur | Implementasi |
|---|---|
| **CSRF Protection** | `{% csrf_token %}` di setiap form POST |
| **Login Required** | `@login_required(login_url='login')` di view admin |
| **Password Hashing** | Otomatis oleh Django (`pbkdf2_sha256`) |
| **Auth Middleware** | `AuthenticationMiddleware` di MIDDLEWARE |
| **XFrame Options** | `X_FRAME_OPTIONS = 'SAMEORIGIN'` |
| **Debug Mode** | `DEBUG = True` (wajib dimatikan saat production) |

---

## 🎯 FITUR-FITUR UNGGULAN

### 1. 🟢 Indikator Status Toko Real-time
```javascript
// Setiap menit, script mengecek jam WIB dan update badge navbar
function updateStoreStatus() {
    const jakartaTime = new Date(Date.now() + (d.getTimezoneOffset() * 60000) + (3600000 * 7));
    const hours = jakartaTime.getHours();
    const isOpen = hours >= 8 && hours < 22;  // Buka 08.00 - 22.00 WIB
    badge.innerHTML = isOpen ? '🟢 Buka' : 'Tutup';
}
setInterval(updateStoreStatus, 60000);
```

### 2. 🛒 Keranjang Belanja Client-Side
- Data tersimpan di **localStorage** (tetap ada walau halaman di-refresh)
- Drawer slide-in dari kanan
- Animasi micro-interaction saat menambah produk
- Checkout langsung ke WhatsApp dengan format pesan profesional

### 3. 📋 Sistem Moderasi Testimonial
- User submit ulasan → status: **pending**
- Admin login ke `/admin/` → ubah status ke **approved**
- Ulasan baru tampil di website

### 4. 🔍 Pencarian Produk
- Filter `?q=nama_obat` di URL
- Query `name__icontains` (case-insensitive, partial match)
- Pagination otomatis 12 produk per halaman

### 5. 📱 Integrasi WhatsApp
- Tombol floating WA di setiap halaman
- Tombol "Pesan" per produk dengan link langsung ke nomor apotek
- Checkout keranjang dengan format pesan lengkap (nama, harga, total)

---

## 🚀 CARA MENJALANKAN PROYEK

```bash
# 1. Aktifkan virtual environment
python -m venv venv
venv\Scripts\activate

# 2. Install dependencies
pip install django django-cms pillow

# 3. Jalankan migrasi database
python manage.py migrate

# 4. Buat akun admin
python manage.py createsuperuser

# 5. Jalankan server
python manage.py runserver

# 6. Akses website
# Frontend  : http://127.0.0.1:8000/
# Admin CMS : http://127.0.0.1:8000/admin/
# Dashboard : http://127.0.0.1:8000/admin/dashboard
```

---

## 📊 DIAGRAM ALUR SISTEM

```
[USER]
  │
  ├── Buka Website → Nginx/Browser → Django Views → Template → HTML Response
  │
  ├── Cari Produk → GET /produk?q=paracetamol → views.products_view → Queryset Filter → Render
  │
  ├── Kirim Pesan → POST /kontak → CSRF Check → Contact.objects.create() → Redirect + Flash Message
  │
  ├── Submit Ulasan → POST /testimonial → Testimonial(status='pending').save() → Menunggu Admin
  │
  └── Login Admin → POST /login → authenticate() → auth_login() → Redirect Dashboard

[ADMIN]
  │
  ├── /admin/apotek/product/ → Kelola produk (CRUD)
  ├── /admin/apotek/testimonial/ → Approve/reject ulasan
  ├── /admin/apotek/contact/ → Baca pesan masuk
  └── /admin/dashboard → Lihat statistik ringkas
```

---

*Dokumen ini dibuat sebagai bagian dari tugas UAS — Implementasi Kode Website Apotek Sehat*

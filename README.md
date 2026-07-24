# Apotek Sehat - Django CMS Website

Proyek website Apotek Sehat yang sebelumnya menggunakan PHP/Laravel telah berhasil dimigrasi sepenuhnya ke **Django CMS (Python)**. 

## Fitur Website
1. **Beranda penuh gaya**: Menampilkan slide deskripsi utama, lencana layanan 24 jam, dan visual premium.
2. **Layanan Unggulan**: Modul dinamis yang menyimpan data layanan (Tebus Resep, Konsultasi, Antar Obat, dll.).
3. **Katalog Produk Obat**: Penjualan obat dengan filter kategori (Obat Bebas, Obat Resep, Vitamin, dll.), paginasi, dan form pencarian produk.
4. **Halaman Pendukung**: Tentang Kami, Galeri Foto Kegiatan, Tim Farmasi Profesional, Blog Artikel Kesehatan, dan FAQ.
5. **Form Hubungi Kami**: Menyimpan pesan kontak masuk langsung ke database Django.
6. **Admin Panel & CMS**: Pengelolaan seluruh isi database melalui Django Admin and Django CMS.

---

## Persyaratan
- Python 3.8+ (Direkomendasikan Python 3.10 ke atas)
- Django 3.2+
- django-cms 5.0+

---

## Langkah Menjalankan Aplikasi

1. **Install Dependensi Python** (Jika belum terinstal):
   ```bash
   pip install Django django-cms djangocms-admin-style django-sekizai django-treebeard django-filter pillow
   ```

2. **Jalankan Migrasi Database**:
   ```bash
   python manage.py migrate
   ```

3. **Gunakan Seeder Data Awal**:
   Untuk mengisi website dengan data obat, kategori, FAQ, layanan, testimoni secara otomatis dan membuat akun administrator awal, jalankan perintah custom berikut:
   ```bash
   python manage.py seed_data
   ```

4. **Jalankan Development Server**:
   ```bash
   python manage.py runserver
   ```
   Akses website di browser lewat: `http://127.0.0.1:8000/`

---

## Akun Administrator (Superuser)
Gunakan akun ini untuk masuk ke Admin Panel (`http://127.0.0.1:8000/admin`):
- **Username**: `admin`
- **Password**: `admin123`
- **Email**: `admin@apoteksehat.com`

---

## Struktur Folder
- `core/`: Konfigurasi inti Django & Django CMS (`settings.py`, `urls.py`, dll.)
- `apotek/`: Aplikasi modul farmasi (model database, URL routing, views logic, custom filter, data seeder)
- `templates/`: Templates HTML Bootstrap yang dimigrasi dari Laravel Blade
- `laravel_old/`: Backup codebase Laravel asli untuk referensi historical Anda.

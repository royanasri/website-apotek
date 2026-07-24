from django.core.management.base import BaseCommand
from django.contrib.auth.models import User
from django.utils.text import slugify
from apotek.models import Category, Product, Service, Faq, Testimonial

class Command(BaseCommand):
    help = 'Seeds database with default apotek data'

    def handle(self, *args, **kwargs):
        # 1. Create superuser if none exists
        if not User.objects.filter(is_superuser=True).exists():
            User.objects.create_superuser('admin', 'admin@apoteksehat.com', 'admin123')
            self.stdout.write(self.style.SUCCESS("Superuser 'admin' created with password 'admin123'."))

        # 2. Seed Categories
        cat_obat_bebas, _ = Category.objects.get_or_create(
            slug='obat-bebas',
            defaults={'name': 'Obat Bebas', 'description': 'Obat yang dijual bebas tanpa resep penangung jawab'}
        )
        cat_resep, _ = Category.objects.get_or_create(
            slug='obat-resep',
            defaults={'name': 'Obat Resep', 'description': 'Obat keras yang memerlukan resep dokter'}
        )
        cat_vitamin, _ = Category.objects.get_or_create(
            slug='vitamin-suplemen',
            defaults={'name': 'Vitamin & Suplemen', 'description': 'Suplemen kesehatan, multivitamin, dan penguat imun'}
        )
        cat_alat, _ = Category.objects.get_or_create(
            slug='alat-kesehatan',
            defaults={'name': 'Alat Kesehatan', 'description': 'Perlengkapan medis sehari-hari'}
        )
        self.stdout.write(self.style.SUCCESS("Categories loaded."))

        # 3. Seed Products
        products_data = [
            # Obat Bebas
            {'category': cat_obat_bebas, 'name': 'Paracetamol 500mg', 'price': 12500, 'stock': 150, 'status': 'active', 'description': 'Meredakan sakit kepala, nyeri, dan demam ringan.'},
            {'category': cat_obat_bebas, 'name': 'Antasida Doen', 'price': 8000, 'stock': 200, 'status': 'active', 'description': 'Membantu menetralkan asam lambung berlebih.'},
            {'category': cat_obat_bebas, 'name': 'Bodrex Migra', 'price': 14000, 'stock': 120, 'status': 'active', 'description': 'Mengurangi intensitas migrain dan sakit kepala sebelah.'},
            # Obat Resep
            {'category': cat_resep, 'name': 'Amoxicillin 500mg', 'price': 25000, 'stock': 80, 'status': 'active', 'description': 'Antibiotik resep dokter untuk mengatasi infeksi bakteri.'},
            {'category': cat_resep, 'name': 'Cefadroxil 500mg', 'price': 45000, 'stock': 50, 'status': 'active', 'description': 'Mengobati berbagai macam infeksi bakteri tertentu.'},
            {'category': cat_resep, 'name': 'Metformin 500mg', 'price': 18000, 'stock': 90, 'status': 'active', 'description': 'Obat penurun kadar gula darah untuk penderita diabetes melitus tipe 2.'},
            # Vitamin
            {'category': cat_vitamin, 'name': 'Vitamin C Esters 500mg', 'price': 35000, 'stock': 100, 'status': 'active', 'description': 'Membantu memelihara daya tahan tubuh dan sintesis kolagen.'},
            {'category': cat_vitamin, 'name': 'Curcuma Plus Syrup', 'price': 29500, 'stock': 60, 'status': 'active', 'description': 'Membantu meningkatkan nafsu makan anak dan stamina tubuh.'},
            {'category': cat_vitamin, 'name': 'Neurobion Forte', 'price': 42000, 'stock': 110, 'status': 'active', 'description': 'Suplemen vitamin B kompleks untuk mencegah/mengobati neuropati.'},
        ]
        
        for p in products_data:
            p_slug = slugify(p['name'])
            Product.objects.get_or_create(
                slug=p_slug,
                defaults=p
            )
        self.stdout.write(self.style.SUCCESS("Products loaded."))

        # 4. Seed Services
        services_data = [
            {'name': 'Tebus Resep', 'icon': 'fa-file-prescription', 'description': 'Layanan penebusan resep dokter dengan obat yang dijamin 100% keasliannya dan harga wajar.'},
            {'name': 'Konsultasi Apoteker', 'icon': 'fa-user-md', 'description': 'Dapatkan arahan mengenai dosis, efek samping, dan cara penggunaan obat yang tepat dari Apoteker kami.'},
            {'name': 'Delivery Obat', 'icon': 'fa-motorcycle', 'description': 'Pesan secara online dan obat akan langsung diantar ke rumah Anda dengan cepat dan aman.'},
            {'name': 'Cek Tensi & Gula Darah', 'icon': 'fa-heartbeat', 'description': 'Kami melayani pemeriksaan tensi darah, gula darah, asam urat, dan kolesterol dengan akurat.'},
            {'name': 'Penyediaan Alkes', 'icon': 'fa-notes-medical', 'description': 'Menjual berbagai perlengkapan dan alat kesehatan untuk perawatan di rumah tangga Anda.'},
            {'name': 'Obat & Suplemen Bebas', 'icon': 'fa-capsules', 'description': 'Dapatkan suplemen vitamin dan obat bebas terlengkap agar menjaga imun dan stamina tubuh tetap fit.'},
        ]
        for s in services_data:
            Service.objects.get_or_create(
                name=s['name'],
                defaults=s
            )
        self.stdout.write(self.style.SUCCESS("Services loaded."))

        # 5. Seed FAQs
        faqs_data = [
            {'question': 'Apakah apotek melayani resep dari dokter manapun?', 'answer': 'Ya, kami melayani penebusan obat menggunakan resep dari dokter manapun, klinik, atau rumah sakit selama resep tersebut sah dan bukan obat terlarang.'},
            {'question': 'Apakah ada layanan delivery obat ke rumah?', 'answer': 'Betul, kami menyediakan fasilitas Delivery Obat untuk mempermudah Anda. Proses order bisa langsung melalui WhatsApp dan obat akan kami antar di hari yang sama.'},
            {'question': 'Bagaimana cara konsultasi dengan apoteker?', 'answer': 'Anda bisa datang langsung ke apotek kami untuk konsultasi gratis, atau bisa menghubungi kami via Live Chat / WA kapan saja pada jam operasional.'},
        ]
        for f in faqs_data:
            Faq.objects.get_or_create(
                question=f['question'],
                defaults=f
            )
        self.stdout.write(self.style.SUCCESS("FAQs loaded."))

        # 6. Seed Testimonials
        testimonials_data = [
            {'name': 'Budi Santoso', 'rating': 5, 'review': 'Pelayanan sangat ramah, apotekernya sangat informatif menjelaskan dosis obat.', 'status': 'approved'},
            {'name': 'Siti Rahma', 'rating': 5, 'review': 'Bisa bayar COD saat antaran delivery obat. Sangat membantu saat saya sakit dan sendirian di rumah.', 'status': 'approved'},
            {'name': 'Agus Salim', 'rating': 4, 'review': 'Obatnya selalu lengkap, tidak kapok beli di sini.', 'status': 'approved'},
        ]
        for t in testimonials_data:
            Testimonial.objects.get_or_create(
                name=t['name'],
                review=t['review'],
                defaults=t
            )
        self.stdout.write(self.style.SUCCESS("Testimonials loaded."))

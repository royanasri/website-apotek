from django.urls import path
from . import views

urlpatterns = [
    path('', views.home, name='home'),
    path('tentang', views.about, name='about'),
    path('layanan', views.services_view, name='services'),
    path('produk', views.products_view, name='products'),
    path('galeri', views.gallery_view, name='gallery'),
    path('tim', views.team_view, name='team'),
    path('blog', views.blog_view, name='blog'),
    path('faq', views.faq_view, name='faq'),
    path('kontak', views.contact_view, name='contact'),
    path('testimonial', views.submit_testimonial, name='submit_testimonial'),
    
    # Auth
    path('login', views.show_login, name='login'),
    path('logout', views.do_logout, name='logout'),
    
    # Admin
    path('admin/dashboard', views.admin_dashboard, name='admin_dashboard'),
]

from django.shortcuts import render, redirect
from django.contrib.auth import authenticate, login as auth_login, logout as auth_logout
from django.contrib.auth.decorators import login_required
from django.contrib import messages
from django.core.paginator import Paginator
from .models import Category, Product, Service, Faq, Testimonial, Contact

def home(request):
    services = Service.objects.all()[:6]
    products = Product.objects.filter(status='active').order_by('-created_at')[:8]
    testimonials = Testimonial.objects.filter(status='approved').order_by('-created_at')[:6]
    
    context = {
        'services': services,
        'products': products,
        'testimonials': testimonials,
    }
    return render(request, 'frontend/home.html', context)

def about(request):
    return render(request, 'frontend/about.html')

def services_view(request):
    services = Service.objects.all()
    return render(request, 'frontend/services.html', {'services': services})

def products_view(request):
    query = request.GET.get('q', '')
    product_list = Product.objects.filter(status='active').order_by('-created_at')
    
    if query:
        product_list = product_list.filter(name__icontains=query)
        
    paginator = Paginator(product_list, 12)
    page_number = request.GET.get('page')
    products = paginator.get_page(page_number)
    
    context = {
        'products': products,
        'query': query
    }
    return render(request, 'frontend/products.html', context)

def gallery_view(request):
    return render(request, 'frontend/gallery.html')

def team_view(request):
    return render(request, 'frontend/team.html')

def blog_view(request):
    return render(request, 'frontend/blog.html')

def faq_view(request):
    faqs = Faq.objects.all()
    return render(request, 'frontend/faq.html', {'faqs': faqs})

def contact_view(request):
    if request.method == 'POST':
        name = request.POST.get('name')
        email = request.POST.get('email')
        message = request.POST.get('message')
        Contact.objects.create(name=name, email=email, message=message)
        messages.success(request, 'Pesan Anda berhasil dikirim!')
        return redirect('contact')
    return render(request, 'frontend/contact.html')

def submit_testimonial(request):
    if request.method == 'POST':
        name = request.POST.get('name')
        rating = request.POST.get('rating', 5)
        review = request.POST.get('review')
        image = request.FILES.get('image', None)
        
        Testimonial.objects.create(
            name=name,
            rating=rating,
            review=review,
            image=image,
            status='pending'  # Belum tayang sampai disetujui admin
        )
        messages.success(request, 'Ulasan Anda berhasil dikirim dan akan segera ditinjau oleh Admin!')
        return redirect('contact')
    return redirect('contact')

def show_login(request):
    if request.user.is_authenticated:
        return redirect('admin_dashboard')
        
    if request.method == 'POST':
        email = request.POST.get('email')
        password = request.POST.get('password')
        # Since Django authenticates with username by default, we can find user by email or try email as username
        from django.contrib.auth.models import User
        try:
            # Let's get username from email
            user_obj = User.objects.get(email=email)
            username = user_obj.username
        except User.DoesNotExist:
            username = email # callback
            
        user = authenticate(request, username=username, password=password)
        if user is not None:
            auth_login(request, user)
            return redirect('admin_dashboard')
        else:
            messages.error(request, 'Email atau password salah.')
            
    return render(request, 'auth/login.html')

def do_logout(request):
    auth_logout(request)
    return redirect('home')

@login_required(login_url='login')
def admin_dashboard(request):
    stats = {
        'total_products': Product.objects.count(),
        'total_categories': Category.objects.count(),
    }
    return render(request, 'admin/dashboard.html', {'stats': stats})

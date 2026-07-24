<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Faq;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::take(6)->get();
        $products = Product::where('status', 'active')->latest()->take(8)->get();
        $testimonials = Testimonial::where('status', 'approved')->latest()->take(6)->get();
        
        return view('frontend.home', compact('services', 'products', 'testimonials'));
    }

    public function about() { return view('frontend.about'); }
    public function services() { return view('frontend.services'); }
    public function products() { 
        $products = Product::where('status', 'active')->paginate(12);
        return view('frontend.products', compact('products')); 
    }
    public function gallery() { return view('frontend.gallery'); }
    public function team() { return view('frontend.team'); }
    public function blog() { return view('frontend.blog'); }
    public function faq() {
        $faqs = Faq::all();
        return view('frontend.faq', compact('faqs'));
    }
    public function contact() { return view('frontend.contact'); }
}

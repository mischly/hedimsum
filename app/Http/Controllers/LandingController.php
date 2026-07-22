<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $bestMenus = Product::where('is_best_menu', true)
            ->latest()
            ->take(6)
            ->get();

        $testimonials = Testimonial::latest()
            ->take(4)
            ->get();

        return view('landing', compact('bestMenus', 'testimonials'));
    }
}

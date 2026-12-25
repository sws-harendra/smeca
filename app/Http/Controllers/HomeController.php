<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Director;
use App\Models\Faq;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Display the website home page.
     */
    public function index(): View
    {
        $categories = Category::withCount('products')
            ->orderBy('sort_order')
            ->get();

        $featuredProducts = Product::with('category')
            ->where('is_featured', true)
            ->take(6)
            ->get();

        $allProducts = Product::select('id', 'name', 'category_id')->orderBy('name')->get();

        $heroSlides = HeroSlide::query()->active()->get();
        if ($heroSlides->isEmpty()) {
            $heroSlides = collect([
                (object) [
                    'title' => 'SMECA Herbal Bathing Soap',
                    'image_url' => '/images/smeca-soap-blue-box.png',
                ],
            ]);
        }

        $directors = Director::query()->active()->get();
        $testimonials = Testimonial::query()->active()->get();
        $faqs = Faq::query()->active()->get();
        $siteSettings = SiteSetting::allMap();

        return view('pages.home', compact(
            'categories',
            'featuredProducts',
            'allProducts',
            'directors',
            'heroSlides',
            'testimonials',
            'faqs',
            'siteSettings'
        ));
    }
}

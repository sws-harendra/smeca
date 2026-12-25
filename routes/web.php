<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HeroSlideAdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryAdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SiteContentAdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SMECA INDUSTRY PRIVATE LIMITED
|--------------------------------------------------------------------------
*/

// Public Corporate & Brand Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [AboutController::class, 'index'])->name('about');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/b2b-oem-services', [ServiceController::class, 'b2b'])->name('services.b2b');
Route::get('/consultancy-marketing', [ServiceController::class, 'consultancy'])->name('services.consultancy');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/contact-us', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

// Dynamic SEO Sitemap
Route::get('/sitemap.xml', function () {
    $products = \App\Models\Product::select('slug', 'updated_at')->get();
    return response()->view('pages.sitemap', compact('products'))
        ->header('Content-Type', 'text/xml; charset=utf-8');
})->name('sitemap');

// Admin Authentication & Operations Portal
Route::prefix('admin')->group(function (): void {
    // Guest Authentication Routes
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

    // Root /admin shortcut handler
    Route::get('/', function () {
        return auth()->check()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('admin.login');
    });

    // Protected Admin Routes (Requires Auth)
    Route::middleware('auth')->group(function (): void {
        Route::get('/dashboard', [InquiryAdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/inquiries', [InquiryAdminController::class, 'index'])->name('admin.inquiries');
        Route::post('/inquiries/manual', [InquiryAdminController::class, 'storeManual'])->name('admin.inquiries.manual');
        Route::get('/inquiries/export', [InquiryAdminController::class, 'export'])->name('admin.inquiries.export');
        Route::patch('/inquiries/{inquiry}/status', [InquiryAdminController::class, 'updateStatus'])->name('admin.inquiries.status');
        Route::delete('/inquiries/{inquiry}', [InquiryAdminController::class, 'destroy'])->name('admin.inquiries.destroy');
        Route::get('/products', [InquiryAdminController::class, 'products'])->name('admin.products');
        Route::post('/products', [InquiryAdminController::class, 'storeProduct'])->name('admin.products.store');
        Route::put('/products/{product}', [InquiryAdminController::class, 'updateProduct'])->name('admin.products.update');
        Route::delete('/products/{product}', [InquiryAdminController::class, 'destroyProduct'])->name('admin.products.destroy');
        Route::get('/hero-slides', [HeroSlideAdminController::class, 'index'])->name('admin.hero-slides');
        Route::post('/hero-slides', [HeroSlideAdminController::class, 'store'])->name('admin.hero-slides.store');
        Route::patch('/hero-slides/{heroSlide}', [HeroSlideAdminController::class, 'update'])->name('admin.hero-slides.update');
        Route::patch('/hero-slides/{heroSlide}/toggle', [HeroSlideAdminController::class, 'toggle'])->name('admin.hero-slides.toggle');
        Route::delete('/hero-slides/{heroSlide}', [HeroSlideAdminController::class, 'destroy'])->name('admin.hero-slides.destroy');
        Route::get('/site-content', [SiteContentAdminController::class, 'index'])->name('admin.site-content');
        Route::patch('/site-content/settings', [SiteContentAdminController::class, 'updateSettings'])->name('admin.site-settings.update');
        Route::post('/site-content/directors', [SiteContentAdminController::class, 'storeDirector'])->name('admin.directors.store');
        Route::patch('/site-content/directors/{director}', [SiteContentAdminController::class, 'updateDirector'])->name('admin.directors.update');
        Route::delete('/site-content/directors/{director}', [SiteContentAdminController::class, 'destroyDirector'])->name('admin.directors.destroy');
        Route::post('/site-content/testimonials', [SiteContentAdminController::class, 'storeTestimonial'])->name('admin.testimonials.store');
        Route::patch('/site-content/testimonials/{testimonial}', [SiteContentAdminController::class, 'updateTestimonial'])->name('admin.testimonials.update');
        Route::delete('/site-content/testimonials/{testimonial}', [SiteContentAdminController::class, 'destroyTestimonial'])->name('admin.testimonials.destroy');
        Route::post('/site-content/faqs', [SiteContentAdminController::class, 'storeFaq'])->name('admin.faqs.store');
        Route::patch('/site-content/faqs/{faq}', [SiteContentAdminController::class, 'updateFaq'])->name('admin.faqs.update');
        Route::delete('/site-content/faqs/{faq}', [SiteContentAdminController::class, 'destroyFaq'])->name('admin.faqs.destroy');
        Route::post('/site-content/milestones', [SiteContentAdminController::class, 'storeMilestone'])->name('admin.milestones.store');
        Route::patch('/site-content/milestones/{milestone}', [SiteContentAdminController::class, 'updateMilestone'])->name('admin.milestones.update');
        Route::delete('/site-content/milestones/{milestone}', [SiteContentAdminController::class, 'destroyMilestone'])->name('admin.milestones.destroy');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    });
});

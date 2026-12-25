<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Director;
use App\Models\Faq;
use App\Models\HeroSlide;
use App\Models\Inquiry;
use App\Models\Milestone;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SmecaWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test the home page returns 200 and displays SMECA brand info.
     */
    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SMECA INDUSTRY PRIVATE LIMITED');
        $response->assertSee('Ayurvedic');
        $response->assertSee('Aurangabad');
        $response->assertSee('Gaya');
        $response->assertSee('Design and Development by');
        $response->assertSee('Startup Web Support');
    }

    /**
     * Test About Us page lists all 4 Board of Directors and operating region.
     */
    public function test_about_page_displays_all_directors_and_bihar_presence(): void
    {
        $response = $this->get('/about-us');

        $response->assertStatus(200);
        $response->assertSee('Sanjit Kumar');
        $response->assertSee('Sonu Kumar');
        $response->assertSee('Sarina Kumari');
        $response->assertSee('Yogendra Das');
        $response->assertSee('Aurangabad');
        $response->assertSee('Gaya');
        $response->assertSee('Design and Development by');
        $response->assertSee('Startup Web Support');
    }

    /**
     * Test the dynamic product listing page.
     */
    public function test_products_page_displays_dynamic_catalog_and_filters(): void
    {
        $response = $this->get('/products');

        $response->assertStatus(200);
        $response->assertSee('SMECA Kumkumadi Miraculous Beauty Tailam');
        $response->assertSee('Enquire Now');

        // Test category filter
        $catResponse = $this->get('/products?category=ayurvedic');
        $catResponse->assertStatus(200);

        // Test search filter
        $searchResponse = $this->get('/products?search=Saffron');
        $searchResponse->assertStatus(200);
    }

    /**
     * Test product detail page.
     */
    public function test_product_detail_page_loads_with_specifications(): void
    {
        $product = Product::first();

        $response = $this->get('/products/' . $product->slug);

        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee($product->moq);
    }

    /**
     * Test B2B OEM and Consultancy pages load.
     */
    public function test_services_pages_load_successfully(): void
    {
        $b2b = $this->get('/b2b-oem-services');
        $b2b->assertStatus(200);
        $b2b->assertSee('Third-Party Contract Manufacturing');

        $consultancy = $this->get('/consultancy-marketing');
        $consultancy->assertStatus(200);
        $consultancy->assertSee('Consultancy & Marketing');
    }

    /**
     * Test inquiry submission saves into database.
     */
    public function test_inquiry_submission_stores_record_successfully(): void
    {
        $product = Product::first();

        $payload = [
            'name' => 'Rajesh Sharma',
            'company_name' => 'Patna Wellness Retail',
            'phone' => '+91 94310 12345',
            'email' => 'rajesh@patnawellness.com',
            'inquiry_type' => 'product',
            'product_id' => $product->id,
            'product_name' => $product->name,
            'message' => 'We want to order 500 units of Kumkumadi Tailam for our Gaya & Aurangabad stores.',
        ];

        $response = $this->post('/contact-us', $payload);

        $response->assertSessionHas('success_message');
        $response->assertRedirect();

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Rajesh Sharma',
            'email' => 'rajesh@patnawellness.com',
            'phone' => '+91 94310 12345',
            'inquiry_type' => 'product',
            'status' => 'new',
        ]);
    }

    /**
     * Test admin inquiries management dashboard loads and shows inquiries.
     */
    public function test_admin_inquiries_dashboard_renders(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        Inquiry::create([
            'name' => 'Vikas Verma',
            'company_name' => 'Verma Naturals',
            'phone' => '+91 98000 11122',
            'email' => 'vikas@vermanaturals.in',
            'inquiry_type' => 'b2b_oem',
            'product_name' => 'Herbal Hair Oil OEM',
            'message' => 'Requesting private label contract quotation.',
            'status' => 'new',
        ]);

        $response = $this->actingAs($user)->get('/admin/inquiries');

        $response->assertStatus(200);
        $response->assertSee('Vikas Verma');
        $response->assertSee('Verma Naturals');
    }

    /**
     * Test admin login and authentication flow.
     */
    public function test_admin_login_redirects_and_authenticates(): void
    {
        // 1. Guest redirected to login
        $guest = $this->get('/admin');
        $guest->assertRedirect('/admin/login');

        $loginPage = $this->get('/admin/login');
        $loginPage->assertStatus(200);
        $loginPage->assertSee('Administrative Access');

        // 2. Successful login with seeded admin
        $loginSubmit = $this->post('/admin/login', [
            'email' => 'admin@smeca.com',
            'password' => 'admin@123',
        ]);

        $loginSubmit->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();

        // 3. Logout
        $logout = $this->post('/admin/logout');
        $logout->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    /**
     * Test admin advanced features: products view, CSV export, and manual lead entry.
     */
    public function test_admin_advanced_features(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        // 1. Admin Products Catalog View
        $prodResponse = $this->actingAs($user)->get('/admin/products');
        $prodResponse->assertStatus(200);
        $prodResponse->assertSee('Active Formulations');

        // 2. CSV Export
        $exportResponse = $this->actingAs($user)->get('/admin/inquiries/export');
        $exportResponse->assertStatus(200);
        $exportResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        // 3. Manual Lead Logging
        $manualLead = $this->actingAs($user)->post('/admin/inquiries/manual', [
            'name' => 'Govind Jha',
            'company_name' => 'Mithila Retailers',
            'phone' => '+91 94311 22334',
            'email' => 'govind@mithilaretail.com',
            'inquiry_type' => 'distributorship',
            'product_name' => 'Super Stockist Inquiry',
            'status' => 'in_discussion',
            'message' => 'Interested in super stockist distribution across North Bihar.',
        ]);

        $manualLead->assertRedirect();
        $this->assertDatabaseHas('inquiries', [
            'name' => 'Govind Jha',
            'email' => 'govind@mithilaretail.com',
            'status' => 'in_discussion',
        ]);
    }

    /**
     * Test admin appearance customizer, modular partials, and white sidebar layout.
     */
    public function test_admin_appearance_and_modular_layout(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertStatus(200);
        // Verify pure white sidebar elements
        $response->assertSee('adminSidebar');
        $response->assertSee('bg-white text-[#203a31]', false);
        $response->assertSee('Secure Sign Out');
        // Verify theme customizer drawer & options
        $response->assertSee('themeCustomizerDrawer');
        $response->assertSee('Appearance Studio');
        $response->assertSee('Light Executive');
        $response->assertSee('Midnight Dark');
        $response->assertSee('Ayurvedic Forest');
        $response->assertSee('Plus Jakarta Sans');
        $response->assertSee('Playfair Display');
        $response->assertSee('smeca_admin_customizer_v2');

        // Verify top executive header (matching reference design)
        $response->assertSee('SMECA INDUSTRY PVT. LTD.');
        $response->assertSee('headerLiveTime');
        $response->assertSee('INQUIRIES DESK');

        // Verify executive vibrant metric cards (matching reference design)
        $response->assertSee('stat-card-gradient-1');
        $response->assertSee('stat-card-gradient-2');
        $response->assertSee('stat-card-glass');

        // Verify footer developer credit
        $response->assertSee('Startup Web Support');
    }

    /**
     * Test dynamic SEO sitemap generates valid XML.
     */
    public function test_sitemap_xml_generates_valid_response(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/xml; charset=utf-8');
        $response->assertSee('<urlset', false);
        $response->assertSee(url('/'), false);
    }

    /**
     * Test the blog listing page renders with magazine layout.
     */
    public function test_blog_index_renders_with_magazine_hero(): void
    {
        $response = $this->get('/blog');

        $response->assertStatus(200);
        $response->assertSee('BLOG');
        $response->assertSee('01');
        $response->assertSee('About Author');
        $response->assertSee('PERFUMES & SCENTS', false);
        $response->assertSee('Ayurvedic Skincare Tips');
    }

    /**
     * Test a specific blog article page renders.
     */
    public function test_blog_article_detail_renders(): void
    {
        $response = $this->get('/blog/ayurvedic-skincare-tips-reviews-formulation-advice');

        $response->assertStatus(200);
        $response->assertSee('Ayurvedic Skincare Tips');
        $response->assertSee('Dr. Sarina Kumari');
        $response->assertSee('SMECA Quality');
    }

    /**
     * Test navbar displays Blog link.
     */
    public function test_navbar_displays_blog_link(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('blog.index'));
        $response->assertSee('Blog');
    }

    /**
     * Test admin products page renders with add button, edit modals, and formulation actions.
     */
    public function test_admin_products_catalog_renders_with_add_and_edit_features(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        $response = $this->actingAs($user)->get('/admin/products');

        $response->assertStatus(200);
        $response->assertSee('+ Add Formulation');
        $response->assertSee('createProductModal');
        $response->assertSee('editProductModal');
        $response->assertSee('openEditProductModal');
        $response->assertSee('Active Formulations Directory');
    }

    /**
     * Test admin can create a new formulation in the catalog.
     */
    public function test_admin_can_create_new_formulation(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();
        $category = Category::first();

        $response = $this->actingAs($user)->post('/admin/products', [
            'name' => 'SMECA Royal Saffron Night Cream',
            'category_id' => $category->id,
            'tagline' => 'Luxury Botanical Night Emulsion',
            'volume_size' => '50g Glass Jar',
            'moq' => '300 Units',
            'status' => 'Available',
            'key_ingredients' => 'Kesar, Sandalwood, Almond Oil',
            'benefits' => 'Deep cellular nourishment, overnight hydration',
            'short_description' => 'A rich, restorative cream formulated with premium herbal actives for supple skin.',
            'description' => 'Manufactured under GMP standards with cold-pressed botanical oils.',
            'is_ayurvedic' => '1',
            'b2b_available' => '1',
            'is_featured' => '1',
        ]);

        $response->assertRedirect('/admin/products');
        $response->assertSessionHas('status_updated');

        $this->assertDatabaseHas('products', [
            'name' => 'SMECA Royal Saffron Night Cream',
            'slug' => 'smeca-royal-saffron-night-cream',
            'category_id' => $category->id,
            'is_ayurvedic' => true,
        ]);
    }

    /**
     * Test admin can update an existing formulation.
     */
    public function test_admin_can_update_existing_formulation(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();
        $product = Product::first();
        $category = Category::latest('id')->first();

        $response = $this->actingAs($user)->put('/admin/products/' . $product->id, [
            'name' => 'Updated ' . $product->name,
            'category_id' => $category->id,
            'tagline' => 'Updated Tagline Text',
            'volume_size' => '200 ml Extra Pack',
            'moq' => '500 Units Bulk',
            'status' => 'Available',
            'key_ingredients' => 'Updated Ingredients',
            'benefits' => 'Updated Benefits',
            'short_description' => 'Updated short description for test.',
            'description' => 'Updated detailed description.',
            'is_ayurvedic' => '1',
            'b2b_available' => '1',
        ]);

        $response->assertRedirect('/admin/products');
        $response->assertSessionHas('status_updated');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated ' . $product->name,
            'moq' => '500 Units Bulk',
        ]);
    }

    /**
     * Test admin can remove a formulation from catalog.
     */
    public function test_admin_can_delete_formulation(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();
        $product = Product::create([
            'category_id' => Category::first()->id,
            'name' => 'Temporary Formulation For Deletion',
            'slug' => 'temp-formulation-delete',
            'tagline' => 'Temporary',
            'short_description' => 'To be deleted',
            'status' => 'Available',
            'is_ayurvedic' => false,
            'b2b_available' => true,
        ]);

        $response = $this->actingAs($user)->delete('/admin/products/' . $product->id);

        $response->assertRedirect('/admin/products');
        $response->assertSessionHas('status_updated');
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    /**
     * Test admin can upload a custom image file when creating and updating a formulation.
     */
    public function test_admin_can_upload_product_image_on_create_and_update(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();
        $category = Category::first();

        $createResponse = $this->actingAs($user)->post('/admin/products', [
            'name' => 'SMECA Uploaded Herbal Soap',
            'category_id' => $category->id,
            'status' => 'Available',
            'short_description' => 'Custom uploaded herbal soap.',
            'image' => UploadedFile::fake()->image('soap-front.png', 200, 200),
        ]);

        $createResponse->assertRedirect('/admin/products');

        $product = Product::where('slug', 'smeca-uploaded-herbal-soap')->firstOrFail();
        $firstImagePath = $product->image_url;
        $this->assertStringStartsWith('/images/products/', $firstImagePath);
        $this->assertFileExists(public_path(ltrim($firstImagePath, '/')));

        $updateResponse = $this->actingAs($user)->put('/admin/products/' . $product->id, [
            'name' => 'SMECA Uploaded Herbal Soap',
            'category_id' => $category->id,
            'status' => 'Available',
            'short_description' => 'Updated custom uploaded herbal soap.',
            'image' => UploadedFile::fake()->image('soap-updated.jpg', 200, 200),
        ]);

        $updateResponse->assertRedirect('/admin/products');
        $product->refresh();

        $secondImagePath = $product->image_url;
        $this->assertNotEquals($firstImagePath, $secondImagePath);
        $this->assertFileDoesNotExist(public_path(ltrim($firstImagePath, '/')));
        $this->assertFileExists(public_path(ltrim($secondImagePath, '/')));

        // Cleanup uploaded test file
        File::delete(public_path(ltrim($secondImagePath, '/')));
    }

    /**
     * Test home page renders admin-managed hero slides and admin can upload, toggle, and delete slides.
     */
    public function test_admin_can_manage_hero_slides_and_home_displays_active_slides(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        // Admin creates a custom hero slide via upload
        $createResponse = $this->actingAs($user)->post('/admin/hero-slides', [
            'title' => 'Custom Admin Hero Soap',
            'sort_order' => 10,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('hero-custom.png', 400, 400),
        ]);

        $createResponse->assertRedirect('/admin/hero-slides');

        $slide = HeroSlide::where('title', 'Custom Admin Hero Soap')->firstOrFail();
        $this->assertStringStartsWith('/images/hero-slides/', $slide->image_url);
        $this->assertFileExists(public_path(ltrim($slide->image_url, '/')));

        // Home page renders the active slide image from Admin
        $homeActive = $this->get('/');
        $homeActive->assertStatus(200);
        $homeActive->assertSee($slide->image_url);

        // Admin pauses the slide
        $toggleResponse = $this->actingAs($user)->patch('/admin/hero-slides/' . $slide->id . '/toggle');
        $toggleResponse->assertRedirect('/admin/hero-slides');
        $this->assertFalse($slide->fresh()->is_active);

        // Paused slide is no longer shown on home
        $homePaused = $this->get('/');
        $homePaused->assertDontSee($slide->image_url);

        // Admin deletes slide and uploaded file is removed
        $uploadedFilePath = public_path(ltrim($slide->image_url, '/'));
        $deleteResponse = $this->actingAs($user)->delete('/admin/hero-slides/' . $slide->id);
        $deleteResponse->assertRedirect('/admin/hero-slides');
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        $this->assertFileDoesNotExist($uploadedFilePath);
    }

    /**
     * Test admin login page does not display hardcoded credentials.
     */
    public function test_admin_login_page_hides_default_credentials(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertDontSee('admin@123');
        $response->assertDontSee('admin@smeca.com');
        $response->assertDontSee('Default Access Credentials');
    }

    /**
     * Test admin can manage directors, site settings, testimonials, FAQs, and milestones and changes reflect publicly.
     */
    public function test_admin_can_update_directors_and_static_site_content(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        // Update site settings
        $this->actingAs($user)->patch('/admin/site-content/settings', [
            'hero_title' => 'SMECA Custom Herbal Soap',
            'hero_subtitle' => 'Updated subtitle from Admin.',
            'hero_price_label' => 'Special launch pack at',
            'hero_price_value' => '₹999.00',
            'hero_price_note' => '(Direct Factory)',
            'hero_cta_text' => 'Buy Herbal Box',
            'hero_location_badge' => 'Aurangabad & Gaya, Bihar',
            'company_description' => 'Updated company footer description.',
            'operating_region' => 'South Bihar',
            'contact_phone' => '+91 99999 88888',
            'contact_email' => 'hello@smeca.test',
            'contact_hours' => 'Mon-Sat 10-6',
            'aurangabad_address' => 'New Aurangabad Plant',
            'gaya_address' => 'New Gaya Hub',
            'footer_copyright' => '© 2026 SMECA Updated',
        ])->assertRedirect('/admin/site-content');

        // Add a new Director
        $this->actingAs($user)->post('/admin/site-content/directors', [
            'name' => 'Amitabh Sinha',
            'title' => 'Managing Director',
            'role' => 'Director & Clinical Operations',
            'focus' => 'Quality & R&D',
            'bio' => 'Leads clinical quality assurance.',
            'is_active' => '1',
        ])->assertRedirect('/admin/site-content');

        // Add Testimonial, FAQ, Milestone
        $this->actingAs($user)->post('/admin/site-content/testimonials', [
            'name' => 'Meera Devi',
            'designation' => 'Distributor, Gaya',
            'badge' => 'Partner',
            'rating' => 5,
            'quote' => 'Authentic herbal soaps with great repeat demand.',
        ])->assertRedirect('/admin/site-content');

        $this->actingAs($user)->post('/admin/site-content/faqs', [
            'question' => 'Is SMECA Herbal Soap paraben free?',
            'answer' => 'Yes, 100% paraben and sulfate free.',
        ])->assertRedirect('/admin/site-content');

        $this->actingAs($user)->post('/admin/site-content/milestones', [
            'year' => '2027',
            'title' => 'New Herbal Soap Line',
            'description' => 'Expanded bathing soap production.',
        ])->assertRedirect('/admin/site-content');

        // Verify public pages reflect all admin updates
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('SMECA Custom Herbal Soap');
        $home->assertSee('₹999.00');
        $home->assertSee('Amitabh Sinha');
        $home->assertSee('Meera Devi');
        $home->assertSee('Is SMECA Herbal Soap paraben free?');
        $home->assertSee('© 2026 SMECA Updated');

        $about = $this->get('/about-us');
        $about->assertStatus(200);
        $about->assertSee('Amitabh Sinha');
        $about->assertSee('New Herbal Soap Line');

        $contact = $this->get('/contact-us');
        $contact->assertStatus(200);
        $contact->assertSee('+91 99999 88888');
        $contact->assertSee('New Aurangabad Plant');
        $contact->assertSee('Amitabh Sinha');
    }
}

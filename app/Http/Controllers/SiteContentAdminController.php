<?php

namespace App\Http\Controllers;

use App\Models\Director;
use App\Models\Faq;
use App\Models\Milestone;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SiteContentAdminController extends Controller
{
    /**
     * Display the Site Content & Directors management portal.
     */
    public function index(): View
    {
        $directors = Director::query()->orderBy('sort_order')->orderBy('id')->get();
        $testimonials = Testimonial::query()->orderBy('sort_order')->orderBy('id')->get();
        $faqs = Faq::query()->orderBy('sort_order')->orderBy('id')->get();
        $milestones = Milestone::query()->orderBy('sort_order')->orderBy('id')->get();
        $settings = SiteSetting::allMap();

        return view('admin.site-content', compact(
            'directors',
            'testimonials',
            'faqs',
            'milestones',
            'settings'
        ));
    }

    /**
     * Update global Hero, Contact, and Footer settings.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:500'],
            'hero_price_label' => ['required', 'string', 'max:255'],
            'hero_price_value' => ['required', 'string', 'max:100'],
            'hero_price_note' => ['nullable', 'string', 'max:150'],
            'hero_cta_text' => ['required', 'string', 'max:100'],
            'hero_location_badge' => ['nullable', 'string', 'max:200'],
            'company_description' => ['required', 'string', 'max:600'],
            'operating_region' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'string', 'max:255'],
            'contact_hours' => ['nullable', 'string', 'max:255'],
            'aurangabad_address' => ['required', 'string', 'max:400'],
            'gaya_address' => ['required', 'string', 'max:400'],
            'footer_copyright' => ['required', 'string', 'max:255'],
        ]);

        SiteSetting::setMany($validated);

        return redirect()->route('admin.site-content')->with('status_updated', 'Hero, contact, and footer settings updated successfully.');
    }

    /**
     * Store a new Board Director.
     */
    public function storeDirector(Request $request): RedirectResponse
    {
        $validated = $this->validateDirector($request);
        $validated['initials'] = $this->resolveInitials($validated['name'], $validated['initials'] ?? null);
        $validated['sort_order'] = $validated['sort_order'] ?? (((int) Director::max('sort_order')) + 1);
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        if ($request->hasFile('photo')) {
            $validated['photo_url'] = $this->persistDirectorPhoto($request, $validated['name']);
        }
        unset($validated['photo']);

        Director::create($validated);

        return redirect()->route('admin.site-content')->with('status_updated', "Director '{$validated['name']}' added to the Board.");
    }

    /**
     * Update an existing Board Director.
     */
    public function updateDirector(Request $request, Director $director): RedirectResponse
    {
        $validated = $this->validateDirector($request);
        $validated['initials'] = $this->resolveInitials($validated['name'], $validated['initials'] ?? null);
        $validated['sort_order'] = $validated['sort_order'] ?? $director->sort_order;
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $newPhoto = $this->persistDirectorPhoto($request, $validated['name']);
            $this->deleteDirectorPhoto($director->photo_url);
            $validated['photo_url'] = $newPhoto;
        }
        unset($validated['photo']);

        $director->update($validated);

        return redirect()->route('admin.site-content')->with('status_updated', "Director '{$director->name}' updated.");
    }

    /**
     * Delete a Board Director.
     */
    public function destroyDirector(Director $director): RedirectResponse
    {
        $name = $director->name;
        $this->deleteDirectorPhoto($director->photo_url);
        $director->delete();

        return redirect()->route('admin.site-content')->with('status_updated', "Director '{$name}' removed.");
    }

    /**
     * Store a new Testimonial.
     */
    public function storeTestimonial(Request $request): RedirectResponse
    {
        $validated = $this->validateTestimonial($request);
        $validated['sort_order'] = $validated['sort_order'] ?? (((int) Testimonial::max('sort_order')) + 1);
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        Testimonial::create($validated);

        return redirect()->route('admin.site-content')->with('status_updated', 'Testimonial added.');
    }

    /**
     * Update an existing Testimonial.
     */
    public function updateTestimonial(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $this->validateTestimonial($request);
        $validated['sort_order'] = $validated['sort_order'] ?? $testimonial->sort_order;
        $validated['is_active'] = $request->boolean('is_active');

        $testimonial->update($validated);

        return redirect()->route('admin.site-content')->with('status_updated', 'Testimonial updated.');
    }

    /**
     * Delete a Testimonial.
     */
    public function destroyTestimonial(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->route('admin.site-content')->with('status_updated', 'Testimonial deleted.');
    }

    /**
     * Store a new FAQ.
     */
    public function storeFaq(Request $request): RedirectResponse
    {
        $validated = $this->validateFaq($request);
        $validated['sort_order'] = $validated['sort_order'] ?? (((int) Faq::max('sort_order')) + 1);
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        Faq::create($validated);

        return redirect()->route('admin.site-content')->with('status_updated', 'FAQ added.');
    }

    /**
     * Update an existing FAQ.
     */
    public function updateFaq(Request $request, Faq $faq): RedirectResponse
    {
        $validated = $this->validateFaq($request);
        $validated['sort_order'] = $validated['sort_order'] ?? $faq->sort_order;
        $validated['is_active'] = $request->boolean('is_active');

        $faq->update($validated);

        return redirect()->route('admin.site-content')->with('status_updated', 'FAQ updated.');
    }

    /**
     * Delete an FAQ.
     */
    public function destroyFaq(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.site-content')->with('status_updated', 'FAQ deleted.');
    }

    /**
     * Store a new Milestone.
     */
    public function storeMilestone(Request $request): RedirectResponse
    {
        $validated = $this->validateMilestone($request);
        $validated['sort_order'] = $validated['sort_order'] ?? (((int) Milestone::max('sort_order')) + 1);
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        Milestone::create($validated);

        return redirect()->route('admin.site-content')->with('status_updated', 'Milestone added.');
    }

    /**
     * Update an existing Milestone.
     */
    public function updateMilestone(Request $request, Milestone $milestone): RedirectResponse
    {
        $validated = $this->validateMilestone($request);
        $validated['sort_order'] = $validated['sort_order'] ?? $milestone->sort_order;
        $validated['is_active'] = $request->boolean('is_active');

        $milestone->update($validated);

        return redirect()->route('admin.site-content')->with('status_updated', 'Milestone updated.');
    }

    /**
     * Delete a Milestone.
     */
    public function destroyMilestone(Milestone $milestone): RedirectResponse
    {
        $milestone->delete();

        return redirect()->route('admin.site-content')->with('status_updated', 'Milestone deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateDirector(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:100'],
            'role' => ['required', 'string', 'max:255'],
            'focus' => ['nullable', 'string', 'max:255'],
            'bio' => ['required', 'string', 'max:1000'],
            'initials' => ['nullable', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTestimonial(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            'badge' => ['required', 'string', 'max:100'],
            'quote' => ['required', 'string', 'max:1000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFaq(Request $request): array
    {
        return $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateMilestone(Request $request): array
    {
        return $request->validate([
            'year' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function resolveInitials(string $name, ?string $given): string
    {
        if (!empty(trim((string) $given))) {
            return strtoupper(substr(trim((string) $given), 0, 4));
        }

        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        return $initials ?: 'D';
    }

    private function persistDirectorPhoto(Request $request, string $name): string
    {
        $file = $request->file('photo');
        $directory = public_path('images/directors');
        File::ensureDirectoryExists($directory);

        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = Str::slug($name) . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(6)) . '.' . $extension;
        $file->move($directory, $filename);

        return '/images/directors/' . $filename;
    }

    private function deleteDirectorPhoto(?string $photoUrl): void
    {
        if (empty($photoUrl) || !str_starts_with($photoUrl, '/images/directors/')) {
            return;
        }

        $fullPath = public_path(ltrim($photoUrl, '/'));
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}

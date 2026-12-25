<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HeroSlideAdminController extends Controller
{
    /**
     * Display the Hero Slider management console.
     */
    public function index(): View
    {
        $slides = HeroSlide::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.hero-slides', compact('slides'));
    }

    /**
     * Store a newly uploaded hero slider image.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['required_without:preset_image_url', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'preset_image_url' => ['nullable', 'string', 'max:500'],
        ]);

        $imageUrl = $this->persistHeroSlideImage($request, $validated['title'] ?? 'hero-slide', $validated['preset_image_url'] ?? null);
        $nextOrder = $validated['sort_order'] ?? (((int) HeroSlide::max('sort_order')) + 1);

        HeroSlide::create([
            'title' => $validated['title'] ?: 'SMECA Herbal Bathing Soap',
            'image_url' => $imageUrl,
            'sort_order' => $nextOrder,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()->route('admin.hero-slides')->with('status_updated', 'Hero slide added and synced to the home slider.');
    }

    /**
     * Update a hero slide's title, sort order, or image.
     */
    public function update(Request $request, HeroSlide $heroSlide): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $updateData = [
            'title' => $validated['title'] ?: $heroSlide->title,
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            $newUrl = $this->persistHeroSlideImage($request, $updateData['title'] ?? 'hero-slide');
            $this->deleteUploadedSlideFile($heroSlide->image_url);
            $updateData['image_url'] = $newUrl;
        }

        $heroSlide->update($updateData);

        return redirect()->route('admin.hero-slides')->with('status_updated', 'Hero slide updated successfully.');
    }

    /**
     * Toggle active status of a hero slide.
     */
    public function toggle(HeroSlide $heroSlide): RedirectResponse
    {
        $heroSlide->update([
            'is_active' => !$heroSlide->is_active,
        ]);

        $state = $heroSlide->is_active ? 'activated' : 'paused';

        return redirect()->route('admin.hero-slides')->with('status_updated', "Hero slide '{$heroSlide->title}' {$state}.");
    }

    /**
     * Delete a hero slide and clean up custom uploaded file.
     */
    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $title = $heroSlide->title;
        $this->deleteUploadedSlideFile($heroSlide->image_url);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides')->with('status_updated', "Hero slide '{$title}' removed.");
    }

    /**
     * Move uploaded hero slide image into public/images/hero-slides or return selected preset.
     */
    private function persistHeroSlideImage(Request $request, string $title, ?string $presetUrl = null): string
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $directory = public_path('images/hero-slides');
            File::ensureDirectoryExists($directory);

            $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
            $filename = Str::slug($title ?: 'hero-slide') . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(6)) . '.' . $extension;
            $file->move($directory, $filename);

            return '/images/hero-slides/' . $filename;
        }

        return $presetUrl ?: '/images/smeca-soap-blue-box.png';
    }

    /**
     * Delete a custom uploaded hero slide file if it resides in public/images/hero-slides.
     */
    private function deleteUploadedSlideFile(?string $imageUrl): void
    {
        if (empty($imageUrl) || !str_starts_with($imageUrl, '/images/hero-slides/')) {
            return;
        }

        $fullPath = public_path(ltrim($imageUrl, '/'));
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}

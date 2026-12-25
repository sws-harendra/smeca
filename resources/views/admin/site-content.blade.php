@extends('admin.layouts.admin')

@section('title', 'Site Content & Directors | SMECA Admin')
@section('page_name', 'Site Content & Directors')
@section('module_name', 'DYNAMIC CONTENT CMS')

@section('content')

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-serif-display font-medium text-[#203a31]">
            Site Content, Directors & Settings
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Manage Board of Directors, Hero copy, Contact details, Testimonials, FAQs, and About Milestones from one place.
        </p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('home') }}" target="_blank"
           class="bg-[#203a31] hover:bg-[#14221c] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition flex items-center gap-1.5 shadow-xs">
            <span>View Live Site</span>
        </a>
    </div>
</div>

@if(session('status_updated'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-center justify-between shadow-2xs">
        <span class="font-semibold">{{ session('status_updated') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 font-bold px-2 py-1">&times;</button>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs shadow-2xs">
        <div class="font-bold mb-1">Please fix the following errors:</div>
        <ul class="list-disc pl-6 space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Quick Anchor Tabs -->
<div class="flex flex-wrap gap-2 mb-6 sticky top-20 z-20 bg-[#f6f8f3]/95 backdrop-blur-xs py-2">
    <a href="#section-directors" class="px-3.5 py-2 rounded-xl bg-white border border-stone-200 text-xs font-bold text-[#203a31] hover:bg-[#203a31] hover:text-white transition">Board of Directors ({{ $directors->count() }})</a>
    <a href="#section-settings" class="px-3.5 py-2 rounded-xl bg-white border border-stone-200 text-xs font-bold text-[#203a31] hover:bg-[#203a31] hover:text-white transition">Hero, Contact & Footer</a>
    <a href="#section-testimonials" class="px-3.5 py-2 rounded-xl bg-white border border-stone-200 text-xs font-bold text-[#203a31] hover:bg-[#203a31] hover:text-white transition">Testimonials ({{ $testimonials->count() }})</a>
    <a href="#section-faqs" class="px-3.5 py-2 rounded-xl bg-white border border-stone-200 text-xs font-bold text-[#203a31] hover:bg-[#203a31] hover:text-white transition">FAQs ({{ $faqs->count() }})</a>
    <a href="#section-milestones" class="px-3.5 py-2 rounded-xl bg-white border border-stone-200 text-xs font-bold text-[#203a31] hover:bg-[#203a31] hover:text-white transition">Milestones ({{ $milestones->count() }})</a>
</div>

<!-- =========================================================================
     1. BOARD OF DIRECTORS
     ========================================================================= -->
<section id="section-directors" class="bg-white rounded-2xl border border-stone-200 shadow-xs p-6 mb-8 space-y-6">
    <div class="flex items-center justify-between border-b border-stone-100 pb-3">
        <div>
            <h2 class="text-lg font-serif-display font-medium text-[#203a31]">1. Board of Directors</h2>
            <p class="text-xs text-slate-500">Shown on Home, About Us, Contact, and Footer across the site.</p>
        </div>
    </div>

    <!-- Add Director Form -->
    <form action="{{ route('admin.directors.store') }}" method="POST" enctype="multipart/form-data" class="bg-stone-50 border border-stone-200 rounded-xl p-4 space-y-3">
        @csrf
        <div class="text-xs font-bold uppercase tracking-wider text-emerald-800">+ Add New Director</div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="name" required placeholder="Full Name *" class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
            <input type="text" name="title" value="Director" required placeholder="Title (e.g. Director) *" class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
            <input type="text" name="role" required placeholder="Home Role (e.g. Director & R&D) *" class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
            <input type="text" name="focus" placeholder="About Focus Area" class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-center">
            <input type="text" name="initials" placeholder="Initials (auto if blank)" class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
            <input type="number" name="sort_order" min="0" value="{{ ($directors->max('sort_order') ?? 0) + 1 }}" placeholder="Order" class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
            <input type="file" name="photo" accept="image/png,image/jpeg,image/webp,image/jpg" class="text-[11px] text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-white file:text-[#203a31]">
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-emerald-700">
                <span>Active</span>
            </label>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <textarea name="bio" rows="2" required placeholder="Director Bio *" class="flex-1 bg-white border border-stone-300 rounded-lg p-2.5 text-xs"></textarea>
            <button type="submit" class="shrink-0 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-5 py-2.5 rounded-xl cursor-pointer">+ Add Director</button>
        </div>
    </form>

    <!-- Existing Directors -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($directors as $director)
            <div class="border border-stone-200 rounded-xl p-4 bg-[#fafaf6] space-y-3">
                <form action="{{ route('admin.directors.update', $director) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            @if($director->photo_url)
                                <img src="{{ $director->photo_url }}" alt="{{ $director->name }}" class="w-11 h-11 rounded-full object-cover border border-stone-300">
                            @else
                                <div class="w-11 h-11 rounded-full bg-white border border-stone-300 flex items-center justify-center font-serif-display font-bold text-sm text-[#203a31]">
                                    {{ $director->initials }}
                                </div>
                            @endif
                            <span class="text-xs font-bold text-slate-500">ID #{{ $director->id }}</span>
                        </div>
                        <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700">
                            <input type="checkbox" name="is_active" value="1" {{ $director->is_active ? 'checked' : '' }} class="w-4 h-4 rounded text-emerald-700">
                            <span>Active</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" name="name" value="{{ $director->name }}" required placeholder="Name" class="bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs font-semibold">
                        <input type="text" name="title" value="{{ $director->title }}" required placeholder="Title" class="bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <input type="text" name="role" value="{{ $director->role }}" required placeholder="Role" class="bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <input type="text" name="focus" value="{{ $director->focus }}" placeholder="Focus" class="bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <input type="text" name="initials" value="{{ $director->initials }}" placeholder="Initials" class="bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <input type="number" name="sort_order" value="{{ $director->sort_order }}" min="0" placeholder="Order" class="bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                    </div>

                    <textarea name="bio" rows="2" required class="w-full bg-white border border-stone-300 rounded-lg p-2 text-xs">{{ $director->bio }}</textarea>

                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <input type="file" name="photo" accept="image/png,image/jpeg,image/webp,image/jpg" class="text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-white file:text-[#203a31]">
                        <button type="submit" class="bg-[#203a31] hover:bg-[#14221c] text-white text-xs font-semibold px-4 py-1.5 rounded-lg cursor-pointer">Save Director</button>
                    </div>
                </form>

                <form action="{{ route('admin.directors.destroy', $director) }}" method="POST" onsubmit="return confirm('Delete director {{ $director->name }}?')" class="text-right border-t border-stone-200 pt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-[11px] font-semibold text-red-600 hover:underline cursor-pointer">Remove Director</button>
                </form>
            </div>
        @endforeach
    </div>
</section>

<!-- =========================================================================
     2. HERO, CONTACT & FOOTER SETTINGS
     ========================================================================= -->
<section id="section-settings" class="bg-white rounded-2xl border border-stone-200 shadow-xs p-6 mb-8 space-y-5">
    <div class="border-b border-stone-100 pb-3">
        <h2 class="text-lg font-serif-display font-medium text-[#203a31]">2. Hero Text, Contact Info & Footer Settings</h2>
        <p class="text-xs text-slate-500">Edit hero headline, pricing, CTA label, phone/email, Bihar hub addresses, and footer copy.</p>
    </div>

    <form action="{{ route('admin.site-settings.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Hero Headline (Newline supported)</label>
                <textarea name="hero_title" rows="2" required class="w-full bg-stone-50 border border-stone-300 rounded-xl p-2.5 text-xs">{{ $settings['hero_title'] ?? "SMECA Box for\nBeautiful Skin" }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Hero Subtitle</label>
                <textarea name="hero_subtitle" rows="2" required class="w-full bg-stone-50 border border-stone-300 rounded-xl p-2.5 text-xs">{{ $settings['hero_subtitle'] ?? '' }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Price Label</label>
                <input type="text" name="hero_price_label" value="{{ $settings['hero_price_label'] ?? '' }}" required class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Price Value</label>
                <input type="text" name="hero_price_value" value="{{ $settings['hero_price_value'] ?? '' }}" required class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Price Note</label>
                <input type="text" name="hero_price_note" value="{{ $settings['hero_price_note'] ?? '' }}" class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Hero Button Text</label>
                <input type="text" name="hero_cta_text" value="{{ $settings['hero_cta_text'] ?? '' }}" required class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Hero Location Badge</label>
                <input type="text" name="hero_location_badge" value="{{ $settings['hero_location_badge'] ?? '' }}" class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-stone-100">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Contact Phone(s)</label>
                <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" required class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Contact Email(s)</label>
                <input type="text" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" required class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Business Hours</label>
                <input type="text" name="contact_hours" value="{{ $settings['contact_hours'] ?? '' }}" class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Aurangabad Hub Address</label>
                <input type="text" name="aurangabad_address" value="{{ $settings['aurangabad_address'] ?? '' }}" required class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Gaya Hub Address</label>
                <input type="text" name="gaya_address" value="{{ $settings['gaya_address'] ?? '' }}" required class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Operating Region</label>
                <input type="text" name="operating_region" value="{{ $settings['operating_region'] ?? '' }}" required class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Footer Copyright</label>
                <input type="text" name="footer_copyright" value="{{ $settings['footer_copyright'] ?? '' }}" required class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Company Footer Tagline</label>
                <input type="text" name="company_description" value="{{ $settings['company_description'] ?? '' }}" required class="w-full bg-stone-50 border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
        </div>

        <div class="text-right">
            <button type="submit" class="bg-[#203a31] hover:bg-[#14221c] text-white text-xs font-semibold px-6 py-2.5 rounded-xl cursor-pointer">Save All Site Settings</button>
        </div>
    </form>
</section>

<!-- =========================================================================
     3. TESTIMONIALS
     ========================================================================= -->
<section id="section-testimonials" class="bg-white rounded-2xl border border-stone-200 shadow-xs p-6 mb-8 space-y-5">
    <div class="border-b border-stone-100 pb-3">
        <h2 class="text-lg font-serif-display font-medium text-[#203a31]">3. Client & Partner Testimonials</h2>
    </div>

    <form action="{{ route('admin.testimonials.store') }}" method="POST" class="bg-stone-50 border border-stone-200 rounded-xl p-4 space-y-3">
        @csrf
        <div class="text-xs font-bold uppercase tracking-wider text-emerald-800">+ Add Testimonial</div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="name" required placeholder="Person Name *" class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
            <input type="text" name="designation" required placeholder="Role / City *" class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
            <input type="text" name="badge" value="Verified Buyer" required placeholder="Badge *" class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
            <input type="number" name="rating" min="1" max="5" value="5" required class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
        </div>
        <div class="flex flex-col sm:flex-row gap-3 items-center">
            <textarea name="quote" rows="2" required placeholder="Testimonial Quote *" class="flex-1 w-full bg-white border border-stone-300 rounded-lg p-2.5 text-xs"></textarea>
            <input type="hidden" name="is_active" value="1">
            <button type="submit" class="shrink-0 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-5 py-2.5 rounded-xl cursor-pointer">+ Add Testimonial</button>
        </div>
    </form>

    <div class="space-y-3">
        @foreach($testimonials as $item)
            <div class="border border-stone-200 rounded-xl p-4 bg-[#fafaf6]">
                <form action="{{ route('admin.testimonials.update', $item) }}" method="POST" class="space-y-2.5">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-2.5">
                        <input type="text" name="name" value="{{ $item->name }}" required class="bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs font-semibold">
                        <input type="text" name="designation" value="{{ $item->designation }}" required class="bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <input type="text" name="badge" value="{{ $item->badge }}" required class="bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <input type="number" name="rating" value="{{ $item->rating }}" min="1" max="5" required class="bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <input type="number" name="sort_order" value="{{ $item->sort_order }}" min="0" class="w-16 bg-white border border-stone-300 rounded-lg px-2 py-1.5 text-xs">
                            <label class="inline-flex items-center gap-1 text-xs font-semibold">
                                <input type="checkbox" name="is_active" value="1" {{ $item->is_active ? 'checked' : '' }} class="w-4 h-4 rounded text-emerald-700"> Active
                            </label>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2.5 items-end">
                        <textarea name="quote" rows="2" required class="flex-1 w-full bg-white border border-stone-300 rounded-lg p-2 text-xs">{{ $item->quote }}</textarea>
                        <button type="submit" class="bg-[#203a31] hover:bg-[#14221c] text-white text-xs font-semibold px-4 py-2 rounded-lg cursor-pointer">Save</button>
                    </div>
                </form>
                <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this testimonial?')" class="mt-1.5 text-right">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-[11px] font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                </form>
            </div>
        @endforeach
    </div>
</section>

<!-- =========================================================================
     4. FREQUENTLY ASKED QUESTIONS (FAQs)
     ========================================================================= -->
<section id="section-faqs" class="bg-white rounded-2xl border border-stone-200 shadow-xs p-6 mb-8 space-y-5">
    <div class="border-b border-stone-100 pb-3">
        <h2 class="text-lg font-serif-display font-medium text-[#203a31]">4. Frequently Asked Questions (FAQs)</h2>
    </div>

    <form action="{{ route('admin.faqs.store') }}" method="POST" class="bg-stone-50 border border-stone-200 rounded-xl p-4 space-y-3">
        @csrf
        <div class="text-xs font-bold uppercase tracking-wider text-emerald-800">+ Add FAQ</div>
        <input type="text" name="question" required placeholder="Question *" class="w-full bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
        <div class="flex flex-col sm:flex-row gap-3 items-center">
            <textarea name="answer" rows="2" required placeholder="Answer *" class="flex-1 w-full bg-white border border-stone-300 rounded-lg p-2.5 text-xs"></textarea>
            <input type="hidden" name="is_active" value="1">
            <button type="submit" class="shrink-0 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-5 py-2.5 rounded-xl cursor-pointer">+ Add FAQ</button>
        </div>
    </form>

    <div class="space-y-3">
        @foreach($faqs as $faq)
            <div class="border border-stone-200 rounded-xl p-4 bg-[#fafaf6]">
                <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" class="space-y-2.5">
                    @csrf
                    @method('PATCH')
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input type="text" name="question" value="{{ $faq->question }}" required class="flex-1 bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs font-semibold">
                        <input type="number" name="sort_order" value="{{ $faq->sort_order }}" min="0" class="w-20 bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <label class="inline-flex items-center gap-1.5 text-xs font-semibold">
                            <input type="checkbox" name="is_active" value="1" {{ $faq->is_active ? 'checked' : '' }} class="w-4 h-4 rounded text-emerald-700"> Active
                        </label>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2.5 items-end">
                        <textarea name="answer" rows="2" required class="flex-1 w-full bg-white border border-stone-300 rounded-lg p-2 text-xs">{{ $faq->answer }}</textarea>
                        <button type="submit" class="bg-[#203a31] hover:bg-[#14221c] text-white text-xs font-semibold px-4 py-2 rounded-lg cursor-pointer">Save</button>
                    </div>
                </form>
                <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Delete this FAQ?')" class="mt-1.5 text-right">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-[11px] font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                </form>
            </div>
        @endforeach
    </div>
</section>

<!-- =========================================================================
     5. ABOUT PAGE MILESTONES
     ========================================================================= -->
<section id="section-milestones" class="bg-white rounded-2xl border border-stone-200 shadow-xs p-6 space-y-5">
    <div class="border-b border-stone-100 pb-3">
        <h2 class="text-lg font-serif-display font-medium text-[#203a31]">5. About Us Journey Milestones</h2>
    </div>

    <form action="{{ route('admin.milestones.store') }}" method="POST" class="bg-stone-50 border border-stone-200 rounded-xl p-4 space-y-3">
        @csrf
        <div class="text-xs font-bold uppercase tracking-wider text-emerald-800">+ Add Milestone</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input type="text" name="year" required placeholder="Year / Label *" class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
            <input type="text" name="title" required placeholder="Milestone Title *" class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs">
        </div>
        <div class="flex flex-col sm:flex-row gap-3 items-center">
            <textarea name="description" rows="2" required placeholder="Description *" class="flex-1 w-full bg-white border border-stone-300 rounded-lg p-2.5 text-xs"></textarea>
            <input type="hidden" name="is_active" value="1">
            <button type="submit" class="shrink-0 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-5 py-2.5 rounded-xl cursor-pointer">+ Add Milestone</button>
        </div>
    </form>

    <div class="space-y-3">
        @foreach($milestones as $milestone)
            <div class="border border-stone-200 rounded-xl p-4 bg-[#fafaf6]">
                <form action="{{ route('admin.milestones.update', $milestone) }}" method="POST" class="space-y-2.5">
                    @csrf
                    @method('PATCH')
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input type="text" name="year" value="{{ $milestone->year }}" required class="sm:w-44 bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs font-semibold">
                        <input type="text" name="title" value="{{ $milestone->title }}" required class="flex-1 bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs font-semibold">
                        <input type="number" name="sort_order" value="{{ $milestone->sort_order }}" min="0" class="w-20 bg-white border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                        <label class="inline-flex items-center gap-1.5 text-xs font-semibold">
                            <input type="checkbox" name="is_active" value="1" {{ $milestone->is_active ? 'checked' : '' }} class="w-4 h-4 rounded text-emerald-700"> Active
                        </label>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2.5 items-end">
                        <textarea name="description" rows="2" required class="flex-1 w-full bg-white border border-stone-300 rounded-lg p-2 text-xs">{{ $milestone->description }}</textarea>
                        <button type="submit" class="bg-[#203a31] hover:bg-[#14221c] text-white text-xs font-semibold px-4 py-2 rounded-lg cursor-pointer">Save</button>
                    </div>
                </form>
                <form action="{{ route('admin.milestones.destroy', $milestone) }}" method="POST" onsubmit="return confirm('Delete this milestone?')" class="mt-1.5 text-right">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-[11px] font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                </form>
            </div>
        @endforeach
    </div>
</section>

@endsection

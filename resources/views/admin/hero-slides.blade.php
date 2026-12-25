@extends('admin.layouts.admin')

@section('title', 'Home Hero Slider | SMECA Admin')
@section('page_name', 'Home Hero Slider')
@section('module_name', 'HERO SLIDER STUDIO')

@section('content')

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-serif-display font-medium text-[#203a31]">
            Home Hero Slider Images
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Upload, reorder, and activate the images that automatically slide on the home page hero banner.
        </p>
    </div>

    <div class="flex items-center gap-3">
        <a href="{{ route('home') }}" target="_blank"
           class="bg-[#203a31] hover:bg-[#14221c] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition flex items-center gap-1.5 shadow-xs">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            <span>Preview Live Home</span>
        </a>
    </div>
</div>

@if(session('status_updated'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs flex items-center justify-between shadow-2xs">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <span class="font-semibold">{{ session('status_updated') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold px-2 py-1">&times;</button>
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

<!-- Upload New Slide Card -->
<div class="bg-white rounded-2xl border border-stone-200 shadow-xs p-5 sm:p-6 mb-8">
    <div class="flex items-center gap-2 pb-3 mb-4 border-b border-stone-100">
        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-700">Add New Hero Slide</h2>
    </div>

    <form action="{{ route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-center">
        @csrf

        <!-- Preview on Actual Sage Hero Color -->
        <div class="lg:col-span-3 flex flex-col items-center justify-center rounded-2xl bg-[#c0caa7] p-4 min-h-[170px] border border-[#203a31]/15">
            <img id="newSlidePreview" src="/images/smeca-soap-blue-box.png" alt="Slide Preview"
                 class="max-h-36 w-auto object-contain drop-shadow-[0_12px_18px_rgba(32,58,49,0.28)]">
            <span class="text-[10px] text-[#203a31]/75 font-semibold mt-2">Hero Background Preview</span>
        </div>

        <!-- Form Controls -->
        <div class="lg:col-span-9 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="slideTitle" class="block text-xs font-bold text-slate-700 mb-1">Slide Title / Product Name</label>
                    <input type="text" id="slideTitle" name="title" placeholder="e.g. SMECA Herbal Bathing Soap - Aloe & Neem"
                           class="w-full bg-white border border-stone-300 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:border-[#203a31] focus:outline-hidden">
                </div>
                <div>
                    <label for="slideOrder" class="block text-xs font-bold text-slate-700 mb-1">Slide Order</label>
                    <input type="number" id="slideOrder" name="sort_order" min="0" value="{{ ($slides->max('sort_order') ?? 0) + 1 }}"
                           class="w-full bg-white border border-stone-300 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:border-[#203a31] focus:outline-hidden">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-stone-50 border border-stone-200 rounded-xl p-3.5">
                <div class="space-y-1">
                    <input type="hidden" id="presetImageUrl" name="preset_image_url" value="">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <label for="slideImageFile"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#203a31] hover:bg-[#14221c] text-white text-xs font-semibold cursor-pointer transition shadow-2xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>Upload Slide Image</span>
                        </label>
                        <input type="file" id="slideImageFile" name="image" accept="image/png,image/jpeg,image/webp,image/jpg"
                               onchange="previewNewSlide(this)" class="sr-only">
                        <span id="slideFileName" class="text-[11px] text-slate-500">PNG (transparent recommended), JPG, or WEBP up to 4 MB</span>
                    </div>
                    <div class="flex items-center gap-2 pt-1">
                        <span class="text-[10px] text-slate-400">Or pick built-in:</span>
                        <button type="button" onclick="pickSlidePreset('/images/smeca-soap-blue-box.png', 'SMECA Herbal Bathing Soap - Blue Pack')" class="text-[10px] text-emerald-700 hover:underline cursor-pointer">Blue Box</button>
                        <span class="text-slate-300">•</span>
                        <button type="button" onclick="pickSlidePreset('/images/smeca-soap-green-box.png', 'SMECA Herbal Bathing Soap - Green Pack')" class="text-[10px] text-emerald-700 hover:underline cursor-pointer">Green Box</button>
                        <span class="text-slate-300">•</span>
                        <button type="button" onclick="pickSlidePreset('/images/smeca-soap-green-open.png', 'SMECA Herbal Bathing Soap - Open Box')" class="text-[10px] text-emerald-700 hover:underline cursor-pointer">Green Open Box</button>
                    </div>
                </div>

                <div class="flex items-center gap-4 shrink-0">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-emerald-700 border-stone-300">
                        <span>Active</span>
                    </label>
                    <button type="submit"
                            class="bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition shadow-xs cursor-pointer">
                        + Add to Slider
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Existing Slides Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($slides as $slide)
        <div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden flex flex-col justify-between">
            <!-- Sage Preview Header -->
            <div class="relative bg-[#c0caa7] p-6 h-60 flex items-center justify-center">
                <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}"
                     class="max-h-48 w-auto object-contain drop-shadow-[0_16px_22px_rgba(32,58,49,0.28)]">
                <span class="absolute top-3 left-3 text-[10px] font-bold px-2.5 py-1 rounded-full bg-white/90 text-[#203a31] shadow-2xs">
                    Order #{{ $slide->sort_order }}
                </span>
                <span class="absolute top-3 right-3 text-[10px] font-bold px-2.5 py-1 rounded-full shadow-2xs {{ $slide->is_active ? 'bg-emerald-700 text-white' : 'bg-stone-200 text-slate-600' }}">
                    {{ $slide->is_active ? 'Active' : 'Paused' }}
                </span>
            </div>

            <!-- Slide Edit & Controls -->
            <div class="p-4 space-y-3">
                <form action="{{ route('admin.hero-slides.update', $slide) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="is_active" value="{{ $slide->is_active ? '1' : '0' }}">

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Slide Title</label>
                        <input type="text" name="title" value="{{ $slide->title }}"
                               class="w-full bg-stone-50 border border-stone-200 rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-800 focus:bg-white focus:border-[#203a31] focus:outline-hidden">
                    </div>

                    <div class="flex items-center gap-2">
                        <div class="w-24">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Order</label>
                            <input type="number" name="sort_order" min="0" value="{{ $slide->sort_order }}"
                                   class="w-full bg-stone-50 border border-stone-200 rounded-lg px-2.5 py-1.5 text-xs text-slate-800 focus:bg-white focus:border-[#203a31] focus:outline-hidden">
                        </div>
                        <div class="flex-1">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Replace Image</label>
                            <input type="file" name="image" accept="image/png,image/jpeg,image/webp,image/jpg"
                                   class="w-full text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-stone-100 file:text-[#203a31] hover:file:bg-stone-200 cursor-pointer">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-[#203a31] hover:bg-[#14221c] text-white text-xs font-semibold py-2 rounded-lg transition cursor-pointer">
                        Save Changes
                    </button>
                </form>

                <div class="flex items-center justify-between gap-2 pt-2 border-t border-stone-100">
                    <form action="{{ route('admin.hero-slides.toggle', $slide) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="w-full text-xs font-semibold py-1.5 rounded-lg border transition cursor-pointer {{ $slide->is_active ? 'border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'border-emerald-200 bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                            {{ $slide->is_active ? 'Pause Slide' : 'Activate Slide' }}
                        </button>
                    </form>

                    <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST"
                          onsubmit="return confirm('Remove this hero slide?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-xs font-semibold px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 transition cursor-pointer">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-2xl border border-stone-200 p-10 text-center">
            <p class="text-sm font-semibold text-slate-700">No hero slides configured yet.</p>
            <p class="text-xs text-slate-500 mt-1">Upload an image above to display it on the home page hero slider.</p>
        </div>
    @endforelse
</div>

<script>
    function previewNewSlide(input) {
        const file = input.files && input.files[0];
        const preview = document.getElementById('newSlidePreview');
        const label = document.getElementById('slideFileName');
        const preset = document.getElementById('presetImageUrl');

        if (!file) return;
        if (preset) preset.value = '';

        const reader = new FileReader();
        reader.onload = function(e) {
            if (preview) preview.src = e.target.result;
        };
        reader.readAsDataURL(file);

        if (label) {
            const kb = Math.max(1, Math.round(file.size / 1024));
            label.textContent = 'Selected: ' + file.name + ' (' + kb + ' KB)';
        }
    }

    function pickSlidePreset(url, title) {
        const file = document.getElementById('slideImageFile');
        const preset = document.getElementById('presetImageUrl');
        const preview = document.getElementById('newSlidePreview');
        const titleInput = document.getElementById('slideTitle');
        const label = document.getElementById('slideFileName');

        if (file) file.value = '';
        if (preset) preset.value = url;
        if (preview) preview.src = url;
        if (titleInput && !titleInput.value.trim()) titleInput.value = title;
        if (label) label.textContent = 'Preset selected: ' + url;
    }
</script>

@endsection

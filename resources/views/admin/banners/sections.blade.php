@extends('admin.layout')

@section('title', 'Section Banners Management')
@section('page_title', 'Homepage Sections & Banners Visual Manager')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto pb-12">

    <!-- Header Description Card -->
    <div class="bg-gradient-to-r from-[#3f0001] to-[#2B080D] rounded-2xl p-6 sm:p-8 text-[#FAF7F2] shadow-md border border-[#2a0001]">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-[11px] uppercase tracking-[0.25em] text-[#C5A059] font-bold block mb-1">
                    Storefront Visual Merchandising
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-[#E8D5B5]">
                    Homepage In-Between Banners & Occasions
                </h2>
                <p class="text-xs sm:text-sm text-stone-300 mt-2 max-w-3xl leading-relaxed">
                    Upload and manage all graphical banners and section cards displayed across the storefront:
                    <strong class="text-white">New Arrivals</strong> (1 banner),
                    <strong class="text-white">Featured Pieces</strong> (2 banners),
                    <strong class="text-white">Shop By Occasion</strong> (1 promo banner + 4 milestone cards), and
                    <strong class="text-white">Trending Bestsellers</strong> (3 banners).
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ config('app.frontend_url', env('FRONTEND_URL', 'https://ranveli.in')) }}" target="_blank" class="px-4 py-2.5 bg-[#C5A059] hover:bg-[#b08b46] text-[#2B080D] font-semibold text-xs rounded-lg transition inline-flex items-center gap-2 shadow">
                    <span>View Live Storefront</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </div>

        <!-- Quick Jump Pills -->
        <div class="flex flex-wrap items-center gap-2 mt-5 pt-4 border-t border-[#2a0001]/80">
            <span class="text-[11px] uppercase font-semibold text-stone-400 mr-1">Quick Jump:</span>
            <a href="#section-featured_pieces" class="px-2.5 py-1 rounded bg-[#3B0B12] hover:bg-[#2a0001] text-xs text-[#E8D5B5] transition">Featured Pieces</a>
            <a href="#section-new_arrivals" class="px-2.5 py-1 rounded bg-[#3B0B12] hover:bg-[#2a0001] text-xs text-[#E8D5B5] transition">New Arrivals</a>
            <a href="#section-occasion" class="px-2.5 py-1 rounded bg-[#3B0B12] hover:bg-[#2a0001] text-xs text-[#E8D5B5] transition">Occasion Promo Banner</a>
            <a href="#section-occasion_cards" class="px-2.5 py-1 rounded bg-[#C5A059] text-[#2B080D] hover:bg-white text-xs font-bold transition shadow-xs">★ Shop By Occasion (4 Cards)</a>
            <a href="#section-bestsellers" class="px-2.5 py-1 rounded bg-[#3B0B12] hover:bg-[#2a0001] text-xs text-[#E8D5B5] transition">Trending Bestsellers</a>
        </div>
    </div>

    @foreach($sections as $secKey => $sec)
        <div id="section-{{ $secKey }}" class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden scroll-mt-6">
            <!-- Section Header -->
            <div class="p-5 sm:p-6 bg-[#FAF7F2] border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 bg-[#3f0001] text-[#E8D5B5] font-mono text-[10px] uppercase font-bold rounded">
                            {{ $sec['badge'] }}
                        </span>
                        <h3 class="font-serif text-lg sm:text-xl font-bold text-stone-900">
                            {{ $sec['name'] }}
                        </h3>
                    </div>
                    <p class="text-xs text-stone-500 mt-1">
                        {{ $sec['subtitle'] }} &bull; Recommended size: <span class="font-mono font-semibold text-stone-700">{{ $sec['recommended_size'] }}</span>
                    </p>
                </div>
                <div class="text-xs font-mono text-stone-500">
                    Layout: <span class="font-semibold text-[#3f0001]">{{ $sec['col_layout'] }}</span>
                </div>
            </div>

            <!-- Banner Slots Grid -->
            <div class="p-6">
                <div class="grid grid-cols-1 {{ $sec['slots'] === 2 ? 'md:grid-cols-2' : ($sec['slots'] === 3 ? 'md:grid-cols-3' : ($sec['slots'] === 4 ? 'sm:grid-cols-2 lg:grid-cols-4' : 'grid-cols-1')) }} gap-6">
                    @foreach($sec['items'] as $item)
                        <div class="bg-stone-50/70 border border-stone-200 rounded-xl p-5 flex flex-col justify-between hover:border-[#C5A059] transition-colors">
                            <div>
                                <!-- Slot Header -->
                                <div class="flex items-center justify-between mb-3 pb-2 border-b border-stone-200">
                                    <span class="text-xs font-bold text-stone-800 flex items-center gap-1.5">
                                        <span class="w-5 h-5 rounded-full bg-[#3f0001] text-[#FAF7F2] flex items-center justify-center text-[10px]">
                                            {{ $item->slot_number }}
                                        </span>
                                        Slot {{ $item->slot_number }} of {{ $sec['slots'] }}: <span class="text-stone-900 font-serif font-bold truncate max-w-[130px]">{{ $item->title }}</span>
                                    </span>
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded {{ $item->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' }}">
                                        {{ $item->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </div>

                                <!-- Current Image Previews -->
                                <div class="mb-4 space-y-2">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-stone-500 uppercase tracking-wider mb-1">
                                            🖥️ Desktop Preview
                                        </label>
                                        <div class="relative w-full rounded-lg overflow-hidden border border-stone-300 bg-stone-200 shadow-inner {{ $sec['slots'] === 1 ? 'aspect-[16/5]' : ($sec['slots'] === 2 ? 'aspect-[16/9]' : ($sec['slots'] === 4 ? 'aspect-[3/4]' : 'aspect-[4/3]')) }}">
                                            @if($item->image)
                                                <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex flex-col items-center justify-center text-stone-400">
                                                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                    <span class="text-[10px]">No desktop image</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-semibold text-stone-500 uppercase tracking-wider mb-1">
                                            📱 Mobile Preview (Higher Height)
                                        </label>
                                        <div class="relative w-28 h-36 rounded-lg overflow-hidden border border-dashed border-stone-300 bg-stone-100 shadow-xs">
                                            @if($item->mobile_image)
                                                <img src="{{ $item->mobile_image }}" alt="Mobile Banner" class="w-full h-full object-cover">
                                                <span class="absolute bottom-1 right-1 px-1.5 py-0.5 bg-emerald-700 text-white text-[9px] font-bold rounded">Custom</span>
                                            @elseif($item->image)
                                                <img src="{{ $item->image }}" alt="Fallback Banner" class="w-full h-full object-cover opacity-60">
                                                <span class="absolute bottom-1 right-1 px-1.5 py-0.5 bg-amber-700 text-white text-[9px] font-bold rounded">Fallback</span>
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-stone-400 text-[10px] text-center p-1">No image</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Edit Form -->
                                <form action="{{ route('admin.sectionBanners.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                                    @csrf

                                    <!-- 1. Desktop Image -->
                                    <div class="p-3 bg-stone-100/70 rounded-lg border border-stone-200 space-y-2">
                                        <span class="text-xs font-bold text-stone-800 block">🖥️ Desktop Image</span>
                                        <div>
                                            <label class="block text-[11px] font-medium text-stone-600 mb-0.5">Upload File</label>
                                            <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-stone-600 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#3f0001] file:text-white hover:file:bg-[#2B080D] file:cursor-pointer border border-stone-300 rounded-lg bg-white p-1 focus:outline-hidden">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-medium text-stone-600 mb-0.5">Or Image URL</label>
                                            <input type="text" name="image_url" value="{{ old('image_url', $item->image) }}" placeholder="https://... or /uploads/..." class="w-full px-2.5 py-1 border border-stone-300 rounded text-xs font-mono bg-white">
                                        </div>
                                    </div>

                                    <!-- 2. Mobile Image (Higher Height) -->
                                    <div class="p-3 bg-amber-50/60 rounded-lg border border-amber-200/80 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-stone-800">📱 Mobile Image</span>
                                            <span class="text-[10px] text-amber-800 font-semibold bg-amber-100 px-1.5 py-0.5 rounded">Taller / Portrait</span>
                                        </div>
                                        <p class="text-[10px] text-stone-500">Designed with more vertical height for mobile screens (Optional, fallback to desktop if empty).</p>
                                        <div>
                                            <label class="block text-[11px] font-medium text-stone-600 mb-0.5">Upload Mobile File</label>
                                            <input type="file" name="mobile_image_file" accept="image/*" class="w-full text-xs text-stone-600 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-stone-800 file:text-white hover:file:bg-black file:cursor-pointer border border-stone-300 rounded-lg bg-white p-1 focus:outline-hidden">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-medium text-stone-600 mb-0.5">Or Mobile Image URL</label>
                                            <input type="text" name="mobile_image_url" value="{{ old('mobile_image_url', $item->mobile_image) }}" placeholder="https://... or /uploads/..." class="w-full px-2.5 py-1 border border-stone-300 rounded text-xs font-mono bg-white">
                                        </div>
                                    </div>

                                    <!-- Title / Reference Name -->
                                    <div>
                                        <label class="block text-xs font-semibold text-stone-700 mb-1">
                                            Title
                                        </label>
                                        <input type="text" name="title" value="{{ old('title', $item->title) }}" placeholder="Title..." class="w-full px-3 py-1.5 border border-stone-300 rounded-lg text-xs font-semibold focus:ring-1 focus:ring-[#C5A059] focus:border-[#C5A059] bg-white">
                                    </div>

                                    @if(!empty($sec['has_subtitle']))
                                        <!-- Subtitle (For Occasion Cards) -->
                                        <div>
                                            <label class="block text-xs font-semibold text-stone-700 mb-1">
                                                Subtitle / Details
                                            </label>
                                            <textarea name="subtitle" rows="2" placeholder="Brief description..." class="w-full px-3 py-1.5 border border-stone-300 rounded-lg text-xs focus:ring-1 focus:ring-[#C5A059] focus:border-[#C5A059] bg-white leading-relaxed">{{ old('subtitle', $item->subtitle) }}</textarea>
                                        </div>
                                    @endif

                                    <!-- Destination Link -->
                                    <div>
                                        <label class="block text-xs font-semibold text-stone-700 mb-1">
                                            Destination Link (On Click)
                                        </label>
                                        <div class="relative">
                                            <input type="text" name="link" value="{{ old('link', $item->link) }}" placeholder="/shop?occasion=Wedding" class="w-full px-3 py-1.5 border border-stone-300 rounded-lg text-xs font-mono focus:ring-1 focus:ring-[#C5A059] focus:border-[#C5A059] bg-white">
                                        </div>
                                    </div>

                                    <!-- Status Toggle & Submit -->
                                    <div class="pt-2 flex items-center justify-between">
                                        <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                            <input type="checkbox" name="is_active" value="1" {{ $item->is_active ? 'checked' : '' }} class="w-4 h-4 text-[#3f0001] rounded border-stone-300 focus:ring-[#C5A059]">
                                            <span class="text-xs font-semibold text-stone-800">Live</span>
                                        </label>

                                        <button type="submit" class="px-3.5 py-1.5 bg-[#3f0001] hover:bg-[#2B080D] text-[#E8D5B5] font-semibold text-xs rounded-lg transition shadow-xs inline-flex items-center gap-1 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span>Save Slot {{ $item->slot_number }}</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach

</div>
@endsection

@extends('admin.layout')

@section('title', 'Add New Product')
@section('page_title', 'Curate New Product')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl border border-stone-200 shadow-sm p-6 sm:p-8">

    <div class="flex items-center justify-between pb-6 border-b border-stone-200 mb-6">
        <div>
            <h3 class="text-xl font-serif font-bold text-stone-900">New Product Listing</h3>
            <p class="text-xs text-stone-500">Add an artisanal luxury garment or jewellery piece to the live catalog</p>
        </div>
        <a href="{{ route('admin.products') }}" class="text-xs text-stone-500 hover:text-stone-900 font-medium">← Back to Catalog</a>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Product Name -->
            <div class="md:col-span-2">
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Product Title *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="e.g. Gulabi Rose Gold Chanderi A-Line Kurta"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Primary Category -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Primary Category *</label>
                <select id="category_select" name="category_id" required class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
                    <option value="">-- Choose Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Dynamic Sub-Category -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700">Sub-Category</label>
                    <a href="{{ route('admin.subcategories') }}" target="_blank" class="text-[11px] text-[#3f0001] hover:underline font-semibold">+ Add Subcategory</a>
                </div>
                <select id="sub_category_select" name="sub_category_id" class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
                    <option value="">-- Select Sub-Category (Optional) --</option>
                    @foreach($subCategories as $sub)
                        <option value="{{ $sub->id }}" data-category="{{ $sub->category_id }}" {{ old('sub_category_id') == $sub->id ? 'selected' : '' }}>
                            {{ $sub->name }} ({{ $sub->category->name ?? '' }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-stone-400 mt-1">Options update automatically when Primary Category is chosen.</p>
            </div>

            <!-- Brand / Designer House -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700">Brand / Designer Label</label>
                    <a href="{{ route('admin.brands') }}" target="_blank" class="text-[11px] text-[#3f0001] hover:underline font-semibold">+ Add Brand</a>
                </div>
                <select name="brand_id" class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
                    <option value="">-- In-House / RANVELI (Default) --</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Collection -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Collection</label>
                <select name="collection_id" class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
                    <option value="">None (Standard Catalog)</option>
                    @foreach($collections as $col)
                        <option value="{{ $col->id }}" {{ old('collection_id') == $col->id ? 'selected' : '' }}>{{ $col->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- MRP -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">MRP (₹) *</label>
                <input type="number" step="0.01" name="mrp" value="{{ old('mrp', 4999) }}" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Selling Price -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Selling Price (₹) *</label>
                <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', 3499) }}" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Stock -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Inventory Stock *</label>
                <input type="number" name="stock" value="{{ old('stock', 12) }}" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            @include('admin.products._tax_fields')

            <!-- Product Media: Separate Thumbnail & Multiple Gallery Images -->
            <div class="md:col-span-2 pt-2 border-t border-stone-200 space-y-5">
                <div>
                    <h4 class="text-xs uppercase tracking-wider font-semibold text-stone-800">Product Images (Thumbnail &amp; Gallery)</h4>
                    <p class="text-[11px] text-stone-500 mt-0.5">Thumbnail image Home/Shop product card par dikhega. Gallery images Product Detail page ke slider me aur card hover par dikhengi.</p>
                </div>

                <!-- 1. Thumbnail Image (Alag se) -->
                <div class="bg-[#FAF7F2] border border-[#E8D5B5] rounded-xl p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs uppercase font-bold tracking-wider text-[#3f0001]">
                            1. Thumbnail Image (Main Card Photo)
                        </label>
                        <span class="text-[10px] bg-white border border-[#E8D5B5] text-[#3f0001] px-2 py-0.5 rounded font-semibold">Primary</span>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-stone-600 mb-1">Upload Thumbnail Image</label>
                        <input type="file" id="thumb_file_input" name="image_file" accept="image/*"
                               class="w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-white file:text-[#3f0001] file:border file:border-stone-200 hover:file:bg-[#E8D5B5]">
                    </div>

                    <div id="thumb_preview_wrap" class="hidden pt-1">
                        <p class="text-[10px] uppercase tracking-wider text-stone-500 mb-1">Thumbnail Preview:</p>
                        <img id="thumb_preview_img" src="" alt="Thumbnail preview" class="w-20 h-24 object-cover rounded-lg border border-stone-300 shadow-xs bg-white">
                    </div>
                </div>

                <!-- 2. Multiple Gallery Images -->
                <div class="bg-stone-50 border border-stone-200 rounded-xl p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs uppercase font-bold tracking-wider text-stone-800">
                            2. Gallery Images (Multiple Photos)
                        </label>
                        <span class="text-[10px] bg-white border border-stone-300 text-stone-600 px-2 py-0.5 rounded font-semibold">Multi-Select Supported</span>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-stone-600 mb-1">Upload Multiple Gallery Images</label>
                        <input type="file" id="gallery_files_input" name="gallery_files[]" accept="image/*" multiple
                               class="w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-white file:text-[#3f0001] hover:file:bg-[#E8D5B5]">
                        <p class="text-[11px] text-stone-400 mt-1">Ctrl / Shift dabakar ek saath multiple photos select karein.</p>
                    </div>

                    <div id="gallery_preview_grid" class="hidden grid grid-cols-4 sm:grid-cols-6 gap-2.5 pt-2"></div>
                </div>
            </div>

            <!-- Fabric -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Fabric Details</label>
                <input type="text" name="fabric" value="{{ old('fabric', 'Pure Chanderi Silk with Lining') }}"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Pattern / Craft -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Weave / Embroidery</label>
                <input type="text" name="pattern" value="{{ old('pattern', 'Zari Kadwa Motifs & Gota Patti') }}"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Description -->
            <div class="md:col-span-2">
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Product Description</label>
                <textarea name="description" rows="3"
                          class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">{{ old('description') }}</textarea>
            </div>

            @include('admin.products._variants_builder')
        </div>

        <!-- Merchandising Tags -->
        <div class="pt-4 border-t border-stone-200">
            <h4 class="text-xs uppercase tracking-wider font-semibold text-stone-700 mb-3">Merchandising & Home Display</h4>
            <div class="flex flex-wrap items-center gap-4 text-sm">
                <label class="flex items-center gap-2 cursor-pointer bg-[#FAF7F2] px-3.5 py-2 rounded-lg border border-[#E8D5B5] shadow-xs">
                    <input type="checkbox" name="is_featured" value="1" checked class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span class="font-bold text-[#3f0001] flex items-center gap-1.5">
                        <span class="text-[#C5A059] text-base">★</span>
                        <span>Feature on Home Dashboard</span>
                    </span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_new_arrival" value="1" checked class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span>New Arrival Badge</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_trending" value="1" class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span>Trending Now</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_bestseller" value="1" class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span>Bestseller</span>
                </label>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end gap-3 pt-6 border-t border-stone-200">
            <a href="{{ route('admin.products') }}" class="px-5 py-2.5 rounded-lg border border-stone-300 text-stone-700 text-xs uppercase font-semibold hover:bg-stone-50">Cancel</a>
            <button type="submit" class="bg-[#3f0001] text-[#E8D5B5] px-6 py-2.5 rounded-lg text-xs uppercase font-semibold tracking-wider hover:bg-[#2a0001] transition shadow">
                Save & Publish Product
            </button>
        </div>
    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const catSelect = document.getElementById('category_select');
        const subSelect = document.getElementById('sub_category_select');

        function filterSubcategories() {
            const selectedCatId = catSelect.value;
            const options = subSelect.querySelectorAll('option');

            options.forEach((opt, idx) => {
                if (idx === 0) return; // Keep default placeholder
                const catId = opt.getAttribute('data-category');
                if (!selectedCatId || catId === selectedCatId) {
                    opt.style.display = '';
                } else {
                    opt.style.display = 'none';
                    if (opt.selected) {
                        subSelect.selectedIndex = 0;
                    }
                }
            });
        }

        catSelect.addEventListener('change', filterSubcategories);
        filterSubcategories();

        // Thumbnail preview
        const thumbFile = document.getElementById('thumb_file_input');
        const thumbWrap = document.getElementById('thumb_preview_wrap');
        const thumbImg = document.getElementById('thumb_preview_img');

        if (thumbFile) {
            thumbFile.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (file) {
                    thumbImg.src = URL.createObjectURL(file);
                    thumbWrap.classList.remove('hidden');
                }
            });
        }

        // Multiple Gallery preview
        const galleryInput = document.getElementById('gallery_files_input');
        const galleryGrid = document.getElementById('gallery_preview_grid');
        if (galleryInput && galleryGrid) {
            galleryInput.addEventListener('change', function () {
                galleryGrid.innerHTML = '';
                const files = Array.from(this.files || []);
                if (!files.length) {
                    galleryGrid.classList.add('hidden');
                    return;
                }
                galleryGrid.classList.remove('hidden');
                files.forEach((file, idx) => {
                    const card = document.createElement('div');
                    card.className = 'relative rounded-lg overflow-hidden border border-stone-300 bg-white shadow-xs aspect-[3/4]';
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.className = 'w-full h-full object-cover';
                    const badge = document.createElement('span');
                    badge.className = 'absolute bottom-1 left-1 bg-black/70 text-white text-[9px] px-1.5 py-0.5 rounded font-mono';
                    badge.textContent = '#' + (idx + 1);
                    card.appendChild(img);
                    card.appendChild(badge);
                    galleryGrid.appendChild(card);
                });
            });
        }
    });
</script>
@endsection

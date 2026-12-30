@extends('admin.layout')

@section('title', 'Edit Piece - ' . $product->name)
@section('page_title', 'Edit Product')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl border border-stone-200 shadow-sm p-6 sm:p-8">

    <div class="flex items-center justify-between pb-6 border-b border-stone-200 mb-6">
        <div>
            <h3 class="text-xl font-serif font-bold text-stone-900">Edit: {{ $product->name }}</h3>
            <p class="text-xs text-stone-500">SKU: <span class="font-mono font-semibold text-[#3f0001]">{{ $product->sku }}</span></p>
        </div>
        <a href="{{ route('admin.products') }}" class="text-xs text-stone-500 hover:text-stone-900 font-medium">← Back to Catalog</a>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Product Name -->
            <div class="md:col-span-2">
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Product Title *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Category -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Primary Category *</label>
                <select id="category_select" name="category_id" required class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Dynamic Sub-Category -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700">Sub-Category</label>
                    <a href="{{ route('admin.subcategories') }}" target="_blank" class="text-[11px] text-[#3f0001] hover:underline font-semibold">+ Manage Subcategories</a>
                </div>
                <select id="sub_category_select" name="sub_category_id" class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
                    <option value="">-- None (General) --</option>
                    @foreach($subCategories as $sub)
                        <option value="{{ $sub->id }}" data-category="{{ $sub->category_id }}" {{ old('sub_category_id', $product->sub_category_id) == $sub->id ? 'selected' : '' }}>
                            {{ $sub->name }} ({{ $sub->category->name ?? '' }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-stone-400 mt-1">Filtered by selected Primary Category above.</p>
            </div>

            <!-- Brand / Designer Label -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700">Brand / Designer Label</label>
                    <a href="{{ route('admin.brands') }}" target="_blank" class="text-[11px] text-[#3f0001] hover:underline font-semibold">+ Manage Brands</a>
                </div>
                <select name="brand_id" class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
                    <option value="">-- In-House / RANVELI (Default) --</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Collection -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Collection</label>
                <select name="collection_id" class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
                    <option value="">None</option>
                    @foreach($collections as $col)
                        <option value="{{ $col->id }}" {{ old('collection_id', $product->collection_id) == $col->id ? 'selected' : '' }}>{{ $col->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- MRP -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">MRP (₹) *</label>
                <input type="number" step="0.01" name="mrp" value="{{ old('mrp', $product->mrp) }}" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Selling Price -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Selling Price (₹) *</label>
                <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Stock -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Inventory Stock *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            @include('admin.products._tax_fields', ['product' => $product])

            @php
                $primaryImg = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                $galleryImages = $primaryImg ? $product->images->where('id', '!=', $primaryImg->id) : collect();
            @endphp

            <!-- Product Media: Separate Thumbnail & Multiple Gallery Images -->
            <div class="md:col-span-2 pt-2 border-t border-stone-200 space-y-5">
                <div>
                    <h4 class="text-xs uppercase tracking-wider font-semibold text-stone-800">Product Images (Thumbnail &amp; Gallery)</h4>
                    <p class="text-[11px] text-stone-500 mt-0.5">Thumbnail image Home/Shop product card par dikhega. Gallery images Product Detail page ke slider me aur card hover par dikhengi.</p>
                </div>

                <!-- 1. Thumbnail Image -->
                <div class="bg-[#FAF7F2] border border-[#E8D5B5] rounded-xl p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs uppercase font-bold tracking-wider text-[#3f0001]">
                            1. Thumbnail Image (Main Card Photo)
                        </label>
                        <span class="text-[10px] bg-white border border-[#E8D5B5] text-[#3f0001] px-2 py-0.5 rounded font-semibold">Primary</span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 items-start">
                        <div class="shrink-0">
                            <img id="thumb_preview_img"
                                 src="{{ $primaryImg->url ?? 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=200&q=80' }}"
                                 alt="{{ $product->name }}"
                                 class="w-20 h-24 object-cover rounded-lg border border-stone-300 bg-white shadow-xs">
                        </div>
                        <div class="flex-1 w-full">
                            <label class="block text-[11px] font-semibold text-stone-600 mb-1">Replace Thumbnail Image</label>
                            <input type="file" id="thumb_file_input" name="image_file" accept="image/*"
                                   class="w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-white file:text-[#3f0001] hover:file:bg-[#E8D5B5]">
                        </div>
                    </div>
                </div>

                <!-- 2. Multiple Gallery Images -->
                <div class="bg-stone-50 border border-stone-200 rounded-xl p-4 space-y-4">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs uppercase font-bold tracking-wider text-stone-800">
                            2. Gallery Images (<span id="saved_gallery_count">{{ $galleryImages->count() }}</span> Saved)
                        </label>
                        <span class="text-[10px] bg-white border border-stone-300 text-stone-600 px-2 py-0.5 rounded font-semibold">Multi-Select Supported</span>
                    </div>

                    @if($galleryImages->count() > 0)
                        <div id="saved_gallery_section">
                            <p class="text-[11px] font-semibold text-stone-600 mb-2">Current Gallery Photos:</p>
                            <div class="grid grid-cols-3 sm:grid-cols-5 md:grid-cols-6 gap-3">
                                @foreach($galleryImages as $gImg)
                                    <div id="gallery-card-{{ $gImg->id }}" class="group relative block rounded-lg overflow-hidden border border-stone-300 bg-white shadow-xs">
                                        <div class="aspect-[3/4] w-full overflow-hidden">
                                            <img src="{{ $gImg->url }}" alt="Gallery photo" class="w-full h-full object-cover">
                                        </div>
                                        <button type="button"
                                                data-delete-url="{{ route('admin.products.images.destroy', [$product->id, $gImg->id]) }}"
                                                data-card-id="gallery-card-{{ $gImg->id }}"
                                                class="remove-gallery-btn w-full py-1.5 bg-white hover:bg-rose-50 border-t border-stone-200 text-center text-[11px] font-semibold text-rose-700 transition cursor-pointer">
                                            Remove
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="pt-1">
                        <label class="block text-[11px] font-semibold text-stone-600 mb-1">Add More Gallery Images</label>
                        <input type="file" id="gallery_files_input" name="gallery_files[]" accept="image/*" multiple
                               class="w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-white file:text-[#3f0001] hover:file:bg-[#E8D5B5]">
                        <p class="text-[11px] text-stone-400 mt-1">Ctrl / Shift dabakar multiple photos select karein.</p>
                    </div>

                    <div id="gallery_preview_grid" class="hidden grid grid-cols-4 sm:grid-cols-6 gap-2.5 pt-2"></div>
                </div>
            </div>

            <!-- Fabric -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Fabric Details</label>
                <input type="text" name="fabric" value="{{ old('fabric', $product->fabric) }}"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Pattern / Craft -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Weave / Embroidery</label>
                <input type="text" name="pattern" value="{{ old('pattern', $product->pattern) }}"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Description -->
            <div class="md:col-span-2">
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Product Description</label>
                <textarea name="description" rows="3"
                          class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#3f0001]">{{ old('description', $product->description) }}</textarea>
            </div>

            @include('admin.products._variants_builder', ['existingVariants' => $product->variants])
        </div>

        <!-- Merchandising Tags -->
        <div class="pt-4 border-t border-stone-200">
            <h4 class="text-xs uppercase tracking-wider font-semibold text-stone-700 mb-3">Merchandising & Home Display</h4>
            <div class="flex flex-wrap items-center gap-4 text-sm">
                <label class="flex items-center gap-2 cursor-pointer bg-[#FAF7F2] px-3.5 py-2 rounded-lg border border-[#E8D5B5] shadow-xs">
                    <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span class="font-bold text-[#3f0001] flex items-center gap-1.5">
                        <span class="text-[#C5A059] text-base">★</span>
                        <span>Feature on Home Dashboard</span>
                    </span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_new_arrival" value="1" {{ $product->is_new_arrival ? 'checked' : '' }} class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span>New Arrival Badge</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_trending" value="1" {{ $product->is_trending ? 'checked' : '' }} class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span>Trending Now</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_bestseller" value="1" {{ $product->is_bestseller ? 'checked' : '' }} class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span>Bestseller</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span>Catalog Active</span>
                </label>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end gap-3 pt-6 border-t border-stone-200">
            <a href="{{ route('admin.products') }}" class="px-5 py-2.5 rounded-lg border border-stone-300 text-stone-700 text-xs uppercase font-semibold hover:bg-stone-50">Cancel</a>
            <button type="submit" class="bg-[#3f0001] text-[#E8D5B5] px-6 py-2.5 rounded-lg text-xs uppercase font-semibold tracking-wider hover:bg-[#2a0001] transition shadow">
                Save Product Changes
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
                if (idx === 0) return;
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
        const thumbImg = document.getElementById('thumb_preview_img');

        if (thumbFile && thumbImg) {
            thumbFile.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (file) {
                    thumbImg.src = URL.createObjectURL(file);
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
                    badge.textContent = 'New #' + (idx + 1);
                    card.appendChild(img);
                    card.appendChild(badge);
                    galleryGrid.appendChild(card);
                });
            });
        }

        // Instant Remove for saved gallery images
        const savedCountEl = document.getElementById('saved_gallery_count');
        const savedSection = document.getElementById('saved_gallery_section');
        document.querySelectorAll('.remove-gallery-btn').forEach(btn => {
            btn.addEventListener('click', async function () {
                const url = this.getAttribute('data-delete-url');
                const cardId = this.getAttribute('data-card-id');
                const card = document.getElementById(cardId);
                if (!url) return;

                this.disabled = true;
                this.textContent = 'Removing...';

                try {
                    const res = await fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (!res.ok) throw new Error('Delete failed');
                    const data = await res.json();
                    if (card) card.remove();
                    if (savedCountEl && typeof data.remainingGalleryCount !== 'undefined') {
                        savedCountEl.textContent = data.remainingGalleryCount;
                        if (data.remainingGalleryCount === 0 && savedSection) {
                            savedSection.remove();
                        }
                    }
                } catch (err) {
                    this.disabled = false;
                    this.textContent = 'Remove';
                    alert('Could not remove image. Please refresh and try again.');
                }
            });
        });
    });
</script>
@endsection

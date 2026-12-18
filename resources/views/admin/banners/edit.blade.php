@extends('admin.layout')

@section('title', 'Edit Home Banner')
@section('page_title', 'Update Banner')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl border border-stone-200 shadow-sm p-6 sm:p-8">

    <div class="flex items-center justify-between pb-6 border-b border-stone-200 mb-6">
        <div>
            <h3 class="text-xl font-serif font-bold text-stone-900">Edit Banner</h3>
            <p class="text-xs text-stone-500">Update banner image, target link URL, or display order</p>
        </div>
        <a href="{{ route('admin.banners') }}" class="text-xs text-stone-500 hover:text-stone-900 font-medium">← Back to Banners</a>
    </div>

    <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- 1. DESKTOP BANNER SECTION -->
        <div class="p-4 bg-[#FAF7F2] rounded-xl border border-stone-200 space-y-3">
            <div class="flex items-center justify-between border-b border-stone-200/80 pb-2">
                <span class="text-xs uppercase font-bold tracking-wider text-stone-900">1. Desktop Banner (Wide / Landscape)</span>
                <span class="text-[10px] text-[#3f0001] bg-white font-semibold px-2 py-0.5 rounded border border-[#E8D5B5]">Desktop & Laptop</span>
            </div>

            <!-- Current Desktop Image Preview -->
            <div>
                <label class="block text-[11px] uppercase font-semibold text-stone-600 mb-1.5">Current Desktop Image</label>
                <div class="w-full h-44 rounded-lg overflow-hidden border border-stone-300 bg-stone-100">
                    <img src="{{ $banner->image }}" alt="Desktop Banner" class="w-full h-full object-cover">
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Replace Desktop Image File</label>
                <input type="file" name="image_file" accept="image/*"
                       class="w-full text-xs text-stone-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#3f0001] file:text-[#E8D5B5] hover:file:bg-[#2a0001] cursor-pointer">
            </div>

            <div>
                <label class="block text-[11px] font-medium text-stone-500 mb-1">— Or Change Desktop Image URL —</label>
                <input type="text" name="image_url" value="{{ $banner->image }}"
                       class="w-full bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                <p class="text-[10px] text-stone-400 mt-1">Recommended: 1920x800px ya 1600x700px (Widescreen Landscape)</p>
            </div>
        </div>

        <!-- 2. MOBILE BANNER SECTION -->
        <div class="p-4 bg-amber-50/60 rounded-xl border border-amber-200 space-y-3">
            <div class="flex items-center justify-between border-b border-amber-200/80 pb-2">
                <span class="text-xs uppercase font-bold tracking-wider text-amber-950 flex items-center gap-1.5">
                    <span>📱 2. Mobile Banner (Higher Height / Portrait)</span>
                </span>
                <span class="text-[10px] text-amber-900 bg-amber-100 font-semibold px-2 py-0.5 rounded border border-amber-300">Mobile Devices</span>
            </div>

            <!-- Current Mobile Image Preview -->
            <div>
                <label class="block text-[11px] uppercase font-semibold text-amber-900 mb-1.5">Current Mobile Image</label>
                <div class="w-36 h-48 rounded-lg overflow-hidden border border-amber-300 bg-white shadow-xs flex items-center justify-center">
                    @if($banner->mobile_image)
                        <img src="{{ $banner->mobile_image }}" alt="Mobile Banner" class="w-full h-full object-cover">
                    @else
                        <span class="text-[10px] text-stone-400 text-center px-2">No separate mobile image (Desktop image is used as auto-fit fallback)</span>
                    @endif
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Upload / Replace Mobile Image File</label>
                <input type="file" name="mobile_image_file" accept="image/*"
                       class="w-full text-xs text-stone-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#3f0001] file:text-[#E8D5B5] hover:file:bg-[#2a0001] cursor-pointer">
            </div>

            <div>
                <label class="block text-[11px] font-medium text-stone-500 mb-1">— Or Change Mobile Image URL —</label>
                <input type="text" name="mobile_image_url" value="{{ $banner->mobile_image ?? '' }}" placeholder="https://... or /uploads/..."
                       class="w-full bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                <p class="text-[10px] text-amber-900/80 mt-1">Recommended: 1080x1440px (Aspect 3:4) ya 1080x1920px (Aspect 9:16 portrait). Mobile screen par jyada height ke sath stunning dikhega.</p>
            </div>
        </div>

        <!-- Target Link URL -->
        <div>
            <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Destination / Target Link (URL) *</label>
            <input type="text" name="cta_link" value="{{ old('cta_link', $banner->cta_link) }}" required
                   placeholder="e.g. /shop, /category/kurtas, or /collection/the-festive-edit"
                   class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-mono font-medium focus:outline-none focus:border-[#3f0001]">
            <p class="text-[10px] text-stone-400 mt-1">Jab user banner par click karega toh is page par jayega.</p>
        </div>

        <!-- Internal Name & Sort Order -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Internal Name (Optional)</label>
                <input type="text" name="title" value="{{ old('title', $banner->title) }}"
                       placeholder="e.g. Festive Campaign"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
            </div>
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
        </div>

        <!-- Active Checkbox -->
        <div class="flex items-center gap-2 pt-2">
            <input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }} id="banner_active" class="rounded text-[#3f0001] focus:ring-[#3f0001]">
            <label for="banner_active" class="text-xs font-medium text-stone-700 cursor-pointer">Live in Storefront Slider</label>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end gap-3 pt-6 border-t border-stone-200">
            <a href="{{ route('admin.banners') }}" class="px-5 py-2.5 rounded-lg border border-stone-300 text-stone-700 text-xs uppercase font-semibold hover:bg-stone-50">Cancel</a>
            <button type="submit" class="bg-[#3f0001] text-[#E8D5B5] px-6 py-2.5 rounded-lg text-xs uppercase font-semibold tracking-wider hover:bg-[#2a0001] transition shadow">
                Save Changes
            </button>
        </div>
    </form>

</div>
@endsection

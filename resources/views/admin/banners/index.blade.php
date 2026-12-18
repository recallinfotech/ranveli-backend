@extends('admin.layout')

@section('title', 'Home Banners Management')
@section('page_title', 'Hero Banners & Store Visuals')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Left: Existing Banners List (2 Cols) -->
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-stone-200 flex items-center justify-between">
                <div>
                    <h3 class="font-serif font-bold text-stone-900 text-lg">Active Homepage Banners</h3>
                    <p class="text-xs text-stone-500">Pure graphical banners displayed with zero dark overlays and clickable destination URLs</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 bg-[#FAF7F2] text-[#3f0001] border border-[#E8D5B5] rounded-full">
                    {{ $banners->total() }} Banner{{ $banners->total() === 1 ? '' : 's' }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                        <tr>
                            <th class="p-4">Banner Preview</th>
                            <th class="p-4">Target Link (URL)</th>
                            <th class="p-4">Sort</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($banners as $banner)
                            <tr class="hover:bg-stone-50 transition">
                                <!-- Image Preview (Desktop & Mobile) -->
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            <div class="relative w-36 h-20 rounded-lg overflow-hidden border border-stone-200 bg-stone-100 shadow-xs">
                                                <img src="{{ $banner->image }}" alt="Desktop Banner #{{ $banner->id }}" class="w-full h-full object-cover">
                                            </div>
                                            <span class="block text-[10px] text-stone-500 font-medium mt-0.5">🖥️ Desktop (Wide)</span>
                                        </div>
                                        <div>
                                            <div class="relative w-14 h-20 rounded-lg overflow-hidden border border-stone-200 bg-stone-100 shadow-xs flex items-center justify-center">
                                                @if($banner->mobile_image)
                                                    <img src="{{ $banner->mobile_image }}" alt="Mobile Banner #{{ $banner->id }}" class="w-full h-full object-cover">
                                                @else
                                                    <span class="text-[8px] text-stone-400 text-center px-1 leading-tight">Desktop Fallback</span>
                                                @endif
                                            </div>
                                            <span class="block text-[10px] text-stone-500 font-medium mt-0.5">📱 Mobile</span>
                                        </div>
                                    </div>
                                    @if($banner->title && $banner->title !== 'Banner')
                                        <p class="text-[11px] font-semibold text-stone-700 mt-1 truncate max-w-[210px]">{{ $banner->title }}</p>
                                    @endif
                                </td>

                                <!-- Target URL -->
                                <td class="p-4">
                                    <a href="{{ $banner->cta_link }}" target="_blank" class="font-mono text-xs text-[#3f0001] font-semibold hover:underline flex items-center gap-1">
                                        <span class="truncate max-w-[200px]">{{ $banner->cta_link }}</span>
                                        <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </td>

                                <!-- Sort Order -->
                                <td class="p-4 text-xs font-bold text-stone-700">
                                    #{{ $banner->sort_order }}
                                </td>

                                <!-- Status -->
                                <td class="p-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded text-xs font-semibold {{ $banner->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-100 text-stone-600' }}">
                                        {{ $banner->is_active ? 'Live in Store' : 'Inactive' }}
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td class="p-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.banners.edit', $banner->id) }}" class="p-1.5 text-stone-500 hover:text-[#3f0001] hover:bg-stone-100 rounded transition" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Delete this banner?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-rose-400 hover:text-rose-600 hover:bg-rose-50 rounded transition" title="Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-stone-400">No banners uploaded yet. Use the form on the right to upload one.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($banners->hasPages())
                <div class="p-4 border-t border-stone-200">
                    {{ $banners->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Right: Simple Banner Upload Form (1 Col) -->
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 space-y-5">
        <div class="border-b border-stone-100 pb-3">
            <h3 class="font-serif font-bold text-stone-900 text-lg">Upload New Banner</h3>
            <p class="text-xs text-stone-500">Sirf banner image aur target URL dalein (text design image ke andar hi aayega)</p>
        </div>

        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- 1. Desktop Banner Image -->
            <div class="p-3.5 bg-[#FAF7F2] rounded-lg border border-stone-200 space-y-2">
                <div class="flex items-center justify-between">
                    <label class="block text-xs uppercase font-bold tracking-wider text-stone-800">
                        1. Desktop Banner Image (Wide) *
                    </label>
                    <span class="text-[10px] text-[#3f0001] bg-[#FAF7F2] font-semibold px-2 py-0.5 rounded border border-[#E8D5B5]">PC / Laptop</span>
                </div>
                <input type="file" name="image_file" accept="image/*"
                       class="w-full text-xs text-stone-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#3f0001] file:text-[#E8D5B5] hover:file:bg-[#2a0001] cursor-pointer">
                <input type="text" name="image_url" placeholder="— Or Desktop Image URL (https://... or /uploads/...) —"
                       class="w-full bg-white border border-stone-300 rounded px-2.5 py-1.5 text-xs focus:outline-none focus:border-[#3f0001]">
                <p class="text-[10px] text-stone-500">Recommended: 1920x800px ya 1600x700px (Widescreen Landscape)</p>
            </div>

            <!-- 2. Mobile Banner Image (Higher Height / Portrait) -->
            <div class="p-3.5 bg-amber-50/70 rounded-lg border border-amber-200 space-y-2">
                <div class="flex items-center justify-between">
                    <label class="block text-xs uppercase font-bold tracking-wider text-amber-950 flex items-center gap-1.5">
                        <span>📱 2. Mobile Banner Image (Higher Height)</span>
                    </label>
                    <span class="text-[10px] text-amber-800 bg-amber-100 font-semibold px-2 py-0.5 rounded border border-amber-300">Optional / Recommended</span>
                </div>
                <input type="file" name="mobile_image_file" accept="image/*"
                       class="w-full text-xs text-stone-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#3f0001] file:text-[#E8D5B5] hover:file:bg-[#2a0001] cursor-pointer">
                <input type="text" name="mobile_image_url" placeholder="— Or Mobile Image URL (https://... or /uploads/...) —"
                       class="w-full bg-white border border-amber-300/80 rounded px-2.5 py-1.5 text-xs focus:outline-none focus:border-[#3f0001]">
                <p class="text-[10px] text-amber-900/80 leading-relaxed">
                    Recommended: 1080x1440px (Aspect 3:4) ya 1080x1920px (Aspect 9:16 portrait). Mobile screens par lambi height ke sath design render hoga. Khali chhodne par desktop image hi auto-fit hogi.
                </p>
            </div>

            <!-- 3. Target URL Link -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">
                    3. Destination / Target Link (URL) *
                </label>
                <input type="text" name="cta_link" value="{{ old('cta_link', '/shop') }}" required
                       placeholder="e.g. /shop, /category/kurtas, or /collection/the-festive-edit"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-mono font-medium focus:outline-none focus:border-[#3f0001]">
                <p class="text-[10px] text-stone-400 mt-1">Jab user banner par click karega toh is page par jayega.</p>
            </div>

            <!-- Sort Order & Optional Internal Name -->
            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-stone-100">
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Internal Name</label>
                    <input type="text" name="title" placeholder="e.g. Festive Campaign"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $banners->count() + 1 }}" min="0"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs">
                </div>
            </div>

            <!-- Active Checkbox -->
            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" value="1" checked id="banner_active" class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                <label for="banner_active" class="text-xs font-medium text-stone-700 cursor-pointer">Live in Storefront Slider</label>
            </div>

            <button type="submit" class="w-full bg-[#3f0001] text-[#E8D5B5] py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#2a0001] transition shadow">
                Upload & Publish Banner
            </button>
        </form>
    </div>

</div>
@endsection

@extends('admin.layout')

@section('title', 'Products Catalog')
@section('page_title', 'Products & Collection Management')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm text-stone-600">Showing all products, pricing, GST rules, variants, and stock.</p>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.products.bulkImport') }}" class="bg-white border border-[#E8D5B5] text-[#3f0001] px-4 py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#FAF7F2] transition shadow-xs flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                Bulk Import (CSV)
            </a>
            <a href="{{ route('admin.products.create') }}" class="bg-[#3f0001] text-[#E8D5B5] px-4 py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#2a0001] transition shadow flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add New Product
            </a>
        </div>
    </div>

    <!-- Product Table -->
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="p-4">Piece</th>
                        <th class="p-4">Category & Sub-Category</th>
                        <th class="p-4">Brand / Label</th>
                        <th class="p-4">Price (INR)</th>
                        <th class="p-4">Stock</th>
                        <th class="p-4">Home Display</th>
                        <th class="p-4">Tags</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-stone-50 transition">
                            <!-- Image + Title -->
                            @php
                                $thumbImg = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                                $galleryCount = $product->images->count();
                            @endphp
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="relative flex-shrink-0">
                                        <img src="{{ $thumbImg->url ?? 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=120&q=80' }}"
                                             alt="{{ $product->name }}"
                                             class="w-12 h-14 object-cover rounded-md border border-stone-200">
                                        @if($galleryCount > 1)
                                            <span class="absolute -bottom-1 -right-1 bg-[#3f0001] text-[#E8D5B5] text-[9px] font-bold px-1 rounded shadow-xs">
                                                +{{ $galleryCount - 1 }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="min-w-0 max-w-xs">
                                        <p class="font-medium text-stone-900 truncate">{{ $product->name }}</p>
                                        <p class="text-xs text-stone-400 font-mono">{{ $product->sku }} · {{ $galleryCount }} {{ $galleryCount === 1 ? 'photo' : 'photos' }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Category & Sub-Category -->
                            <td class="p-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-[#FAF7F2] text-[#3f0001] border border-[#E8D5B5]">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </span>
                                @if($product->subCategory)
                                    <span class="block text-xs text-stone-500 mt-1">
                                        ↳ {{ $product->subCategory->name }}
                                    </span>
                                @endif
                            </td>

                            <!-- Brand -->
                            <td class="p-4">
                                @if($product->brand)
                                    <span class="text-xs font-semibold text-stone-800 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-[#C5A059]"></span>
                                        {{ $product->brand->name }}
                                    </span>
                                @else
                                    <span class="text-xs text-stone-400 italic">RANVELI</span>
                                @endif
                            </td>

                            <!-- Price -->
                            <td class="p-4">
                                <p class="font-semibold text-stone-900">₹{{ number_format($product->selling_price, 2) }}</p>
                                @if($product->mrp > $product->selling_price)
                                    <p class="text-xs text-stone-400 line-through">₹{{ number_format($product->mrp, 2) }}</p>
                                @endif
                                <span class="inline-block mt-1 text-[10px] font-semibold px-1.5 py-0.5 rounded {{ ($product->tax_included ?? true) ? 'bg-stone-100 text-stone-600' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                    GST {{ (float)($product->gst_rate ?? 5) }}% ({{ ($product->tax_included ?? true) ? 'Incl.' : 'Excl.' }})
                                </span>
                            </td>

                            <!-- Stock -->
                            <td class="p-4">
                                <span class="inline-block px-2.5 py-0.5 rounded text-xs font-bold
                                    @if($product->stock <= 0) bg-rose-100 text-rose-800
                                    @elseif($product->stock <= 5) bg-amber-100 text-amber-800
                                    @else bg-emerald-100 text-emerald-800 @endif">
                                    {{ $product->stock }} in stock
                                </span>
                            </td>

                            <!-- Home Featured Toggle Button -->
                            <td class="p-4">
                                <form action="{{ route('admin.products.toggleFeatured', $product->id) }}" method="POST">
                                    @csrf
                                    @if($product->is_featured)
                                        <button type="submit"
                                                title="Currently Featured on Home. Click to unfeature."
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-300 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-300 transition shadow-xs cursor-pointer">
                                            <span class="text-amber-500 text-xs">★</span>
                                            <span>Featured</span>
                                        </button>
                                    @else
                                        <button type="submit"
                                                title="Click to Feature on Home Homepage"
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-stone-100 text-stone-500 border border-stone-200 hover:bg-amber-50 hover:text-amber-800 hover:border-amber-300 transition cursor-pointer">
                                            <span class="text-stone-400 text-xs">☆</span>
                                            <span>Standard</span>
                                        </button>
                                    @endif
                                </form>
                            </td>

                            <!-- Tags -->
                            <td class="p-4">
                                <div class="flex flex-wrap gap-1">
                                    @if($product->is_new_arrival)
                                        <span class="text-[10px] bg-purple-50 text-purple-700 px-1.5 py-0.5 rounded border border-purple-200">New</span>
                                    @endif
                                    @if($product->is_trending)
                                        <span class="text-[10px] bg-amber-50 text-amber-700 px-1.5 py-0.5 rounded border border-amber-200">Trending</span>
                                    @endif
                                    @if($product->is_bestseller)
                                        <span class="text-[10px] bg-emerald-50 text-emerald-700 px-1.5 py-0.5 rounded border border-emerald-200">Bestseller</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="p-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="text-stone-500 hover:text-[#3f0001] text-xs font-semibold p-1.5 hover:bg-stone-100 rounded transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete \'{{ $product->name }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-stone-400 hover:text-rose-600 text-xs p-1.5 hover:bg-rose-50 rounded transition" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-stone-500 text-sm">
                                No products found in the catalog.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

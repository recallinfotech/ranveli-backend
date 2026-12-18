@extends('admin.layout')

@section('title', 'Featured Products on Home Dashboard')
@section('page_title', 'Home Dashboard Featured Showcase')

@section('content')
<div class="space-y-8">

    <!-- Overview Banner -->
    <div class="bg-gradient-to-r from-[#3B0B12] to-[#2a0001] text-white p-6 sm:p-8 rounded-2xl shadow-sm border border-[#2a0001] flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-[#FAF7F2]/10 text-[#E8D5B5] border border-[#E8D5B5]/20 mb-2">
                <svg class="w-3.5 h-3.5 text-[#C5A059]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span>Curated Home Showcase</span>
            </div>
            <h2 class="text-2xl font-serif font-bold text-[#E8D5B5]">Home Page Featured Products</h2>
            <p class="text-xs text-stone-300 mt-1 max-w-xl">
                Products highlighted below are prominently showcased in the "Featured Collection" section on your website homepage. Use the toggle button to feature or remove products.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs bg-[#3f0001] text-[#E8D5B5] px-4 py-2 rounded-lg border border-[#E8D5B5]/30 font-semibold font-mono">
                {{ $featuredProducts->count() }} Pieces Featured
            </span>
            <a href="http://localhost:3000" target="_blank" class="text-xs bg-[#C5A059] text-stone-900 px-4 py-2 rounded-lg font-bold hover:bg-[#d4af37] transition shadow flex items-center gap-1.5">
                <span>View On Website</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
        </div>
    </div>

    <!-- 1. Currently Featured Products Grid -->
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6">
        <div class="flex items-center justify-between border-b border-stone-200 pb-4 mb-6">
            <div>
                <h3 class="font-serif text-lg font-bold text-stone-900 flex items-center gap-2">
                    <span class="text-amber-500">★</span>
                    <span>Active Home Featured Products ({{ $featuredProducts->count() }})</span>
                </h3>
                <p class="text-xs text-stone-500 mt-0.5">Live on storefront homepage right now.</p>
            </div>
        </div>

        @if($featuredProducts->isEmpty())
            <div class="p-12 text-center text-stone-400">
                <svg class="w-12 h-12 mx-auto text-stone-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                <p class="font-medium text-stone-700">No products are currently marked as featured.</p>
                <p class="text-xs text-stone-400 mt-1">Select products from the catalog below to feature them on the homepage.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    <div class="bg-stone-50/50 rounded-xl border border-stone-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                        <div class="relative aspect-[3/4] bg-stone-100 overflow-hidden">
                            <img src="{{ $product->images->first()->url ?? 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=400&q=80' }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover">
                            <span class="absolute top-2.5 left-2.5 bg-[#3f0001] text-[#E8D5B5] px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wider shadow">
                                ★ Featured
                            </span>
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider text-[#C5A059] font-bold">
                                    {{ $product->brand->name ?? 'RANVELI' }}
                                </span>
                                <h4 class="font-medium text-stone-900 text-sm line-clamp-1 mt-0.5" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h4>
                                <p class="text-xs text-stone-500 font-mono mt-0.5">{{ $product->category->name ?? 'Apparel' }}</p>
                                <p class="font-bold text-stone-900 text-sm mt-1">₹{{ number_format($product->selling_price, 2) }}</p>
                            </div>

                            <div class="pt-3 border-t border-stone-200 mt-3 flex items-center justify-between gap-2">
                                <form action="{{ route('admin.products.toggleFeatured', $product->id) }}" method="POST" class="w-full">
                                    @csrf
                                    <button type="submit"
                                            class="w-full bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 py-1.5 px-3 rounded-lg text-xs font-semibold transition flex items-center justify-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>Remove from Home</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 2. Quick Feature from Other Products -->
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6">
        <div class="flex items-center justify-between border-b border-stone-200 pb-4 mb-6">
            <div>
                <h3 class="font-serif text-lg font-bold text-stone-900">Add More Products to Home Showcase</h3>
                <p class="text-xs text-stone-500 mt-0.5">Click the "★ Feature on Home" button next to any product to immediately display it on the storefront.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-stone-600">
                <thead class="bg-stone-50 text-xs uppercase font-semibold text-stone-500 border-b border-stone-200">
                    <tr>
                        <th class="px-4 py-3">Piece</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Brand</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Stock</th>
                        <th class="px-4 py-3 text-right">Feature Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($allProducts as $p)
                        <tr class="hover:bg-stone-50/60 transition">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $p->images->first()->url ?? 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=100&q=80' }}"
                                         alt="{{ $p->name }}"
                                         class="w-10 h-12 object-cover rounded border border-stone-200 flex-shrink-0">
                                    <div>
                                        <p class="font-medium text-stone-900 truncate max-w-xs">{{ $p->name }}</p>
                                        <p class="text-xs text-stone-400 font-mono">{{ $p->sku }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                {{ $p->category->name ?? 'General' }}
                            </td>
                            <td class="px-4 py-3 text-xs font-semibold text-[#3f0001]">
                                {{ $p->brand->name ?? 'RANVELI' }}
                            </td>
                            <td class="px-4 py-3 text-xs font-bold text-stone-800">
                                ₹{{ number_format($p->selling_price, 2) }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold {{ $p->stock > 5 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $p->stock }} in stock
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('admin.products.toggleFeatured', $p->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit"
                                            class="bg-[#FAF7F2] hover:bg-[#3f0001] text-[#3f0001] hover:text-[#E8D5B5] border border-[#E8D5B5] px-3.5 py-1.5 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 shadow-xs">
                                        <svg class="w-3.5 h-3.5 text-[#C5A059]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span>★ Feature on Home</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-stone-400">All active products are already featured!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection


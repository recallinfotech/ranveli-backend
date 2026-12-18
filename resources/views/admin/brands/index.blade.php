@extends('admin.layout')

@section('title', 'Brands & Labels Management')
@section('page_title', 'Brands & Artisan Houses')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- Left: Brands List (2 Cols) -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-stone-200 overflow-hidden">
        <div class="p-6 border-b border-stone-200 flex items-center justify-between">
            <div>
                <h3 class="font-serif text-lg font-bold text-stone-900">All Brands & Labels ({{ $brands->count() }})</h3>
                <p class="text-xs text-stone-500 mt-1">Heritage fashion labels, craft guilds, and luxury designer lines featured on RANVELI.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-stone-600">
                <thead class="bg-stone-50 text-xs uppercase font-semibold text-stone-500 border-b border-stone-200">
                    <tr>
                        <th class="px-6 py-4">Brand / Label</th>
                        <th class="px-6 py-4">Website</th>
                        <th class="px-6 py-4">Products</th>
                        <th class="px-6 py-4">Featured</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($brands as $brand)
                        <tr class="hover:bg-stone-50/60 transition">
                            <td class="px-6 py-4 font-medium text-stone-900">
                                <div class="flex items-center gap-3">
                                    @if($brand->logo)
                                        <img src="{{ $brand->logo }}" alt="{{ $brand->name }}" class="w-10 h-10 rounded-full object-cover border border-[#E8D5B5] flex-shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-[#FAF7F2] border border-[#E8D5B5] flex items-center justify-center text-xs font-serif font-bold text-[#3f0001] flex-shrink-0">
                                            {{ substr($brand->name, 0, 2) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-stone-900">{{ $brand->name }}</p>
                                        <p class="text-[11px] text-stone-400 font-mono">{{ $brand->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($brand->website)
                                    <a href="{{ $brand->website }}" target="_blank" class="text-xs text-[#3f0001] hover:underline flex items-center gap-1">
                                        <span>{{ parse_url($brand->website, PHP_URL_HOST) ?? $brand->website }}</span>
                                        <svg class="w-3 h-3 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                @else
                                    <span class="text-xs text-stone-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-stone-800">{{ $brand->products_count }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($brand->is_featured)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-[#FAF7F2] text-[#3f0001] border border-[#E8D5B5]">
                                        ★ Featured
                                    </span>
                                @else
                                    <span class="text-xs text-stone-400">Standard</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($brand->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-stone-100 text-stone-600 border border-stone-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span> Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.brands.edit', $brand->id) }}" class="p-1.5 text-stone-500 hover:text-[#3f0001] transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" onsubmit="return confirm('Delete brand \'{{ $brand->name }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-stone-400 hover:text-rose-600 transition" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-stone-400">No brands found. Register your first brand using the form.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right: Add Brand Form (1 Col) -->
    <div class="bg-white rounded-xl shadow-sm border border-stone-200 p-6 self-start">
        <h3 class="font-serif text-lg font-bold text-stone-900 border-b border-stone-200 pb-3">Add New Brand / Label</h3>
        <p class="text-xs text-stone-500 mt-2 mb-6">Register a brand or designer house to tag on products and filter in catalog.</p>

        <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Brand Name *</label>
                <input type="text" name="name" required placeholder="e.g. RANVELI, Varanasi Silks" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Slug (Optional)</label>
                <input type="text" name="slug" placeholder="e.g. varanasi-silk-guild" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
                <p class="text-[11px] text-stone-400 mt-0.5">Auto-generated from name if blank.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Upload Brand Logo</label>
                <input type="file" name="logo_file" accept="image/*" class="w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#FAF7F2] file:text-[#3f0001] hover:file:bg-[#E8D5B5]">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Or Logo URL</label>
                <input type="text" name="logo_url" placeholder="https://... or /uploads/..." class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Official Website</label>
                <input type="url" name="website" placeholder="https://branddomain.com" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Brand Description</label>
                <textarea name="description" rows="3" placeholder="Artisan history, weave specialization, or designer background..." class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="1" min="0" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
                </div>
                <div class="space-y-1.5 pt-4">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                        <span class="text-xs font-semibold text-stone-700">Featured Brand</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer block">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                        <span class="text-xs font-semibold text-stone-700">Active</span>
                    </label>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-[#3f0001] text-[#E8D5B5] py-2.5 rounded-lg text-sm font-semibold hover:bg-[#2a0001] transition shadow">
                    Create Brand
                </button>
            </div>
        </form>
    </div>

</div>
@endsection


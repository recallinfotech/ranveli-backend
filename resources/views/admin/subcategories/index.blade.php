@extends('admin.layout')

@section('title', 'Sub-Categories Management')
@section('page_title', 'Sub-Categories & Micro-Collections')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- Left: Subcategories List (2 Cols) -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-stone-200 overflow-hidden">
        <div class="p-6 border-b border-stone-200 flex items-center justify-between">
            <div>
                <h3 class="font-serif text-lg font-bold text-stone-900">All Sub-Categories ({{ $subCategories->count() }})</h3>
                <p class="text-xs text-stone-500 mt-1">Hierarchical sub-collections mapped to primary apparel & jewelry categories.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-stone-600">
                <thead class="bg-stone-50 text-xs uppercase font-semibold text-stone-500 border-b border-stone-200">
                    <tr>
                        <th class="px-6 py-4">Sub-Category</th>
                        <th class="px-6 py-4">Parent Category</th>
                        <th class="px-6 py-4">Products</th>
                        <th class="px-6 py-4">Sort</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($subCategories as $sub)
                        <tr class="hover:bg-stone-50/60 transition">
                            <td class="px-6 py-4 font-medium text-stone-900">
                                <div class="flex items-center gap-3">
                                    @if($sub->image)
                                        <img src="{{ $sub->image }}" alt="{{ $sub->name }}" class="w-10 h-10 rounded object-cover border border-stone-200 flex-shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded bg-[#FAF7F2] border border-[#E8D5B5] flex items-center justify-center text-xs font-serif font-bold text-[#3f0001] flex-shrink-0">
                                            {{ substr($sub->name, 0, 2) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-stone-900">{{ $sub->name }}</p>
                                        <p class="text-[11px] text-stone-400 font-mono">{{ $sub->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FAF7F2] text-[#3f0001] border border-[#E8D5B5]">
                                    {{ $sub->category->name ?? 'None' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-stone-800">{{ $sub->products_count }}</span>
                            </td>
                            <td class="px-6 py-4 text-xs font-mono text-stone-500">
                                {{ $sub->sort_order }}
                            </td>
                            <td class="px-6 py-4">
                                @if($sub->is_active)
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
                                    <a href="{{ route('admin.subcategories.edit', $sub->id) }}" class="p-1.5 text-stone-500 hover:text-[#3f0001] transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.subcategories.destroy', $sub->id) }}" method="POST" onsubmit="return confirm('Delete sub-category \'{{ $sub->name }}\'?')">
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
                            <td colspan="6" class="px-6 py-12 text-center text-stone-400">No sub-categories found. Add one using the form on the right.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right: Add Subcategory Form (1 Col) -->
    <div class="bg-white rounded-xl shadow-sm border border-stone-200 p-6 self-start">
        <h3 class="font-serif text-lg font-bold text-stone-900 border-b border-stone-200 pb-3">Add New Sub-Category</h3>
        <p class="text-xs text-stone-500 mt-2 mb-6">Create a distinct sub-category belonging to a main category for precision catalog filtering.</p>

        <form action="{{ route('admin.subcategories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Parent Category *</label>
                <select name="category_id" required class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
                    <option value="">-- Select Parent Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Sub-Category Name *</label>
                <input type="text" name="name" required placeholder="e.g. Anarkali Suits, Banarasi Sarees" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">URL Slug (Optional)</label>
                <input type="text" name="slug" placeholder="e.g. anarkali-suits" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
                <p class="text-[11px] text-stone-400 mt-0.5">Auto-generated from name if left empty.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Upload Thumbnail Image</label>
                <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#FAF7F2] file:text-[#3f0001] hover:file:bg-[#E8D5B5]">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Or Image URL</label>
                <input type="text" name="image_url" placeholder="https://... or /uploads/..." class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Description</label>
                <textarea name="description" rows="3" placeholder="Brief note on this sub-category..." class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="1" min="0" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
                </div>
                <div class="flex items-center pt-5">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                        <span class="text-xs font-semibold text-stone-700">Active</span>
                    </label>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-[#3f0001] text-[#E8D5B5] py-2.5 rounded-lg text-sm font-semibold hover:bg-[#2a0001] transition shadow">
                    Create Sub-Category
                </button>
            </div>
        </form>
    </div>

</div>
@endsection


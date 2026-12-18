@extends('admin.layout')

@section('title', 'Categories & Subcategories Management')
@section('page_title', 'Categories & Subcategories')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Left: Existing Categories Table (2 Cols) -->
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-stone-200 flex items-center justify-between">
                <div>
                    <h3 class="font-serif font-bold text-stone-900 text-lg">Store Categories & Menus</h3>
                    <p class="text-xs text-stone-500">Live categories displayed on website header, mega menu, and home page</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 bg-[#FAF7F2] text-[#3f0001] border border-[#E8D5B5] rounded-full">
                    {{ $categories->count() }} Categories
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                        <tr>
                            <th class="p-4">Category</th>
                            <th class="p-4">Subcategories</th>
                            <th class="p-4">Products</th>
                            <th class="p-4">Sort</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($categories as $category)
                            <tr class="hover:bg-stone-50">
                                <!-- Image & Title -->
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-14 rounded-md overflow-hidden bg-stone-100 border border-stone-200 flex-shrink-0">
                                            <img src="{{ $category->image }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-semibold text-stone-900 text-xs">{{ $category->name }}</p>
                                            <span class="font-mono text-[10px] text-stone-400">/category/{{ $category->slug }}</span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Subcategories -->
                                <td class="p-4 max-w-xs">
                                    @if(!empty($category->subcategories) && is_array($category->subcategories))
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($category->subcategories as $sub)
                                                <span class="inline-block text-[10px] bg-[#FAF7F2] text-stone-700 px-2 py-0.5 rounded border border-[#E8D5B5]">
                                                    {{ $sub }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-xs text-stone-400 italic">No subcategories</span>
                                    @endif
                                </td>

                                <!-- Products Count -->
                                <td class="p-4 text-xs font-semibold text-stone-700">
                                    {{ $category->products_count }} piece(s)
                                </td>

                                <!-- Sort Order -->
                                <td class="p-4 text-xs font-bold text-stone-700">
                                    #{{ $category->sort_order }}
                                </td>

                                <!-- Status -->
                                <td class="p-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded text-xs font-semibold {{ $category->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-100 text-stone-600' }}">
                                        {{ $category->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td class="p-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="p-1.5 text-stone-500 hover:text-[#3f0001] hover:bg-stone-100 rounded transition" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete category {{ $category->name }}?');">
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
                                <td colspan="6" class="p-8 text-center text-stone-400">No categories found. Create one using the form on the right.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right: Add New Category Form (1 Col) -->
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 space-y-5">
        <div class="border-b border-stone-100 pb-3">
            <h3 class="font-serif font-bold text-stone-900 text-lg">Add New Category</h3>
            <p class="text-xs text-stone-500">Create categories and subcategories</p>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">
                    Category Name *
                </label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Lehengas, Dupattas, Jewellery" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-medium focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Slug -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">
                    Slug (URL Key)
                </label>
                <input type="text" name="slug" value="{{ old('slug') }}" placeholder="e.g. lehengas (auto-generated if empty)"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-mono focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Subcategories (Comma-separated) -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">
                    Subcategories (Comma or Line Separated)
                </label>
                <textarea name="subcategories" rows="3" placeholder="Bridal Lehengas, Floral Lehengas, Velvet Lehengas, Jacket Lehengas"
                          class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">{{ old('subcategories') }}</textarea>
                <p class="text-[10px] text-stone-400 mt-1">Har subcategory comma se alag karein. Yeh mega menu dropdown mein show hogi.</p>
            </div>

            <!-- Category Image Upload -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1.5">
                    Category Image
                </label>
                <div class="border-2 border-dashed border-stone-300 rounded-lg p-3 text-center bg-[#FAF7F2]">
                    <input type="file" name="image_file" accept="image/*"
                           class="w-full text-xs text-stone-500 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-[#3f0001] file:text-[#E8D5B5] hover:file:bg-[#2a0001] cursor-pointer">
                </div>
            </div>

            <!-- Image URL -->
            <div>
                <label class="block text-[11px] font-medium text-stone-500 mb-1">— Or Paste Direct Image URL —</label>
                <input type="text" name="image_url" placeholder="https://images.unsplash.com/... or /uploads/..."
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">
                    Description
                </label>
                <textarea name="description" rows="2" placeholder="Handcrafted Indian ethnic wear..."
                          class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">{{ old('description') }}</textarea>
            </div>

            <!-- Sort Order & Active -->
            <div class="grid grid-cols-2 gap-3 pt-2">
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $categories->count() + 1 }}"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="flex items-center pt-5">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                        <span class="text-xs font-medium text-stone-700">Active in Store</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="w-full bg-[#3f0001] text-[#E8D5B5] py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#2a0001] transition shadow">
                Save Category
            </button>
        </form>
    </div>

</div>
@endsection


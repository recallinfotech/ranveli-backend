@extends('admin.layout')

@section('title', 'Edit Category - ' . $category->name)
@section('page_title', 'Edit Category & Subcategories')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl border border-stone-200 shadow-sm p-6 sm:p-8">

    <div class="flex items-center justify-between pb-6 border-b border-stone-200 mb-6">
        <div>
            <h3 class="text-xl font-serif font-bold text-stone-900">Edit Category: {{ $category->name }}</h3>
            <p class="text-xs text-stone-500">Slug: <span class="font-mono text-[#3f0001] font-semibold">{{ $category->slug }}</span></p>
        </div>
        <a href="{{ route('admin.categories') }}" class="text-xs text-stone-500 hover:text-stone-900 font-medium">← Back to Categories</a>
    </div>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Name & Slug -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Category Name *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-medium focus:outline-none focus:border-[#3f0001]">
            </div>
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Slug *</label>
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-mono focus:outline-none focus:border-[#3f0001]">
            </div>
        </div>

        <!-- Subcategories -->
        <div>
            <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">
                Subcategories (Comma or Line Separated)
            </label>
            @php
                $subText = is_array($category->subcategories) ? implode(', ', $category->subcategories) : '';
            @endphp
            <textarea name="subcategories" rows="3"
                      class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">{{ old('subcategories', $subText) }}</textarea>
            <p class="text-[10px] text-stone-400 mt-1">Example: Straight Kurtas, A-Line Kurtas, Anarkali Kurtas, Short Kurtas</p>
        </div>

        <!-- Current Image Preview -->
        <div>
            <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-2">Category Image</label>
            <div class="flex items-center gap-4">
                <div class="w-20 h-24 rounded-lg overflow-hidden border border-stone-300 bg-stone-100 flex-shrink-0">
                    <img src="{{ $category->image }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                </div>
                <div class="flex-1 space-y-2">
                    <input type="file" name="image_file" accept="image/*"
                           class="w-full text-xs text-stone-500 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-[#3f0001] file:text-[#E8D5B5] hover:file:bg-[#2a0001] cursor-pointer">
                    <input type="text" name="image_url" value="{{ $category->image }}" placeholder="Or paste direct image URL..."
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>
            </div>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Description</label>
            <textarea name="description" rows="2"
                      class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">{{ old('description', $category->description) }}</textarea>
        </div>

        <!-- Sort Order & Active -->
        <div class="grid grid-cols-2 gap-4 pt-2 border-t border-stone-200">
            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="flex items-center pt-5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span class="text-xs font-medium text-stone-700">Active in Store & Menus</span>
                </label>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-stone-200">
            <a href="{{ route('admin.categories') }}" class="px-5 py-2.5 rounded-lg border border-stone-300 text-stone-700 text-xs uppercase font-semibold hover:bg-stone-50">Cancel</a>
            <button type="submit" class="bg-[#3f0001] text-[#E8D5B5] px-6 py-2.5 rounded-lg text-xs uppercase font-semibold tracking-wider hover:bg-[#2a0001] transition shadow">
                Save Category Changes
            </button>
        </div>
    </form>

</div>
@endsection


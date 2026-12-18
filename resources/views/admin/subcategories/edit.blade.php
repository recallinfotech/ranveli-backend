@extends('admin.layout')

@section('title', 'Edit Sub-Category: ' . $subCategory->name)
@section('page_title', 'Edit Sub-Category')

@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow-sm border border-stone-200 p-8">
    <div class="flex items-center justify-between border-b border-stone-200 pb-4 mb-6">
        <div>
            <h3 class="font-serif text-xl font-bold text-stone-900">Edit Sub-Category: {{ $subCategory->name }}</h3>
            <p class="text-xs text-stone-500 mt-1">Update collection details and parent category linkage.</p>
        </div>
        <a href="{{ route('admin.subcategories') }}" class="text-xs bg-stone-100 text-stone-600 px-3 py-1.5 rounded hover:bg-stone-200 transition">
            &larr; Back to Sub-Categories
        </a>
    </div>

    <form action="{{ route('admin.subcategories.update', $subCategory->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Parent Category *</label>
            <select name="category_id" required class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $subCategory->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Sub-Category Name *</label>
            <input type="text" name="name" value="{{ old('name', $subCategory->name) }}" required class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">URL Slug *</label>
            <input type="text" name="slug" value="{{ old('slug', $subCategory->slug) }}" required class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Current Image</label>
            @if($subCategory->image)
                <div class="mb-3">
                    <img src="{{ $subCategory->image }}" alt="{{ $subCategory->name }}" class="w-20 h-20 rounded-lg object-cover border border-stone-200">
                </div>
            @else
                <p class="text-xs text-stone-400 italic mb-2">No image uploaded yet.</p>
            @endif

            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Upload New Image</label>
            <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#FAF7F2] file:text-[#3f0001] hover:file:bg-[#E8D5B5]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Or Image URL</label>
            <input type="text" name="image_url" value="{{ old('image_url', $subCategory->image) }}" placeholder="https://... or /uploads/..." class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">{{ old('description', $subCategory->description) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $subCategory->sort_order) }}" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
            </div>
            <div class="flex items-center pt-5">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $subCategory->is_active ? 'checked' : '' }} class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span class="text-xs font-semibold text-stone-700">Active Status</span>
                </label>
            </div>
        </div>

        <div class="pt-4 flex items-center gap-3">
            <button type="submit" class="bg-[#3f0001] text-[#E8D5B5] px-6 py-2.5 rounded-lg text-sm font-semibold hover:bg-[#2a0001] transition shadow">
                Save Changes
            </button>
            <a href="{{ route('admin.subcategories') }}" class="text-sm text-stone-500 hover:text-stone-800">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection


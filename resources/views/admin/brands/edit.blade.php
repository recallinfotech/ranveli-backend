@extends('admin.layout')

@section('title', 'Edit Brand: ' . $brand->name)
@section('page_title', 'Edit Brand')

@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow-sm border border-stone-200 p-8">
    <div class="flex items-center justify-between border-b border-stone-200 pb-4 mb-6">
        <div>
            <h3 class="font-serif text-xl font-bold text-stone-900">Edit Brand: {{ $brand->name }}</h3>
            <p class="text-xs text-stone-500 mt-1">Update label information, logo, and website links.</p>
        </div>
        <a href="{{ route('admin.brands') }}" class="text-xs bg-stone-100 text-stone-600 px-3 py-1.5 rounded hover:bg-stone-200 transition">
            &larr; Back to Brands
        </a>
    </div>

    <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Brand Name *</label>
            <input type="text" name="name" value="{{ old('name', $brand->name) }}" required class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">URL Slug *</label>
            <input type="text" name="slug" value="{{ old('slug', $brand->slug) }}" required class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Current Brand Logo</label>
            @if($brand->logo)
                <div class="mb-3">
                    <img src="{{ $brand->logo }}" alt="{{ $brand->name }}" class="w-20 h-20 rounded-full object-cover border border-[#E8D5B5]">
                </div>
            @else
                <p class="text-xs text-stone-400 italic mb-2">No logo uploaded yet.</p>
            @endif

            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Upload New Logo</label>
            <input type="file" name="logo_file" accept="image/*" class="w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#FAF7F2] file:text-[#3f0001] hover:file:bg-[#E8D5B5]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Or Logo URL</label>
            <input type="text" name="logo_url" value="{{ old('logo_url', $brand->logo) }}" placeholder="https://... or /uploads/..." class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Official Website</label>
            <input type="url" name="website" value="{{ old('website', $brand->website) }}" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Brand Description</label>
            <textarea name="description" rows="3" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">{{ old('description', $brand->description) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $brand->sort_order) }}" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-[#3f0001]">
            </div>
            <div class="space-y-2 pt-4">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ $brand->is_featured ? 'checked' : '' }} class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span class="text-xs font-semibold text-stone-700">Featured Brand</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer block">
                    <input type="checkbox" name="is_active" value="1" {{ $brand->is_active ? 'checked' : '' }} class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span class="text-xs font-semibold text-stone-700">Active</span>
                </label>
            </div>
        </div>

        <div class="pt-4 flex items-center gap-3">
            <button type="submit" class="bg-[#3f0001] text-[#E8D5B5] px-6 py-2.5 rounded-lg text-sm font-semibold hover:bg-[#2a0001] transition shadow">
                Save Changes
            </button>
            <a href="{{ route('admin.brands') }}" class="text-sm text-stone-500 hover:text-stone-800">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection


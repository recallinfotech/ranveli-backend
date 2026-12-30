@extends('admin.layout')

@section('title', 'Bulk Product Import')
@section('page_title', 'Bulk Import Products (CSV)')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Header & Template Download -->
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] uppercase tracking-widest text-[#3f0001] font-bold block mb-1">
                Product Management
            </span>
            <h3 class="text-xl font-serif font-bold text-stone-900">Bulk Import Products via CSV</h3>
            <p class="text-xs text-stone-500 mt-1">
                Excel / Google Sheets se CSV export karke ek saath multiple products, variants, prices, images, aur GST settings import karein.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('admin.products') }}"
               class="px-4 py-2.5 rounded-lg border border-stone-300 text-stone-700 text-xs font-semibold uppercase tracking-wider hover:bg-stone-50 transition">
                &larr; Back to Products
            </a>
            <a href="{{ route('admin.products.bulkTemplate') }}"
               class="bg-[#FAF7F2] border border-[#E8D5B5] text-[#3f0001] px-4 py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#E8D5B5] transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Download Sample CSV</span>
            </a>
        </div>
    </div>

    <!-- Import Results Summary (if just imported) -->
    @if(session('import_report'))
        @php $rep = session('import_report'); @endphp
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 space-y-4">
            <h4 class="font-serif font-bold text-stone-900 text-base">Import Summary</h4>
            <div class="grid grid-cols-3 gap-4 text-center">
                <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-lg">
                    <p class="text-2xl font-bold text-emerald-700">{{ $rep['created'] }}</p>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-emerald-800">Created</p>
                </div>
                <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg">
                    <p class="text-2xl font-bold text-amber-800">{{ $rep['updated'] }}</p>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-amber-900">Updated</p>
                </div>
                <div class="p-3 bg-rose-50 border border-rose-200 rounded-lg">
                    <p class="text-2xl font-bold text-rose-700">{{ count($rep['errors']) }}</p>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-rose-800">Errors / Skipped</p>
                </div>
            </div>

            @if(!empty($rep['errors']))
                <div class="bg-rose-50 border border-rose-200 rounded-lg p-4 text-xs text-rose-800 space-y-1 max-h-48 overflow-y-auto">
                    <p class="font-bold uppercase tracking-wider text-[11px] mb-1">Row Errors:</p>
                    @foreach($rep['errors'] as $err)
                        <p>&bull; {{ $err }}</p>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- Upload CSV Form -->
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6">
        <form action="{{ route('admin.products.bulkImport.process') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs uppercase font-bold tracking-wider text-stone-800 mb-2">
                    Select CSV File to Import *
                </label>
                <div class="border-2 border-dashed border-[#E8D5B5] bg-[#FAF7F2] rounded-xl p-6 text-center space-y-2">
                    <input type="file" name="csv_file" accept=".csv,text/csv,.txt" required
                           class="mx-auto block text-xs text-stone-600 file:mr-4 file:py-2.5 file:px-5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#3f0001] file:text-[#E8D5B5] hover:file:bg-[#2a0001] cursor-pointer">
                    <p class="text-[11px] text-stone-500">
                        Supported format: <strong>.csv</strong> (UTF-8). Max size: 10 MB.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-between flex-wrap gap-4 pt-2 border-t border-stone-100">
                <label class="flex items-center gap-2 text-xs text-stone-700 cursor-pointer">
                    <input type="checkbox" name="update_existing" value="1" checked class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span><strong>Update existing product if SKU matches</strong> (uncheck to skip existing SKUs)</span>
                </label>

                <button type="submit"
                        class="bg-[#3f0001] text-[#E8D5B5] px-7 py-3 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#2a0001] transition shadow cursor-pointer">
                    Start Bulk Import
                </button>
            </div>
        </form>
    </div>

    <!-- Column Reference Guide -->
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-[#FAF7F2] border-b border-stone-200 flex items-center justify-between">
            <h4 class="font-serif font-bold text-stone-900 text-base">CSV Columns Reference</h4>
            <span class="text-[11px] text-stone-500">
                Available Categories: <strong class="text-[#3f0001]">{{ $categories->pluck('name')->implode(', ') }}</strong>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 text-stone-600 uppercase text-[10px] tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="p-3">Column Header</th>
                        <th class="p-3">Required</th>
                        <th class="p-3">Format / Example</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    <tr><td class="p-3 font-mono font-semibold">name</td><td class="p-3 text-rose-700 font-semibold">Yes</td><td class="p-3">Chanderi Silk Festive Kurta</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">sku</td><td class="p-3">Optional</td><td class="p-3">RV-KRT-101 (auto-generated if blank; used for updates)</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">category</td><td class="p-3 text-rose-700 font-semibold">Yes</td><td class="p-3">Category name or slug (e.g. <code>Kurtas</code> or <code>sarees</code>)</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">subcategory</td><td class="p-3">Optional</td><td class="p-3">Sub-category name (e.g. <code>A-Line Kurtas</code>)</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">brand</td><td class="p-3">Optional</td><td class="p-3">Brand name (e.g. <code>RANVELI</code>)</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">mrp</td><td class="p-3 text-rose-700 font-semibold">Yes</td><td class="p-3">4999</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">selling_price</td><td class="p-3 text-rose-700 font-semibold">Yes</td><td class="p-3">3499</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">stock</td><td class="p-3">Optional</td><td class="p-3">20 (default 10; auto-summed if variants have stocks)</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">tax_included</td><td class="p-3">Optional</td><td class="p-3"><code>1</code> / <code>included</code> OR <code>0</code> / <code>excluded</code> (default 1)</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">gst_rate</td><td class="p-3">Optional</td><td class="p-3">5 (0, 3, 5, 12, 18, 28)</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">hsn_code</td><td class="p-3">Optional</td><td class="p-3">6204</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">sizes</td><td class="p-3">Optional</td><td class="p-3"><code>S,M,L,XL</code> OR with price/stock: <code>S:3499:5|M:3599:10|L:3699:5</code></td></tr>
                    <tr><td class="p-3 font-mono font-semibold">color / color_hex</td><td class="p-3">Optional</td><td class="p-3"><code>Emerald Green</code> / <code>#046307</code></td></tr>
                    <tr><td class="p-3 font-mono font-semibold">thumbnail_url</td><td class="p-3">Optional</td><td class="p-3">https://... or /uploads/products/...</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">gallery_urls</td><td class="p-3">Optional</td><td class="p-3">Multiple URLs separated by <code>|</code> (e.g. <code>https://...1.jpg|https://...2.jpg</code>)</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">fabric / pattern / fit / occasion / description</td><td class="p-3">Optional</td><td class="p-3">Product details text</td></tr>
                    <tr><td class="p-3 font-mono font-semibold">is_featured / is_new_arrival / is_trending / is_bestseller / is_active</td><td class="p-3">Optional</td><td class="p-3"><code>1</code> or <code>0</code> (or <code>yes</code>/<code>no</code>)</td></tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

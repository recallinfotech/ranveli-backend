@extends('admin.layout')

@section('title', 'Company & Storefront Settings')
@section('page_title', 'Brand Identity & Store Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between pb-4 border-b border-stone-200">
        <div>
            <h3 class="text-xl font-serif font-bold text-stone-900">Store & Company Settings</h3>
            <p class="text-xs text-stone-500">Logo, brand details, contact info, announcement bar, and social channels</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- 1. BRAND IDENTITY & LOGO -->
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 space-y-5">
            <div class="border-b border-stone-100 pb-3 flex items-center justify-between">
                <div>
                    <h4 class="font-serif font-bold text-stone-900 text-base">1. Brand Identity & Logo</h4>
                    <p class="text-xs text-stone-500">Website header logo, favicon, and brand name</p>
                </div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#C5A059] bg-[#FAF7F2] px-2.5 py-1 rounded border border-[#E8D5B5]">
                    Visual Brand
                </span>
            </div>

            <!-- Logo Upload & Current Preview -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-center">
                <div class="sm:col-span-1">
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-2">Current Logo</label>
                    <div class="w-full h-24 bg-[#FAF7F2] border border-stone-300 rounded-lg flex items-center justify-center p-3 overflow-hidden shadow-inner">
                        <img id="logoPreviewImg" src="{{ !empty($settings['brandLogo']) ? (Str::startsWith($settings['brandLogo'], ['http://', 'https://']) ? $settings['brandLogo'] : asset($settings['brandLogo'])) : '' }}" alt="Logo" class="max-h-full max-w-full object-contain {{ empty($settings['brandLogo']) ? 'hidden' : '' }}">
                        <div id="logoPlaceholder" class="text-center {{ !empty($settings['brandLogo']) ? 'hidden' : '' }}">
                            <span class="font-serif text-lg font-bold tracking-widest text-[#3f0001] uppercase">{{ $settings['brandName'] ?? 'RANVELI' }}</span>
                            <span class="block text-[8px] tracking-widest text-stone-400 uppercase">Text Wordmark</span>
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2 space-y-3">
                    <div>
                        <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1.5">Upload New Logo (PNG, SVG, WEBP)</label>
                        <input type="file" name="brandLogo_file" id="brandLogoFileInput" accept="image/*" onchange="previewLogo(this)"
                               class="w-full text-xs text-stone-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#3f0001] file:text-[#E8D5B5] hover:file:bg-[#2a0001] cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-stone-500 mb-1">— Or Direct Image URL —</label>
                        <input type="text" name="brandLogo_url" value="{{ $settings['brandLogo'] ?? '' }}" placeholder="https://... or /uploads/..."
                               class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-3 border-t border-stone-100">
                <!-- Brand Name -->
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Company / Brand Name *</label>
                    <input type="text" name="brandName" value="{{ old('brandName', $settings['brandName'] ?? 'RANVELI') }}" required
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-semibold focus:outline-none focus:border-[#3f0001]">
                </div>

                <!-- Tagline -->
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Brand Tagline / Slogan</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $settings['tagline'] ?? 'Premium Indian Ethnic Wear') }}"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>
            </div>
        </div>

        <!-- 2. ANNOUNCEMENT BAR (TOP HEADER) -->
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 space-y-4">
            <div class="border-b border-stone-100 pb-3 flex items-center justify-between">
                <div>
                    <h4 class="font-serif font-bold text-stone-900 text-base">2. Top Announcement Bar</h4>
                    <p class="text-xs text-stone-500">Notice bar displayed at the very top of the website</p>
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="announcementEnabled" value="1" {{ ($settings['announcementEnabled'] ?? '1') == '1' ? 'checked' : '' }} class="rounded text-[#3f0001] focus:ring-[#3f0001]">
                    <span class="text-xs font-semibold text-stone-700">Enable Bar</span>
                </label>
            </div>

            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Announcement Offer Text</label>
                <textarea name="announcementText" rows="2"
                          class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">{{ old('announcementText', $settings['announcementText'] ?? '✨ The Festive Edit is Live! Complimentary Luxury Box & Free Shipping over ₹999 | Use Code FESTIVE20 for 20% Off') }}</textarea>
            </div>

            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Announcement Link (Optional)</label>
                <input type="text" name="announcementLink" value="{{ old('announcementLink', $settings['announcementLink'] ?? '/shop') }}" placeholder="/shop"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-mono focus:outline-none focus:border-[#3f0001]">
            </div>
        </div>

        <!-- 3. COMPANY & CONTACT DETAILS -->
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 space-y-4">
            <div class="border-b border-stone-100 pb-3">
                <h4 class="font-serif font-bold text-stone-900 text-base">3. Customer Support & Contact Details</h4>
                <p class="text-xs text-stone-500">Contact information visible on the website footer, checkout, and emails</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Support Email -->
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Support Email</label>
                    <input type="email" name="supportEmail" value="{{ old('supportEmail', $settings['supportEmail'] ?? 'support@ranveli.in') }}"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>

                <!-- Support Phone -->
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Customer Phone / Hotline</label>
                    <input type="text" name="supportPhone" value="{{ old('supportPhone', $settings['supportPhone'] ?? '+91 98765 43210') }}"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>

                <!-- WhatsApp Number -->
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">WhatsApp Support Number</label>
                    <input type="text" name="whatsappNumber" value="{{ old('whatsappNumber', $settings['whatsappNumber'] ?? '+91 98765 43210') }}"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>

                <!-- Legal Company Name -->
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Registered Company Name</label>
                    <input type="text" name="companyName" value="{{ old('companyName', $settings['companyName'] ?? 'RANVELI CREATIONS PRIVATE LIMITED') }}"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>

                <!-- GST Number -->
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">GSTIN / Tax Registration Number</label>
                    <input type="text" name="gstNumber" maxlength="15" value="{{ old('gstNumber', $settings['gstNumber'] ?? '09AAQCR3415B1ZG') }}"
                           placeholder="e.g. 09AAQCR3415B1ZG"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-mono uppercase focus:outline-none focus:border-[#3f0001]">
                </div>

                <!-- Seller GST State & Code -->
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Seller Registered State (for CGST/SGST vs IGST)</label>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" name="gstState" value="{{ old('gstState', $settings['gstState'] ?? 'Uttar Pradesh') }}"
                               placeholder="Uttar Pradesh"
                               class="col-span-2 bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                        <input type="text" name="gstStateCode" maxlength="2" value="{{ old('gstStateCode', $settings['gstStateCode'] ?? '09') }}"
                               placeholder="09"
                               class="bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-mono text-center focus:outline-none focus:border-[#3f0001]">
                    </div>
                </div>

                <!-- Default GST Rate -->
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Default GST Rate (%) for New Products</label>
                    <select name="gstRate" class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                        @php $curGst = (float) old('gstRate', $settings['gstRate'] ?? 5); @endphp
                        @foreach([0 => '0% (Exempt)', 3 => '3%', 5 => '5%', 12 => '12%', 18 => '18%', 28 => '28%'] as $r => $lbl)
                            <option value="{{ $r }}" {{ abs($curGst - $r) < 0.01 ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Company Address -->
                <div class="md:col-span-2">
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Registered Company Address</label>
                    <input type="text" name="companyAddress" value="{{ old('companyAddress', $settings['companyAddress'] ?? 'Floor No.: GROUND FLOOR KH NO 1624 R. K PURAM, Ghaziabad, Uttar Pradesh - 201013') }}"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>
            </div>
        </div>

        <!-- 4. SOCIAL MEDIA CHANNELS -->
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 space-y-4">
            <div class="border-b border-stone-100 pb-3">
                <h4 class="font-serif font-bold text-stone-900 text-base">4. Social Media Channels</h4>
                <p class="text-xs text-stone-500">Official profile URLs linked in the website footer</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Instagram URL</label>
                    <input type="url" name="instagramUrl" value="{{ old('instagramUrl', $settings['instagramUrl'] ?? 'https://instagram.com/ranveli.in') }}" placeholder="https://instagram.com/..."
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>

                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Facebook URL</label>
                    <input type="url" name="facebookUrl" value="{{ old('facebookUrl', $settings['facebookUrl'] ?? 'https://facebook.com/ranveli.in') }}" placeholder="https://facebook.com/..."
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>

                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Pinterest URL</label>
                    <input type="url" name="pinterestUrl" value="{{ old('pinterestUrl', $settings['pinterestUrl'] ?? 'https://pinterest.com/ranveli') }}" placeholder="https://pinterest.com/..."
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>

                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">YouTube Channel URL</label>
                    <input type="url" name="youtubeUrl" value="{{ old('youtubeUrl', $settings['youtubeUrl'] ?? 'https://youtube.com/@ranveli') }}" placeholder="https://youtube.com/@..."
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>
            </div>
        </div>

        <!-- 5. SHIPPING & COMMERCE POLICY -->
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 space-y-4">
            <div class="border-b border-stone-100 pb-3">
                <h4 class="font-serif font-bold text-stone-900 text-base">5. Shipping & Checkout Rules</h4>
                <p class="text-xs text-stone-500">Cart thresholds and default courier delivery rates</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Free Shipping Min Order (₹)</label>
                    <input type="number" name="freeShippingThreshold" value="{{ old('freeShippingThreshold', $settings['freeShippingThreshold'] ?? 999) }}"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>

                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-700 mb-1">Standard Shipping Fee (₹)</label>
                    <input type="number" name="defaultShippingFee" value="{{ old('defaultShippingFee', $settings['defaultShippingFee'] ?? 150) }}"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-[#3f0001]">
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-4 flex justify-end">
            <button type="submit" class="bg-[#3f0001] text-[#E8D5B5] px-8 py-3 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#2a0001] transition shadow-lg">
                Save All Company & Store Settings
            </button>
        </div>
    </form>

</div>

<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById('logoPreviewImg');
            const placeholder = document.getElementById('logoPlaceholder');
            if (previewImg) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
            }
            if (placeholder) {
                placeholder.classList.add('hidden');
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection

@php
    $selectedTaxIncluded = old('tax_included', isset($product) ? ($product->tax_included ? '1' : '0') : '1');
    $selectedGstRate = (float) old('gst_rate', isset($product) && $product->gst_rate !== null ? $product->gst_rate : (\App\Models\Setting::get('gstRate', 5)));
    $selectedHsn = old('hsn_code', isset($product) && !empty($product->hsn_code) ? $product->hsn_code : '6204');
    $storeGstin = \App\Models\Setting::get('gstNumber', '09AAQCR3415B1ZG');
@endphp

<!-- GST & Tax Configuration -->
<div class="md:col-span-2 bg-[#FAF7F2] border border-[#E8D5B5] rounded-xl p-4 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E8D5B5]/80 pb-2.5">
        <div>
            <h4 class="text-xs uppercase tracking-wider font-bold text-[#3f0001]">
                GST &amp; Tax System
            </h4>
            <p class="text-[11px] text-stone-600 mt-0.5">
                Choose karein ki Selling Price me GST pehle se <strong>Include</strong> hai ya Checkout par <strong>Exclude (Extra)</strong> add hoga.
            </p>
        </div>
        @if(!empty($storeGstin))
            <span class="text-[10px] font-mono font-bold bg-white border border-[#E8D5B5] text-[#3f0001] px-2.5 py-1 rounded">
                Store GSTIN: {{ $storeGstin }}
            </span>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
        <!-- Tax Type (Include vs Exclude) -->
        <div class="md:col-span-3">
            <label class="block text-[11px] uppercase font-semibold tracking-wider text-stone-700 mb-2">
                Tax Pricing Mode *
            </label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="flex items-start gap-2.5 p-3 bg-white border rounded-lg cursor-pointer hover:border-[#3f0001] transition {{ $selectedTaxIncluded == '1' ? 'border-[#3f0001] ring-1 ring-[#3f0001]' : 'border-stone-300' }}">
                    <input type="radio" name="tax_included" value="1" {{ $selectedTaxIncluded == '1' ? 'checked' : '' }}
                           class="mt-0.5 text-[#3f0001] focus:ring-[#3f0001]">
                    <div>
                        <span class="block text-xs font-bold text-stone-900">Tax Included (Inclusive of GST)</span>
                        <span class="block text-[11px] text-stone-500 mt-0.5">
                            Price me GST already shaamil hai (e.g. ₹1,000 par koi extra tax nahi judega).
                        </span>
                    </div>
                </label>

                <label class="flex items-start gap-2.5 p-3 bg-white border rounded-lg cursor-pointer hover:border-[#3f0001] transition {{ $selectedTaxIncluded == '0' ? 'border-[#3f0001] ring-1 ring-[#3f0001]' : 'border-stone-300' }}">
                    <input type="radio" name="tax_included" value="0" {{ $selectedTaxIncluded == '0' ? 'checked' : '' }}
                           class="mt-0.5 text-[#3f0001] focus:ring-[#3f0001]">
                    <div>
                        <span class="block text-xs font-bold text-stone-900">Tax Excluded (GST Extra at Checkout)</span>
                        <span class="block text-[11px] text-stone-500 mt-0.5">
                            Selling Price + GST alag se Cart &amp; Checkout par add hoga (e.g. ₹1,000 + 5% = ₹1,050).
                        </span>
                    </div>
                </label>
            </div>
        </div>

        <!-- GST Rate -->
        <div>
            <label class="block text-[11px] uppercase font-semibold tracking-wider text-stone-700 mb-1">GST Tax Rate (%)</label>
            <select name="gst_rate" class="w-full bg-white border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#3f0001]">
                @foreach([0 => '0% (Exempt / Nil)', 3 => '3% (Gold / Silver Jewellery)', 5 => '5% (Apparel / Ethnic Wear)', 12 => '12% (Standard Apparel > ₹1000)', 18 => '18% (Accessories / Imitation Jewellery)', 28 => '28% (Luxury)'] as $rateVal => $rateLabel)
                    <option value="{{ $rateVal }}" {{ abs($selectedGstRate - $rateVal) < 0.01 ? 'selected' : '' }}>
                        {{ $rateLabel }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- HSN Code -->
        <div>
            <label class="block text-[11px] uppercase font-semibold tracking-wider text-stone-700 mb-1">HSN / SAC Code</label>
            <input type="text" name="hsn_code" value="{{ $selectedHsn }}" placeholder="e.g. 6204"
                   class="w-full bg-white border border-stone-300 rounded-lg px-3 py-2 text-sm font-mono focus:outline-none focus:border-[#3f0001]">
            <p class="text-[10px] text-stone-400 mt-1">Apparel: 6204 / 6206 · Jewellery: 7117</p>
        </div>
    </div>
</div>

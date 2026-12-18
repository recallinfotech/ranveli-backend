@php
    $initialVariants = old('variants', isset($existingVariants) ? $existingVariants->map(fn($v) => [
        'id' => $v->id,
        'size' => $v->size,
        'color' => $v->color,
        'color_hex' => $v->color_hex ?: '#800020',
        'image' => $v->image,
        'price' => $v->price,
        'stock' => $v->stock,
        'sku' => $v->sku,
    ])->values()->toArray() : []);
@endphp

<div class="md:col-span-2 pt-4 border-t border-stone-200 space-y-3">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h4 class="text-xs uppercase tracking-wider font-semibold text-stone-800">
                Product Variants (Size, Color, Price &amp; Variant Image)
            </h4>
            <p class="text-[11px] text-stone-500 mt-0.5">
                Har Size aur Color ke liye alag Price (₹), Stock, aur Variant Photo upload karein. Website par Size ya Color select karne par matching Color, Price aur Image automatically switch hogi.
            </p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" id="btn_quick_sizes"
                    class="px-3 py-1.5 bg-[#FAF7F2] hover:bg-[#E8D5B5] border border-[#E8D5B5] text-[#3f0001] rounded-lg text-[11px] font-semibold transition cursor-pointer">
                + Quick Add (S, M, L, XL)
            </button>
            <button type="button" id="btn_add_variant"
                    class="px-3 py-1.5 bg-[#3f0001] hover:bg-[#2a0001] text-[#E8D5B5] rounded-lg text-[11px] font-semibold transition cursor-pointer">
                + Add Variant
            </button>
        </div>
    </div>

    <datalist id="variant-size-options">
        <option value="XS">
        <option value="S">
        <option value="M">
        <option value="L">
        <option value="XL">
        <option value="XXL">
        <option value="3XL">
        <option value="Free Size">
        <option value="Unstitched">
    </datalist>

    <div class="overflow-x-auto bg-stone-50 border border-stone-200 rounded-xl">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#FAF7F2] text-stone-700 text-[10px] uppercase tracking-wider border-b border-stone-200">
                <tr>
                    <th class="p-2.5">Size *</th>
                    <th class="p-2.5">Color Name *</th>
                    <th class="p-2.5">Color</th>
                    <th class="p-2.5">Variant Image</th>
                    <th class="p-2.5">Price (₹) *</th>
                    <th class="p-2.5">Stock *</th>
                    <th class="p-2.5">SKU</th>
                    <th class="p-2.5 text-center">Remove</th>
                </tr>
            </thead>
            <tbody id="variants_tbody" class="divide-y divide-stone-200 bg-white">
                @foreach($initialVariants as $idx => $var)
                    <tr class="variant-row">
                        <td class="p-2">
                            @if(!empty($var['id']))
                                <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ $var['id'] }}">
                            @endif
                            <input type="text" list="variant-size-options" name="variants[{{ $idx }}][size]"
                                   value="{{ $var['size'] ?? '' }}" required placeholder="e.g. M"
                                   class="w-20 bg-[#FAF7F2] border border-stone-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#3f0001]">
                        </td>
                        <td class="p-2">
                            <input type="text" name="variants[{{ $idx }}][color]"
                                   value="{{ $var['color'] ?? '' }}" required placeholder="e.g. Emerald Green"
                                   class="variant-color-name w-32 bg-[#FAF7F2] border border-stone-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#3f0001]">
                        </td>
                        <td class="p-2">
                            <input type="color" name="variants[{{ $idx }}][color_hex]"
                                   value="{{ $var['color_hex'] ?? '#800020' }}"
                                   class="variant-color-picker w-9 h-8 p-0.5 bg-white border border-stone-300 rounded cursor-pointer">
                        </td>
                        <td class="p-2">
                            <div class="flex items-center gap-2">
                                <img src="{{ $var['image'] ?? '' }}" alt=""
                                     class="variant-img-preview w-9 h-11 object-cover rounded border border-stone-300 bg-stone-100 shrink-0 {{ empty($var['image']) ? 'hidden' : '' }}">
                                <div class="space-y-1">
                                    <input type="file" name="variants[{{ $idx }}][image_file]" accept="image/*"
                                           class="variant-img-input w-40 text-[10px] text-stone-500 file:mr-1.5 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-[#FAF7F2] file:text-[#3f0001] hover:file:bg-[#E8D5B5]">
                                    @if(!empty($var['image']))
                                        <label class="inline-flex items-center gap-1 text-[10px] text-rose-700 cursor-pointer">
                                            <input type="checkbox" name="variants[{{ $idx }}][remove_image]" value="1" class="rounded text-rose-600">
                                            <span>Clear image</span>
                                        </label>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="p-2">
                            <input type="number" step="0.01" min="0" name="variants[{{ $idx }}][price]"
                                   value="{{ $var['price'] ?? '' }}" required placeholder="3499"
                                   class="w-24 bg-[#FAF7F2] border border-stone-300 rounded px-2 py-1.5 text-xs font-semibold focus:outline-none focus:border-[#3f0001]">
                        </td>
                        <td class="p-2">
                            <input type="number" min="0" name="variants[{{ $idx }}][stock]"
                                   value="{{ $var['stock'] ?? 5 }}" required placeholder="10"
                                   class="w-16 bg-[#FAF7F2] border border-stone-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#3f0001]">
                        </td>
                        <td class="p-2">
                            <input type="text" name="variants[{{ $idx }}][sku]"
                                   value="{{ $var['sku'] ?? '' }}" placeholder="Auto"
                                   class="w-24 bg-[#FAF7F2] border border-stone-300 rounded px-2 py-1.5 text-xs font-mono focus:outline-none focus:border-[#3f0001]">
                        </td>
                        <td class="p-2 text-center">
                            <button type="button" onclick="this.closest('tr').remove(); updateEmptyVariantMsg();"
                                    class="px-2 py-1 text-rose-600 hover:bg-rose-50 rounded font-bold text-sm cursor-pointer" title="Remove variant">
                                &times;
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div id="variants_empty_msg" class="p-4 text-center text-[11px] text-stone-400 {{ count($initialVariants) > 0 ? 'hidden' : '' }}">
            No custom variants added yet. Click <strong>"+ Add Variant"</strong> or <strong>"+ Quick Add (S, M, L, XL)"</strong> above.
        </div>
    </div>
</div>

<script>
    let variantRowIdx = {{ count($initialVariants) }};

    const NAMED_PALETTE = [
        ['Black', [20, 20, 20]],
        ['White', [248, 248, 248]],
        ['Ivory', [245, 240, 225]],
        ['Grey', [128, 128, 128]],
        ['Maroon', [128, 0, 32]],
        ['Red', [200, 30, 30]],
        ['Coral', [240, 100, 80]],
        ['Pink', [235, 130, 165]],
        ['Rose Gold', [183, 110, 121]],
        ['Magenta', [190, 25, 110]],
        ['Orange', [235, 120, 30]],
        ['Mustard', [210, 165, 35]],
        ['Yellow', [245, 210, 50]],
        ['Gold', [197, 160, 89]],
        ['Emerald Green', [4, 99, 7]],
        ['Green', [20, 135, 45]],
        ['Olive', [105, 120, 45]],
        ['Mint', [145, 215, 180]],
        ['Teal', [0, 128, 128]],
        ['Sky Blue', [85, 175, 235]],
        ['Royal Blue', [25, 85, 210]],
        ['Navy Blue', [15, 35, 95]],
        ['Purple', [115, 40, 155]],
        ['Lavender', [180, 150, 215]],
        ['Brown', [120, 70, 35]],
        ['Beige', [215, 195, 165]]
    ];

    function nearestColorName(hex) {
        if (!hex || !hex.startsWith('#') || hex.length < 7) return 'Custom Color';
        const r = parseInt(hex.slice(1, 3), 16);
        const g = parseInt(hex.slice(3, 5), 16);
        const b = parseInt(hex.slice(5, 7), 16);
        let bestName = 'Custom Color';
        let bestDist = Infinity;
        for (const [name, [cr, cg, cb]] of NAMED_PALETTE) {
            const dist = (r - cr) ** 2 + (g - cg) ** 2 + (b - cb) ** 2;
            if (dist < bestDist) {
                bestDist = dist;
                bestName = name;
            }
        }
        return bestName;
    }

    const AUTO_COLOR_SET = new Set([
        '', 'royal classic', 'standard', 'new color', 'custom color',
        ...NAMED_PALETTE.map(([n]) => n.toLowerCase())
    ]);

    function bindVariantRowEvents(row) {
        const picker = row.querySelector('.variant-color-picker');
        const nameInput = row.querySelector('.variant-color-name');
        if (picker && nameInput) {
            picker.addEventListener('input', function () {
                const cur = nameInput.value.trim().toLowerCase();
                if (AUTO_COLOR_SET.has(cur) || nameInput.dataset.autoColor === '1') {
                    nameInput.value = nearestColorName(this.value);
                    nameInput.dataset.autoColor = '1';
                }
            });
            nameInput.addEventListener('input', function () {
                nameInput.dataset.autoColor = '0';
            });
        }

        const fileInput = row.querySelector('.variant-img-input');
        const previewImg = row.querySelector('.variant-img-preview');
        if (fileInput && previewImg) {
            fileInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (file) {
                    previewImg.src = URL.createObjectURL(file);
                    previewImg.classList.remove('hidden');
                }
            });
        }
    }

    function updateEmptyVariantMsg() {
        const tbody = document.getElementById('variants_tbody');
        const emptyMsg = document.getElementById('variants_empty_msg');
        if (!tbody || !emptyMsg) return;
        if (tbody.querySelectorAll('tr.variant-row').length === 0) {
            emptyMsg.classList.remove('hidden');
        } else {
            emptyMsg.classList.add('hidden');
        }
    }

    function getDefaultSellingPrice() {
        const sp = document.querySelector('input[name="selling_price"]');
        return sp && sp.value ? sp.value : '3499';
    }

    function addVariantRow(size = '', color = 'Maroon', colorHex = '#800020', price = '', stock = 5, sku = '') {
        const tbody = document.getElementById('variants_tbody');
        if (!tbody) return;
        const idx = variantRowIdx++;
        const resolvedPrice = price !== '' ? price : getDefaultSellingPrice();

        const tr = document.createElement('tr');
        tr.className = 'variant-row';
        tr.innerHTML = `
            <td class="p-2">
                <input type="text" list="variant-size-options" name="variants[${idx}][size]" value="${size}" required placeholder="e.g. M"
                       class="w-20 bg-[#FAF7F2] border border-stone-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#3f0001]">
            </td>
            <td class="p-2">
                <input type="text" name="variants[${idx}][color]" value="${color}" required placeholder="e.g. Maroon"
                       class="variant-color-name w-32 bg-[#FAF7F2] border border-stone-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#3f0001]">
            </td>
            <td class="p-2">
                <input type="color" name="variants[${idx}][color_hex]" value="${colorHex}"
                       class="variant-color-picker w-9 h-8 p-0.5 bg-white border border-stone-300 rounded cursor-pointer">
            </td>
            <td class="p-2">
                <div class="flex items-center gap-2">
                    <img src="" alt="" class="variant-img-preview w-9 h-11 object-cover rounded border border-stone-300 bg-stone-100 shrink-0 hidden">
                    <input type="file" name="variants[${idx}][image_file]" accept="image/*"
                           class="variant-img-input w-40 text-[10px] text-stone-500 file:mr-1.5 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-[#FAF7F2] file:text-[#3f0001] hover:file:bg-[#E8D5B5]">
                </div>
            </td>
            <td class="p-2">
                <input type="number" step="0.01" min="0" name="variants[${idx}][price]" value="${resolvedPrice}" required placeholder="3499"
                       class="w-24 bg-[#FAF7F2] border border-stone-300 rounded px-2 py-1.5 text-xs font-semibold focus:outline-none focus:border-[#3f0001]">
            </td>
            <td class="p-2">
                <input type="number" min="0" name="variants[${idx}][stock]" value="${stock}" required placeholder="5"
                       class="w-16 bg-[#FAF7F2] border border-stone-300 rounded px-2 py-1.5 text-xs focus:outline-none focus:border-[#3f0001]">
            </td>
            <td class="p-2">
                <input type="text" name="variants[${idx}][sku]" value="${sku}" placeholder="Auto"
                       class="w-24 bg-[#FAF7F2] border border-stone-300 rounded px-2 py-1.5 text-xs font-mono focus:outline-none focus:border-[#3f0001]">
            </td>
            <td class="p-2 text-center">
                <button type="button" onclick="this.closest('tr').remove(); updateEmptyVariantMsg();"
                        class="px-2 py-1 text-rose-600 hover:bg-rose-50 rounded font-bold text-sm cursor-pointer" title="Remove variant">
                    &times;
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        bindVariantRowEvents(tr);
        updateEmptyVariantMsg();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('#variants_tbody tr.variant-row').forEach(bindVariantRowEvents);

        const addBtn = document.getElementById('btn_add_variant');
        const quickBtn = document.getElementById('btn_quick_sizes');

        if (addBtn) {
            addBtn.addEventListener('click', function () {
                addVariantRow('M', 'Maroon', '#800020', getDefaultSellingPrice(), 5, '');
            });
        }
        if (quickBtn) {
            quickBtn.addEventListener('click', function () {
                const defaultPrice = getDefaultSellingPrice();
                ['S', 'M', 'L', 'XL'].forEach(sz => {
                    addVariantRow(sz, 'Maroon', '#800020', defaultPrice, 5, '');
                });
            });
        }
    });
</script>

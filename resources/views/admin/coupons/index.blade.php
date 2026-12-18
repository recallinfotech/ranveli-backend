@extends('admin.layout')

@section('title', 'Coupons & Promo Codes')
@section('page_title', 'Coupons & Promo Codes')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Left: Coupon List (2 Cols) -->
    <div class="lg:col-span-2 bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-stone-200">
            <h3 class="font-serif font-bold text-stone-900 text-lg">Active Coupons</h3>
            <p class="text-xs text-stone-500">Promotions redeemable at checkout</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="p-4">Code</th>
                        <th class="p-4">Benefit</th>
                        <th class="p-4">Min Spend</th>
                        <th class="p-4">Used</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($coupons as $coupon)
                        <tr class="hover:bg-stone-50">
                            <td class="p-4 font-mono font-bold text-xs text-[#3f0001]">
                                <span class="bg-[#FAF7F2] px-2.5 py-1 rounded border border-[#E8D5B5]">{{ $coupon->code }}</span>
                            </td>
                            <td class="p-4 text-xs font-semibold text-stone-900">
                                @if($coupon->discount_type === 'percentage')
                                    {{ $coupon->discount_value }}% Off (Max ₹{{ $coupon->max_discount ?? 'Unlimited' }})
                                @elseif($coupon->discount_type === 'fixed')
                                    Flat ₹{{ $coupon->discount_value }} Off
                                @else
                                    Free Luxury Shipping
                                @endif
                            </td>
                            <td class="p-4 text-xs text-stone-600">
                                ₹{{ number_format($coupon->min_order_value) }}
                            </td>
                            <td class="p-4 text-xs font-semibold text-stone-700">
                                {{ $coupon->usage_count }} times
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Delete this coupon?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-semibold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-stone-400">No promo codes active.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right: Create Coupon Form (1 Col) -->
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-5 space-y-4">
        <h3 class="font-serif font-bold text-stone-900 text-lg border-b border-stone-100 pb-3">Create Promo Code</h3>

        <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-600 mb-1">Coupon Code *</label>
                <input type="text" name="code" placeholder="e.g. DIWALI30" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs uppercase font-mono font-bold focus:outline-none focus:border-[#3f0001]">
            </div>

            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-600 mb-1">Discount Type *</label>
                <select name="discount_type" required class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs">
                    <option value="percentage">Percentage (%) Off</option>
                    <option value="fixed">Fixed Amount (₹) Off</option>
                    <option value="free_shipping">Free Shipping</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-600 mb-1">Value *</label>
                    <input type="number" step="0.01" name="discount_value" placeholder="20" required
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs uppercase font-semibold tracking-wider text-stone-600 mb-1">Max Cap (₹)</label>
                    <input type="number" step="0.01" name="max_discount" placeholder="1000"
                           class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-600 mb-1">Min Spend Required (₹) *</label>
                <input type="number" step="0.01" name="min_order_value" value="999" required
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>

            <div>
                <label class="block text-xs uppercase font-semibold tracking-wider text-stone-600 mb-1">Description / Tagline</label>
                <input type="text" name="description" placeholder="Diwali Special 20% off above ₹999"
                       class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs">
            </div>

            <button type="submit" class="w-full bg-[#3f0001] text-[#E8D5B5] py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#2a0001] transition shadow">
                Publish Coupon
            </button>
        </form>
    </div>

</div>
@endsection


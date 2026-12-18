@extends('admin.layout')

@section('title', 'Order #' . $order->order_number)
@section('page_title', 'Order Fulfillment Console')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-serif font-bold text-stone-900">Order: {{ $order->order_number }}</h3>
            <p class="text-xs text-stone-500">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#3f0001] text-[#E8D5B5] hover:bg-[#2a0001] text-xs font-semibold rounded shadow transition">
                <span>🖨️</span>
                <span>Print GST Tax Invoice</span>
            </a>
            <a href="{{ route('admin.orders') }}" class="text-xs text-stone-500 hover:text-stone-900 font-medium">← Back to Orders</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Items & Financials (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Order Items -->
            <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-5">
                <h4 class="font-serif font-bold text-stone-900 text-base mb-4">Curated Ensembles</h4>
                <div class="divide-y divide-stone-100">
                    @foreach($order->items as $item)
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                @if($item->image)
                                    <img src="{{ $item->image }}" class="w-12 h-14 object-cover rounded border border-stone-200">
                                @endif
                                <div>
                                    <p class="font-medium text-xs text-stone-900">{{ $item->product_name }}</p>
                                    <p class="text-[11px] text-stone-400">Size: {{ $item->size }} | Color: {{ $item->color }} | Qty: {{ $item->quantity }}</p>
                                </div>
                            </div>
                            <span class="font-semibold text-sm text-stone-900">₹{{ number_format($item->total_price, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Financial Summary -->
                <div class="border-t border-stone-200 mt-4 pt-4 space-y-2 text-xs">
                    <div class="flex justify-between text-stone-500">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-emerald-600 font-medium">
                            <span>Coupon Discount ({{ $order->coupon_code }})</span>
                            <span>-₹{{ number_format($order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-stone-500">
                        <span>White-Glove Shipping</span>
                        <span>{{ $order->shipping_fee > 0 ? '₹' . number_format($order->shipping_fee, 2) : 'Complimentary' }}</span>
                    </div>
                    <div class="flex justify-between text-stone-500">
                        <span>GST (5%)</span>
                        <span>₹{{ number_format($order->tax_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-stone-900 pt-2 border-t border-stone-200 font-serif">
                        <span>Total Paid</span>
                        <span>₹{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Customer & Delivery Address -->
            <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-5">
                <h4 class="font-serif font-bold text-stone-900 text-base mb-3">Shipping & Customer Address</h4>
                <div class="text-xs text-stone-600 space-y-1">
                    <p class="font-bold text-stone-900 text-sm">{{ $order->customer_name }}</p>
                    <p>{{ $order->shipping_address['addressLine1'] ?? '' }}</p>
                    @if(!empty($order->shipping_address['addressLine2']))
                        <p>{{ $order->shipping_address['addressLine2'] }}</p>
                    @endif
                    <p>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} - {{ $order->shipping_address['pincode'] ?? '' }}</p>
                    <p class="pt-2"><strong>Mobile:</strong> {{ $order->customer_mobile }}</p>
                    <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                </div>
            </div>

        </div>

        <!-- Right: Status & Tracking Controller (1 Col) -->
        <div class="space-y-6">

            <!-- Status Form -->
            <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-5">
                <h4 class="font-serif font-bold text-stone-900 text-base mb-4">Fulfillment Action</h4>

                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs uppercase font-semibold tracking-wider text-stone-600 mb-1">Order Status</label>
                        <select name="order_status" class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-medium focus:outline-none focus:border-[#3f0001]">
                            @foreach(['Pending', 'Confirmed', 'Processing', 'Packed', 'Shipped', 'Out for Delivery', 'Delivered', 'Cancelled', 'Returned'] as $st)
                                <option value="{{ $st }}" {{ $order->order_status === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-semibold tracking-wider text-stone-600 mb-1">Courier Partner</label>
                        <input type="text" name="courier_name" value="{{ $order->courier_name ?? 'Blue Dart Express' }}"
                               class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-semibold tracking-wider text-stone-600 mb-1">Airway Bill / Tracking #</label>
                        <input type="text" name="tracking_number" value="{{ $order->tracking_number }}"
                               class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs font-mono">
                    </div>

                    <div>
                        <label class="block text-xs uppercase font-semibold tracking-wider text-stone-600 mb-1">Internal Store Note</label>
                        <input type="text" name="note" placeholder="Dispatched via express air..."
                               class="w-full bg-[#FAF7F2] border border-stone-300 rounded-lg px-3 py-2 text-xs">
                    </div>

                    <button type="submit" class="w-full bg-[#3f0001] text-[#E8D5B5] py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#2a0001] transition shadow">
                        Update Fulfillment
                    </button>
                </form>
            </div>

            <!-- Tracking Timeline -->
            <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-5">
                <h4 class="font-serif font-bold text-stone-900 text-base mb-3">Audit Timeline</h4>
                <div class="space-y-3 text-xs">
                    @if(is_array($order->status_history))
                        @foreach($order->status_history as $hist)
                            <div class="border-l-2 border-[#C5A059] pl-3 py-1">
                                <p class="font-semibold text-stone-900">{{ $hist['status'] ?? 'Update' }}</p>
                                <p class="text-[11px] text-stone-400">{{ $hist['timestamp'] ?? '' }}</p>
                                @if(!empty($hist['note']))
                                    <p class="text-stone-600 italic mt-0.5">{{ $hist['note'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <p class="text-stone-400">Order logged.</p>
                    @endif
                </div>
            </div>

        </div>

    </div>

</div>
@endsection


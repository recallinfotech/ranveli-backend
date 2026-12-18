@extends('admin.layout')

@section('title', 'Orders')
@section('page_title', 'Orders & Fulfillment')

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="p-4">Order #</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Customer Details</th>
                        <th class="p-4">Items</th>
                        <th class="p-4">Amount</th>
                        <th class="p-4">Payment</th>
                        <th class="p-4">Order Status</th>
                        <th class="p-4 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-stone-50">
                            <td class="p-4 font-mono font-bold text-xs text-[#3f0001]">
                                <a href="{{ route('admin.orders.show', $order->id) }}">{{ $order->order_number }}</a>
                            </td>
                            <td class="p-4 text-xs text-stone-500">
                                {{ $order->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td class="p-4">
                                <p class="font-medium text-stone-900">{{ $order->customer_name }}</p>
                                <p class="text-xs text-stone-400">{{ $order->customer_mobile }}</p>
                            </td>
                            <td class="p-4 text-xs text-stone-600">
                                {{ $order->items->sum('quantity') }} piece(s)
                            </td>
                            <td class="p-4 font-semibold text-stone-900">
                                ₹{{ number_format($order->total_amount, 2) }}
                            </td>
                            <td class="p-4">
                                <span class="text-xs font-medium px-2 py-0.5 rounded {{ $order->payment_status === 'Paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $order->payment_method }} ({{ $order->payment_status }})
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="inline-block px-2.5 py-1 text-xs rounded-full font-medium
                                    @if($order->order_status === 'Delivered') bg-emerald-100 text-emerald-800
                                    @elseif($order->order_status === 'Shipped') bg-blue-100 text-blue-800
                                    @elseif($order->order_status === 'Cancelled') bg-rose-100 text-rose-800
                                    @else bg-amber-100 text-amber-800 @endif">
                                    {{ $order->order_status }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs bg-[#FAF7F2] border border-[#E8D5B5] text-[#3f0001] font-semibold px-3 py-1.5 rounded hover:bg-[#3f0001] hover:text-[#E8D5B5] transition">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-stone-400">No orders logged yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection


@extends('admin.layout')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
<div class="space-y-6">

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Revenue -->
        <div class="bg-white p-5 rounded-xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs uppercase font-medium tracking-wider text-stone-500">Gross Sales</p>
                <h3 class="text-2xl font-serif font-bold text-stone-900 mt-1">₹{{ number_format($totalSales, 2) }}</h3>
                <span class="text-[11px] text-emerald-600 font-medium">↑ 18.4% this month</span>
            </div>
            <div class="w-12 h-12 rounded-full bg-[#FAF7F2] border border-[#E8D5B5] flex items-center justify-center text-[#3f0001]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- Orders -->
        <div class="bg-white p-5 rounded-xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs uppercase font-medium tracking-wider text-stone-500">Total Orders</p>
                <h3 class="text-2xl font-serif font-bold text-stone-900 mt-1">{{ $totalOrders }}</h3>
                <span class="text-[11px] text-amber-600 font-medium">{{ $pendingOrders }} pending dispatch</span>
            </div>
            <div class="w-12 h-12 rounded-full bg-[#FAF7F2] border border-[#E8D5B5] flex items-center justify-center text-[#3f0001]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
        </div>

        <!-- Customers -->
        <div class="bg-white p-5 rounded-xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs uppercase font-medium tracking-wider text-stone-500">Total Customers</p>
                <h3 class="text-2xl font-serif font-bold text-stone-900 mt-1">{{ $totalCustomers }}</h3>
                <span class="text-[11px] text-emerald-600 font-medium">Registered buyers</span>
            </div>
            <div class="w-12 h-12 rounded-full bg-[#FAF7F2] border border-[#E8D5B5] flex items-center justify-center text-[#3f0001]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>

        <!-- Catalog Products -->
        <div class="bg-white p-5 rounded-xl border border-stone-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs uppercase font-medium tracking-wider text-stone-500">Active Products</p>
                <h3 class="text-2xl font-serif font-bold text-stone-900 mt-1">{{ $totalProducts }}</h3>
                <span class="text-[11px] {{ $lowStockProducts->count() > 0 ? 'text-rose-600' : 'text-emerald-600' }} font-medium">
                    {{ $lowStockProducts->count() }} low in stock
                </span>
            </div>
            <div class="w-12 h-12 rounded-full bg-[#FAF7F2] border border-[#E8D5B5] flex items-center justify-center text-[#3f0001]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
        </div>
    </div>

    <!-- Main Section: Recent Orders & Stock Watch -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Recent Orders (2 Cols) -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-stone-200 flex items-center justify-between">
                <div>
                    <h3 class="font-serif font-bold text-stone-900 text-lg">Recent Orders</h3>
                    <p class="text-xs text-stone-500">Latest customer orders</p>
                </div>
                <a href="{{ route('admin.orders') }}" class="text-xs text-[#3f0001] font-semibold hover:underline">View All Orders →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                        <tr>
                            <th class="p-4">Order #</th>
                            <th class="p-4">Customer</th>
                            <th class="p-4">Amount</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-stone-50">
                                <td class="p-4 font-mono text-xs font-semibold text-[#3f0001]">
                                    <a href="{{ route('admin.orders.show', $order->id) }}">{{ $order->order_number }}</a>
                                </td>
                                <td class="p-4">
                                    <p class="font-medium text-stone-800">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-stone-400">{{ $order->customer_email }}</p>
                                </td>
                                <td class="p-4 font-semibold text-stone-900">
                                    ₹{{ number_format($order->total_amount, 2) }}
                                </td>
                                <td class="p-4">
                                    <span class="inline-block px-2.5 py-1 text-xs rounded-full font-medium
                                        @if($order->order_status === 'Delivered') bg-emerald-100 text-emerald-800
                                        @elseif($order->order_status === 'Confirmed' || $order->order_status === 'Shipped') bg-blue-100 text-blue-800
                                        @elseif($order->order_status === 'Cancelled') bg-rose-100 text-rose-800
                                        @else bg-amber-100 text-amber-800 @endif">
                                        {{ $order->order_status }}
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs font-semibold text-[#3f0001] hover:underline">
                                        Inspect
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-stone-400">No orders recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory Alert (1 Col) -->
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="font-serif font-bold text-stone-900 text-lg">Inventory Watch</h3>
                <span class="text-xs bg-rose-50 text-rose-700 px-2.5 py-1 rounded-full font-semibold border border-rose-200">
                    {{ $lowStockProducts->count() }} Alert{{ $lowStockProducts->count() === 1 ? '' : 's' }}
                </span>
            </div>

            <div class="space-y-3">
                @forelse($lowStockProducts as $prod)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-stone-50 border border-stone-200">
                        <div class="min-w-0 pr-2">
                            <p class="font-medium text-xs text-stone-800 truncate">{{ $prod->name }}</p>
                            <p class="text-[11px] text-stone-500">SKU: {{ $prod->sku }}</p>
                        </div>
                        <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2 py-1 rounded">
                            {{ $prod->stock }} left
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-stone-400 text-center py-4">All product stock levels are optimal.</p>
                @endforelse
            </div>

            <!-- Quick Action Links -->
            <div class="pt-4 border-t border-stone-100 space-y-2">
                <a href="{{ route('admin.products.create') }}" class="w-full block text-center py-2.5 bg-[#3f0001] text-[#E8D5B5] rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#2a0001] transition">
                    + Add New Product
                </a>
                <a href="{{ route('admin.coupons') }}" class="w-full block text-center py-2.5 border border-[#C5A059] text-[#3f0001] rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#FAF7F2] transition">
                    Launch Promo Coupon
                </a>
            </div>
        </div>

    </div>

</div>
@endsection


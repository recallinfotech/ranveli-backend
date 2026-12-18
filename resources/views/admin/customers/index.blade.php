@extends('admin.layout')

@section('title', 'Customers')
@section('page_title', 'Customer Directory')

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="p-4">Customer Name</th>
                        <th class="p-4">Contact</th>
                        <th class="p-4">Total Orders</th>
                        <th class="p-4">Joined Date</th>
                        <th class="p-4">Account Status</th>
                        <th class="p-4 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-stone-50">
                            <td class="p-4">
                                <p class="font-medium text-stone-900">{{ $customer->name }}</p>
                                <span class="text-xs text-stone-400">ID: #{{ $customer->id }}</span>
                            </td>
                            <td class="p-4 text-xs">
                                <p class="text-stone-800">{{ $customer->email }}</p>
                                <p class="text-stone-400">{{ $customer->mobile ?? 'No mobile provided' }}</p>
                            </td>
                            <td class="p-4 font-semibold text-stone-900">
                                {{ $customer->orders_count }} orders
                            </td>
                            <td class="p-4 text-xs text-stone-500">
                                {{ $customer->created_at->format('d M Y') }}
                            </td>
                            <td class="p-4">
                                <span class="inline-block px-2.5 py-0.5 rounded text-xs font-semibold {{ $customer->is_blocked ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $customer->is_blocked ? 'Suspended / Blocked' : 'Active Customer' }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('admin.customers.toggleBlock', $customer->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold px-3 py-1.5 rounded transition {{ $customer->is_blocked ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                                        {{ $customer->is_blocked ? 'Unblock' : 'Block Access' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-stone-400">No customer accounts registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection


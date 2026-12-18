@extends('admin.layout')

@section('title', 'Customer Reviews')
@section('page_title', 'Reviews & Feedback Moderation')

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="p-4">Piece</th>
                        <th class="p-4">Customer & Rating</th>
                        <th class="p-4">Title & Comment</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-stone-50">
                            <td class="p-4">
                                <p class="font-medium text-xs text-stone-900 truncate max-w-xs">{{ $review->product->name ?? 'Deleted Piece' }}</p>
                                <span class="font-mono text-[10px] text-stone-400">ID: {{ $review->product_id }}</span>
                            </td>
                            <td class="p-4">
                                <p class="font-medium text-xs text-stone-900">{{ $review->user_name }}</p>
                                <div class="flex text-amber-500 text-xs mt-0.5">
                                    @for($i = 0; $i < $review->rating; $i++) ★ @endfor
                                </div>
                            </td>
                            <td class="p-4 max-w-md">
                                <p class="font-semibold text-xs text-stone-900">{{ $review->title }}</p>
                                <p class="text-xs text-stone-600 line-clamp-2 mt-0.5">{{ $review->comment }}</p>
                            </td>
                            <td class="p-4 text-xs text-stone-500">
                                {{ $review->created_at->format('d M Y') }}
                            </td>
                            <td class="p-4">
                                <span class="inline-block px-2.5 py-0.5 rounded text-xs font-semibold
                                    @if($review->status === 'approved') bg-emerald-100 text-emerald-800
                                    @elseif($review->status === 'rejected') bg-rose-100 text-rose-800
                                    @else bg-amber-100 text-amber-800 @endif">
                                    {{ ucfirst($review->status) }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('admin.reviews.updateStatus', $review->id) }}" method="POST" class="inline-flex gap-1">
                                    @csrf
                                    @if($review->status !== 'approved')
                                        <button type="submit" name="status" value="approved" class="text-xs bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded font-semibold hover:bg-emerald-100">
                                            Approve
                                        </button>
                                    @endif
                                    @if($review->status !== 'rejected')
                                        <button type="submit" name="status" value="rejected" class="text-xs bg-rose-50 text-rose-700 px-2.5 py-1 rounded font-semibold hover:bg-rose-100">
                                            Reject
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-stone-400">No reviews submitted yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reviews->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>

</div>
@endsection


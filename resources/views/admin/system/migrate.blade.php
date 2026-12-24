@extends('admin.layout')

@section('title', 'Database Migrations')
@section('page_title', 'Database Migrations & Cache')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Card -->
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] uppercase tracking-widest text-[#3f0001] font-bold block mb-1">
                System Maintenance
            </span>
            <h3 class="text-xl font-serif font-bold text-stone-900">Database Schema Migrations</h3>
            <p class="text-xs text-stone-500 mt-1">
                Connected Database: <strong class="font-mono text-stone-800">{{ $dbName }}</strong> ({{ $dbDriver }})
                @if($pendingCount > 0)
                    · <span class="text-amber-800 font-semibold">{{ $pendingCount }} Pending</span>
                @else
                    · <span class="text-emerald-700 font-semibold">All migrations up to date</span>
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('admin.migrate.run') }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="cache">
                <button type="submit"
                        class="px-4 py-2.5 rounded-lg border border-stone-300 text-stone-700 text-xs font-semibold uppercase tracking-wider hover:bg-stone-50 transition cursor-pointer">
                    Clear App Cache
                </button>
            </form>

            <form action="{{ route('admin.migrate.run') }}" method="POST"
                  onsubmit="return confirm('Run all pending database migrations now?');">
                @csrf
                <input type="hidden" name="action" value="migrate">
                <button type="submit"
                        class="bg-[#3f0001] text-[#E8D5B5] px-5 py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-[#2a0001] transition shadow cursor-pointer flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                    </svg>
                    <span>Run Migrations Now</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Last Command Output -->
    @if(session('migrate_output'))
        <div class="bg-stone-900 text-emerald-300 rounded-xl p-5 border border-stone-800 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-[11px] uppercase tracking-wider text-stone-400 font-semibold">
                <span>Execution Output</span>
                <span>{{ now()->format('d M Y, h:i A') }}</span>
            </div>
            <pre class="text-xs font-mono whitespace-pre-wrap leading-relaxed overflow-x-auto">{{ session('migrate_output') }}</pre>
        </div>
    @endif

    <!-- Migration Status Output -->
    <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-200 flex items-center justify-between bg-[#FAF7F2]">
            <h4 class="font-serif font-bold text-stone-900 text-base">Migration Status (`php artisan migrate:status`)</h4>
            <a href="{{ route('admin.migrate') }}" class="text-xs text-[#3f0001] font-semibold hover:underline">
                ↻ Refresh Status
            </a>
        </div>
        <div class="p-5 bg-stone-950 text-stone-200 overflow-x-auto">
            <pre class="text-xs font-mono whitespace-pre leading-relaxed">{{ $statusOutput }}</pre>
        </div>
    </div>

</div>
@endsection

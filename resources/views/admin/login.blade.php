<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In - RANVELI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .font-serif { font-family: 'Cormorant Garamond', serif; }
    </style>
</head>
<body class="bg-[#2A070D] min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-[#1C0508] border border-[#2a0001] p-8 rounded-2xl shadow-2xl">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-serif tracking-[0.25em] text-[#E8D5B5] uppercase font-bold">RANVELI</h1>
            <p class="text-xs uppercase tracking-widest text-[#C5A059] mt-2">Admin Console</p>
        </div>

        @if(isset($errors) && $errors->any())
            <div class="bg-rose-950/50 border border-rose-800 text-rose-300 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="bg-emerald-950/50 border border-emerald-800 text-emerald-300 px-4 py-3 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-wider text-stone-300 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="admin@ranveli.in"
                    class="w-full bg-[#3B0B12] border border-[#2a0001] rounded-lg px-4 py-3 text-stone-100 placeholder-stone-500 focus:outline-none focus:border-[#C5A059] text-sm">
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-stone-300 mb-1">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                    class="w-full bg-[#3B0B12] border border-[#2a0001] rounded-lg px-4 py-3 text-stone-100 placeholder-stone-500 focus:outline-none focus:border-[#C5A059] text-sm">
            </div>

            <button type="submit"
                class="w-full bg-[#C5A059] text-[#1C0508] font-semibold py-3 rounded-lg uppercase tracking-wider text-xs hover:bg-[#d4af37] transition duration-200 mt-2 shadow-lg">
                Sign In to Admin Panel
            </button>
        </form>
    </div>
</body>
</html>


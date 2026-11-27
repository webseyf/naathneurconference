<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>Administrative Login | Naath Nuer Leadership Global Assembly</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-primary-950 via-primary-900 to-primary-950 font-sans text-gray-900 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    
    <div class="absolute inset-0 bg-[radial-gradient(#d4af37_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none"></div>

    <div class="max-w-md w-full space-y-8 relative z-10">
        
        {{-- Header Emblem & Title --}}
        <div class="text-center space-y-3">
            <a href="{{ route('home') }}" class="inline-block group">
                <img src="{{ asset('images/logo.png') }}" alt="Naath Nuer Global Assembly Emblem" 
                     class="w-24 h-24 rounded-full border-2 border-gold-400 mx-auto shadow-2xl object-contain group-hover:scale-105 transition-transform duration-300">
            </a>
            <h1 class="text-2xl sm:text-3xl font-serif font-bold text-white tracking-tight">
                Assembly Secretariat Portal
            </h1>
            <p class="text-xs text-gold-400 uppercase tracking-widest font-bold">
                Naath Nuer Leadership Global Assembly
            </p>
        </div>

        {{-- Login Card --}}
        <div class="bg-white rounded-3xl shadow-2xl p-8 sm:p-10 border border-gold-500/30 space-y-6">
            
            <div class="border-b border-gray-100 pb-4 text-center space-y-1">
                <span class="text-xs font-bold text-primary-950 uppercase tracking-wider block">Authorized Personnel Only</span>
                <span class="text-xs text-gray-500">Sign in to manage assembly records, conferences & documents</span>
            </div>

            {{-- Flash messages --}}
            @if(session('error'))
                <div class="p-3.5 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-3.5 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Official Administrative Email
                    </label>
                    <input type="email" name="email" id="email" required autofocus value="{{ old('email') }}"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                           placeholder="admin@naathnuerassembly.com">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Password
                    </label>
                    <input type="password" name="password" id="password" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                           placeholder="••••••••••••">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                        <span class="text-gray-600">Remember session</span>
                    </label>
                </div>

                <div>
                    <button type="submit" class="btn-gold !py-3.5 w-full text-xs font-bold uppercase tracking-wider shadow-lg hover:shadow-gold-500/30">
                        Authenticate & Sign In &rarr;
                    </button>
                </div>

            </form>

            <div class="pt-4 border-t border-gray-100 text-center text-xs text-gray-500 space-y-2">
                <p class="flex items-center justify-center gap-1.5 text-[11px] text-gray-400">
                    <svg class="w-3.5 h-3.5 text-gold-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                    <span>Audit trail security logging active</span>
                </p>
                <p><a href="{{ route('home') }}" class="text-primary-800 hover:text-gold-600 font-semibold transition">&larr; Return to Public Website</a></p>
            </div>

        </div>

    </div>

</body>
</html>

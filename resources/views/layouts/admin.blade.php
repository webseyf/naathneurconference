<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>@yield('title', 'Admin Panel') | Naath Nuer Leadership Global Assembly</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex flex-col lg:flex-row">
        
        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-200" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="transition-opacity ease-linear duration-200" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             @click="sidebarOpen = false" 
             class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden" style="display: none;"></div>

        {{-- Main Sidebar --}}
        <aside class="w-full lg:w-64 bg-primary-950 text-white flex-shrink-0 flex flex-col justify-between border-r border-primary-900 z-50 fixed lg:static inset-y-0 left-0 transform lg:transform-none transition-transform duration-200"
               :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full lg:translate-x-0': !sidebarOpen }">
            
            <div class="flex-1 overflow-y-auto">
                {{-- Brand Header --}}
                <div class="p-5 border-b border-primary-900/80 flex items-center justify-between">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" alt="NNLGA" class="w-9 h-9 rounded-full object-contain border border-gold-400">
                        <div>
                            <span class="font-bold text-sm block tracking-wide text-white">NNLGA Admin</span>
                            <span class="text-[10px] text-gold-400 uppercase tracking-wider font-semibold block">Management Portal</span>
                        </div>
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Simple, Clean Navigation --}}
                <nav class="p-3.5 space-y-4 text-sm font-medium">
                    
                    {{-- 1. Dashboard --}}
                    <div>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-primary-800 text-gold-300 font-bold' : 'text-slate-300 hover:bg-primary-900 hover:text-white' }}">
                            <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>Dashboard</span>
                        </a>
                    </div>

                    {{-- Section: Applicants & Inquiries (Main Goal) --}}
                    <div class="space-y-1">
                        <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-gold-400/80 block">
                            Applicants & Inquiries
                        </span>

                        {{-- Delegate Registrations --}}
                        <a href="{{ route('admin.conferences.delegates') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.conferences.delegates*') ? 'bg-primary-800 text-gold-300 font-bold' : 'text-slate-300 hover:bg-primary-900 hover:text-white' }}">
                            <div class="flex items-center gap-2.5">
                                <span class="text-base">🎟️</span>
                                <span>Conference Delegates</span>
                            </div>
                            @if(!empty($adminPendingDelegates) && $adminPendingDelegates > 0)
                                <span class="bg-amber-400 text-primary-950 font-bold px-2 py-0.5 rounded-full text-[11px]">
                                    {{ $adminPendingDelegates }}
                                </span>
                            @endif
                        </a>

                        {{-- Book Orders & Payment Verification --}}
                        <a href="{{ route('admin.books.orders.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.books.orders*') ? 'bg-primary-800 text-gold-300 font-bold' : 'text-slate-300 hover:bg-primary-900 hover:text-white' }}">
                            <div class="flex items-center gap-2.5">
                                <span class="text-base">📚</span>
                                <span>Book Orders</span>
                            </div>
                            @if(!empty($adminPendingBookOrders) && $adminPendingBookOrders > 0)
                                <span class="bg-amber-400 text-primary-950 font-bold px-2 py-0.5 rounded-full text-[11px]">
                                    {{ $adminPendingBookOrders }}
                                </span>
                            @endif
                        </a>

                        {{-- Membership Applications --}}
                        @if(auth()->user()->canAccessMembership())
                        <a href="{{ route('admin.membership.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.membership.*') ? 'bg-primary-800 text-gold-300 font-bold' : 'text-slate-300 hover:bg-primary-900 hover:text-white' }}">
                            <div class="flex items-center gap-2.5">
                                <span class="text-base">📋</span>
                                <span>Membership Applicants</span>
                            </div>
                            @if(!empty($adminPendingMembers) && $adminPendingMembers > 0)
                                <span class="bg-amber-400 text-primary-950 font-bold px-2 py-0.5 rounded-full text-[11px]">
                                    {{ $adminPendingMembers }}
                                </span>
                            @endif
                        </a>
                        @endif

                        {{-- Contact Inquiries --}}
                        <a href="{{ route('admin.inquiries.contact') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.inquiries.contact*') ? 'bg-primary-800 text-gold-300 font-bold' : 'text-slate-300 hover:bg-primary-900 hover:text-white' }}">
                            <div class="flex items-center gap-2.5">
                                <span class="text-base">💬</span>
                                <span>Contact Messages</span>
                            </div>
                            @if(!empty($adminUnreadInquiries) && $adminUnreadInquiries > 0)
                                <span class="bg-emerald-500 text-white font-bold px-2 py-0.5 rounded-full text-[11px]">
                                    {{ $adminUnreadInquiries }}
                                </span>
                            @endif
                        </a>

                        {{-- Partnership Inquiries --}}
                        <a href="{{ route('admin.inquiries.partnerships') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.inquiries.partnerships*') ? 'bg-primary-800 text-gold-300 font-bold' : 'text-slate-300 hover:bg-primary-900 hover:text-white' }}">
                            <div class="flex items-center gap-2.5">
                                <span class="text-base">🤝</span>
                                <span>Partnerships</span>
                            </div>
                            @if(!empty($adminPendingPartnerships) && $adminPendingPartnerships > 0)
                                <span class="bg-blue-400 text-primary-950 font-bold px-2 py-0.5 rounded-full text-[11px]">
                                    {{ $adminPendingPartnerships }}
                                </span>
                            @endif
                        </a>
                    </div>

                    {{-- Section: Content Publishing --}}
                    <div class="space-y-1">
                        <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-slate-400/80 block">
                            Publishing & Content
                        </span>

                        {{-- News & Notices --}}
                        <a href="{{ route('admin.news.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.news.*') ? 'bg-primary-800 text-gold-300 font-bold' : 'text-slate-300 hover:bg-primary-900 hover:text-white' }}">
                            <span class="text-base">📰</span>
                            <span>News & Notices</span>
                        </a>

                        {{-- Official Documents --}}
                        <a href="{{ route('admin.documents.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.documents.*') ? 'bg-primary-800 text-gold-300 font-bold' : 'text-slate-300 hover:bg-primary-900 hover:text-white' }}">
                            <span class="text-base">📄</span>
                            <span>Official Documents</span>
                        </a>

                        {{-- Leadership Profiles --}}
                        <a href="{{ route('admin.leadership.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.leadership.*') ? 'bg-primary-800 text-gold-300 font-bold' : 'text-slate-300 hover:bg-primary-900 hover:text-white' }}">
                            <span class="text-base">👑</span>
                            <span>Leaders Profiles</span>
                        </a>

                        {{-- Conference Setup --}}
                        <a href="{{ route('admin.conferences.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.conferences.index') || request()->routeIs('admin.conferences.edit') || request()->routeIs('admin.conferences.create') ? 'bg-primary-800 text-gold-300 font-bold' : 'text-slate-300 hover:bg-primary-900 hover:text-white' }}">
                            <span class="text-base">🏛️</span>
                            <span>Conference Setup</span>
                        </a>
                    </div>

                    {{-- Section: System Settings (Super Admin only) --}}
                    @if(auth()->user()->isSuperAdmin())
                    <div class="space-y-1 pt-1">
                        <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-slate-400/80 block">
                            System
                        </span>
                        <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-primary-800 text-gold-300 font-bold' : 'text-slate-300 hover:bg-primary-900 hover:text-white' }}">
                            <span class="text-base">⚙️</span>
                            <span>Website Settings</span>
                        </a>
                    </div>
                    @endif

                </nav>
            </div>

            {{-- Sidebar Footer: Direct link to live website --}}
            <div class="p-3.5 border-t border-primary-900/80">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-between p-2.5 rounded-xl bg-primary-900/80 text-gold-300 hover:bg-primary-900 transition">
                    <span class="flex items-center gap-2 text-xs font-semibold">
                        <svg class="w-4 h-4 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>View Live Website</span>
                    </span>
                    <span class="text-[10px] bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 px-2 py-0.5 rounded-full font-bold">Online</span>
                </a>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            
            {{-- Top Header --}}
            <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-6 sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden text-slate-600 hover:text-slate-900 p-1 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-slate-900">
                        @yield('header_title', 'Administration')
                    </h1>
                </div>

                {{-- User & Logout --}}
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-primary-950 text-gold-300 font-bold text-xs flex items-center justify-center">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="hidden sm:block text-left">
                            <span class="text-xs font-bold text-slate-900 block leading-tight">{{ auth()->user()->name }}</span>
                            <span class="text-[10px] text-slate-500">{{ \App\Models\User::ROLES[auth()->user()->role] ?? auth()->user()->role }}</span>
                        </div>
                    </div>

                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-red-50 hover:text-red-700 border border-slate-200 transition">
                            Sign Out
                        </button>
                    </form>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mx-6 mt-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mx-6 mt-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-red-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Page Content --}}
            <main class="flex-1 p-5 sm:p-6 lg:p-8">
                @yield('content')
            </main>

            {{-- Clean Admin Footer --}}
            <footer class="bg-white border-t border-slate-200 py-3 px-6 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>&copy; {{ date('Y') }} Naath Nuer Leadership Global Assembly</span>
                <a href="https://linktr.ee/seyfadinA" target="_blank" rel="noopener noreferrer" class="text-gold-700 hover:text-gold-800 font-semibold hover:underline">
                    Contact SeyfadinA for any support
                </a>
            </footer>

        </div>
    </div>

    @stack('scripts')
</body>
</html>

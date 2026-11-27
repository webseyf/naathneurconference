@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard Overview')

@section('content')
<div class="space-y-6">

    {{-- Welcome Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Welcome, {{ auth()->user()->name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Here is an overview of active conference delegates, contact messages, and website updates.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.news.create') }}" class="px-3 py-2 rounded-xl text-xs font-semibold bg-primary-950 text-gold-300 hover:bg-primary-900 transition flex items-center gap-1.5 shadow-sm">
                <span>+</span> Publish News
            </a>
            <a href="{{ route('admin.documents.create') }}" class="px-3 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-200 transition flex items-center gap-1.5">
                <span>+</span> Upload Document
            </a>
        </div>
    </div>

    {{-- Upcoming Active Conference Card --}}
    @if($upcomingConference)
    <div class="bg-gradient-to-r from-primary-950 via-primary-900 to-primary-950 rounded-2xl p-6 text-white border border-gold-500/40 shadow-md relative overflow-hidden">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div class="space-y-2 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-gold-400 text-primary-950">
                        Active Conference
                    </span>
                    <span class="text-xs text-gold-300 font-medium">
                        {{ $upcomingConference->start_date->format('F d, Y') }} &bull; {{ $upcomingConference->location }}
                    </span>
                    @if($upcomingConference->venue)
                        <span class="text-xs bg-white/10 text-white px-2 py-0.5 rounded-full border border-white/20">
                            📍 {{ $upcomingConference->venue }}
                        </span>
                    @endif
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-white">
                    {{ $upcomingConference->title }}
                </h3>
                <p class="text-xs text-slate-300">
                    Registration is currently <span class="font-bold text-white">{{ $upcomingConference->registration_open ? 'OPEN' : 'CLOSED' }}</span>.
                </p>
            </div>
            
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('admin.conferences.delegates') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-gold-400 text-primary-950 hover:bg-gold-300 transition shadow">
                    View Registered Delegates ({{ $metrics['conference_registrations'] }})
                </a>
                <a href="{{ route('admin.conferences.edit', $upcomingConference) }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/20 text-white border border-white/20 transition">
                    Edit Conference Details
                </a>
            </div>
        </div>
    </div>
    @endif

    {{-- 5 Essential Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        
        {{-- Card 1: Registered Delegates --}}
        <a href="{{ route('admin.conferences.delegates') }}" class="bg-white p-5 rounded-2xl border border-slate-200 hover:border-gold-400 hover:shadow-sm transition block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-medium text-slate-500 block">Conference Delegates</span>
                    <span class="text-2xl font-bold text-slate-900 mt-1 block">{{ $metrics['conference_registrations'] }}</span>
                    <span class="text-[11px] text-amber-600 font-semibold block mt-0.5">{{ $metrics['pending_delegates'] }} Pending review</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
        </a>

        {{-- Card 2: Book Orders & Verification --}}
        <a href="{{ route('admin.books.orders.index') }}" class="bg-white p-5 rounded-2xl border border-slate-200 hover:border-gold-400 hover:shadow-sm transition block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-medium text-slate-500 block">Book Orders</span>
                    <span class="text-2xl font-bold text-slate-900 mt-1 block">{{ $metrics['book_orders_count'] }}</span>
                    <span class="text-[11px] text-amber-600 font-semibold block mt-0.5">{{ $metrics['pending_book_orders'] }} To Verify</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <span class="text-xl">📚</span>
                </div>
            </div>
        </a>

        {{-- Card 3: Contact Inquiries --}}
        <a href="{{ route('admin.inquiries.contact') }}" class="bg-white p-5 rounded-2xl border border-slate-200 hover:border-gold-400 hover:shadow-sm transition block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-medium text-slate-500 block">Contact Messages</span>
                    <span class="text-2xl font-bold text-slate-900 mt-1 block">{{ $metrics['contact_inquiries_unread'] }}</span>
                    <span class="text-[11px] text-emerald-600 font-semibold block mt-0.5">Unread inquiries</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </a>

        {{-- Card 4: Membership Applications --}}
        @if(auth()->user()->canAccessMembership())
        <a href="{{ route('admin.membership.index') }}" class="bg-white p-5 rounded-2xl border border-slate-200 hover:border-gold-400 hover:shadow-sm transition block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-medium text-slate-500 block">Membership</span>
                    <span class="text-2xl font-bold text-slate-900 mt-1 block">{{ $metrics['total_applications'] }}</span>
                    <span class="text-[11px] text-primary-700 font-semibold block mt-0.5">{{ $metrics['approved_members'] }} Approved</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-50 text-primary-800 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
        </a>
        @endif

        {{-- Card 5: Published News & Documents --}}
        <a href="{{ route('admin.news.index') }}" class="bg-white p-5 rounded-2xl border border-slate-200 hover:border-gold-400 hover:shadow-sm transition block">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-medium text-slate-500 block">News &amp; Docs</span>
                    <span class="text-2xl font-bold text-slate-900 mt-1 block">{{ $metrics['published_news'] }}</span>
                    <span class="text-[11px] text-blue-600 font-semibold block mt-0.5">{{ $metrics['documents_count'] }} Documents</span>
                </div>
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
            </div>
        </a>

    </div>

    {{-- Applicant Tables: Streamlined & Simple for Immediate Review --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- Table 1: Recent Conference Registered Delegates --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                        <span>🎟️</span> Recent Conference Delegates
                    </h3>
                    <span class="text-xs text-slate-500">Latest applicants for General Conference 2026</span>
                </div>
                <a href="{{ route('admin.conferences.delegates') }}" class="text-xs font-semibold text-primary-700 hover:text-gold-600 transition">
                    View All ({{ $metrics['conference_registrations'] }}) &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider border-b border-slate-100 text-[10px]">
                        <tr>
                            <th class="py-2.5 px-4">Ref No</th>
                            <th class="py-2.5 px-4">Applicant Name</th>
                            <th class="py-2.5 px-4">Category</th>
                            <th class="py-2.5 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentRegistrations as $reg)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 font-mono font-semibold text-primary-800">{{ $reg->reference_no }}</td>
                            <td class="py-3 px-4">
                                <span class="font-medium text-slate-900 block">{{ $reg->full_name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $reg->country }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-600 max-w-[140px] truncate">{{ $reg->delegate_category }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $reg->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($reg->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-800') }}">
                                    {{ $reg->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400 text-xs">No delegate registrations yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Table 2: Recent Membership Applications --}}
        @if(auth()->user()->canAccessMembership())
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                        <span>📋</span> Recent Membership Applicants
                    </h3>
                    <span class="text-xs text-slate-500">Citizens & leaders applying for Assembly Registry</span>
                </div>
                <a href="{{ route('admin.membership.index') }}" class="text-xs font-semibold text-primary-700 hover:text-gold-600 transition">
                    View All ({{ $metrics['total_applications'] }}) &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider border-b border-slate-100 text-[10px]">
                        <tr>
                            <th class="py-2.5 px-4">Ref No</th>
                            <th class="py-2.5 px-4">Applicant</th>
                            <th class="py-2.5 px-4">Category</th>
                            <th class="py-2.5 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentApplications as $app)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 font-mono font-semibold text-primary-800">
                                <a href="{{ route('admin.membership.show', $app) }}" class="hover:underline">
                                    {{ $app->reference_no }}
                                </a>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-medium text-slate-900 block">{{ $app->full_name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $app->country_of_residence }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $app->category ? $app->category->name : 'General' }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $app->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($app->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-800') }}">
                                    {{ $app->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400 text-xs">No membership applications yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Table 4: Recent Book Orders & Payment Proof --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                        <span>📚</span> Recent Book Orders
                    </h3>
                    <span class="text-xs text-slate-500">Customer publication orders with payment proof</span>
                </div>
                <a href="{{ route('admin.books.orders.index') }}" class="text-xs font-semibold text-primary-700 hover:text-gold-600 transition">
                    View All ({{ $metrics['book_orders_count'] }}) &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider border-b border-slate-100 text-[10px]">
                        <tr>
                            <th class="py-2.5 px-4">Ref No</th>
                            <th class="py-2.5 px-4">Customer</th>
                            <th class="py-2.5 px-4">Amount</th>
                            <th class="py-2.5 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentBookOrders as $bo)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 font-mono font-semibold text-primary-800">
                                <a href="{{ route('admin.books.orders.show', $bo) }}" class="hover:underline">
                                    {{ $bo->order_reference }}
                                </a>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-medium text-slate-900 block">{{ $bo->customer_name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $bo->country }}</span>
                            </td>
                            <td class="py-3 px-4 font-bold text-primary-950">{{ $bo->total_price }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $bo->status_badge_class }}">
                                    {{ $bo->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400 text-xs">No book orders placed yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection

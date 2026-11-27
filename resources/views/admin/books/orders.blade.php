@extends('layouts.admin')

@section('title', 'Book Orders & Manual Payment Verification')

@section('content')
<div class="space-y-6" x-data="{ receiptModalOpen: false, modalReceiptImg: '', modalOrderRef: '' }">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-2xl">📚</span>
                <h1 class="text-xl sm:text-2xl font-bold font-serif text-slate-900">
                    Book Orders &amp; Payment Verification
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Manage customer publication orders, inspect bank deposit receipt screenshots, and verify manual payments.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-amber-100 text-amber-900 text-xs font-bold border border-amber-300 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                <span>{{ $counts['pending'] }} Pending Verification</span>
            </span>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3 text-xs font-bold">
        <a href="{{ route('admin.books.orders.index') }}" 
           class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 {{ !request('status') || request('status') === 'all' ? 'bg-primary-900 text-white shadow' : 'bg-white text-slate-600 hover:bg-slate-100' }}">
            <span>All Orders</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ !request('status') || request('status') === 'all' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                {{ $counts['all'] }}
            </span>
        </a>

        <a href="{{ route('admin.books.orders.index', ['status' => 'Pending Verification']) }}" 
           class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 {{ request('status') === 'Pending Verification' ? 'bg-amber-600 text-white shadow' : 'bg-white text-slate-600 hover:bg-amber-50 hover:text-amber-700' }}">
            <span>⏳ Pending Verification</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ request('status') === 'Pending Verification' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                {{ $counts['pending'] }}
            </span>
        </a>

        <a href="{{ route('admin.books.orders.index', ['status' => 'Payment Confirmed']) }}" 
           class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 {{ request('status') === 'Payment Confirmed' ? 'bg-blue-600 text-white shadow' : 'bg-white text-slate-600 hover:bg-blue-50 hover:text-blue-700' }}">
            <span>💳 Payment Confirmed</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ request('status') === 'Payment Confirmed' ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-800' }}">
                {{ $counts['confirmed'] }}
            </span>
        </a>

        <a href="{{ route('admin.books.orders.index', ['status' => 'Completed']) }}" 
           class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 {{ request('status') === 'Completed' ? 'bg-emerald-600 text-white shadow' : 'bg-white text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
            <span>✅ Completed / Dispatched</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ request('status') === 'Completed' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                {{ $counts['completed'] }}
            </span>
        </a>

        <a href="{{ route('admin.books.orders.index', ['status' => 'Rejected']) }}" 
           class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 {{ request('status') === 'Rejected' ? 'bg-red-600 text-white shadow' : 'bg-white text-slate-600 hover:bg-red-50 hover:text-red-700' }}">
            <span>❌ Rejected</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ request('status') === 'Rejected' ? 'bg-white/20 text-white' : 'bg-red-100 text-red-800' }}">
                {{ $counts['rejected'] }}
            </span>
        </a>
    </div>

    {{-- Search & Filter Controls --}}
    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('admin.books.orders.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <div class="sm:col-span-6 relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search by customer name, email, phone, reference, or country..."
                       class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <div class="sm:col-span-4">
                <select name="book" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-primary-500">
                    <option value="all">All Official Publications</option>
                    @foreach($books as $b)
                        <option value="{{ $b['slug'] }}" {{ request('book') === $b['slug'] ? 'selected' : '' }}>
                            {{ $b['title'] }} ({{ $b['edition'] }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="btn-primary-blue w-full !py-2.5 !text-xs font-bold uppercase tracking-wider">
                    Filter
                </button>
                @if(request('search') || (request('book') && request('book') !== 'all'))
                    <a href="{{ route('admin.books.orders.index', request()->only('status')) }}" class="px-2.5 py-2 rounded-xl text-slate-500 hover:bg-slate-100 text-xs" title="Reset Filters">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Orders Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4">Order Ref &amp; Date</th>
                        <th class="py-3 px-4">Customer Details</th>
                        <th class="py-3 px-4">Ordered Publication</th>
                        <th class="py-3 px-4">Amount &amp; Method</th>
                        <th class="py-3 px-4 text-center">Payment Receipt</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/70 transition">
                            {{-- Order Ref & Date --}}
                            <td class="py-3.5 px-4 align-top">
                                <a href="{{ route('admin.books.orders.show', $order) }}" class="font-mono font-bold text-primary-900 hover:text-gold-600 block text-xs">
                                    {{ $order->order_reference }}
                                </a>
                                <span class="text-[11px] text-slate-500 block mt-0.5">
                                    {{ $order->created_at->format('M d, Y') }}
                                </span>
                                <span class="text-[10px] text-slate-400 block">
                                    {{ $order->created_at->diffForHumans() }}
                                </span>
                            </td>

                            {{-- Customer Details --}}
                            <td class="py-3.5 px-4 align-top">
                                <strong class="text-slate-900 text-xs block">{{ $order->customer_name }}</strong>
                                <a href="mailto:{{ $order->customer_email }}" class="text-[11px] text-slate-600 hover:underline block">
                                    {{ $order->customer_email }}
                                </a>
                                <span class="text-[11px] text-slate-600 block">{{ $order->phone_number }}</span>
                                <span class="text-[10px] text-slate-400 block mt-0.5">📍 {{ $order->city ? $order->city . ', ' : '' }}{{ $order->country }}</span>
                            </td>

                            {{-- Ordered Publication --}}
                            <td class="py-3.5 px-4 align-top">
                                <span class="font-serif font-bold text-slate-900 block text-xs">
                                    {{ $order->book_title }}
                                </span>
                                <span class="text-[11px] text-slate-500 block">
                                    Qty: <strong class="text-slate-800">{{ $order->quantity }} copy</strong>
                                </span>
                            </td>

                            {{-- Amount & Method --}}
                            <td class="py-3.5 px-4 align-top">
                                <strong class="text-primary-950 font-bold block text-xs">
                                    {{ $order->total_price }}
                                </strong>
                                <span class="text-[10px] font-medium text-slate-600 block mt-0.5">
                                    {{ $order->payment_method_label }}
                                </span>
                                @if($order->transaction_reference)
                                    <span class="text-[10px] text-amber-800 font-mono block mt-0.5">
                                        Ref: {{ $order->transaction_reference }}
                                    </span>
                                @endif
                            </td>

                            {{-- Payment Receipt Proof Thumbnail --}}
                            <td class="py-3.5 px-4 align-top text-center">
                                @if($order->receipt_path)
                                    <div class="inline-block relative group">
                                        <button type="button" 
                                                @click="modalReceiptImg = '{{ asset($order->receipt_path) }}'; modalOrderRef = '{{ $order->order_reference }}'; receiptModalOpen = true"
                                                class="w-14 h-14 rounded-xl border-2 border-slate-200 overflow-hidden shadow-sm group-hover:border-gold-500 transition cursor-pointer bg-slate-100 flex items-center justify-center">
                                            @if(str_ends_with(strtolower($order->receipt_path), '.pdf'))
                                                <span class="text-xl">📄</span>
                                            @else
                                                <img src="{{ asset($order->receipt_path) }}" alt="Receipt Proof" class="w-full h-full object-cover">
                                            @endif
                                        </button>
                                        <span class="text-[9px] text-slate-400 block mt-0.5 uppercase font-bold">Zoom</span>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs italic">No receipt</span>
                                @endif
                            </td>

                            {{-- Status Badge --}}
                            <td class="py-3.5 px-4 align-top">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider border {{ $order->status_badge_class }}">
                                    {{ $order->status }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="py-3.5 px-4 align-top text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.books.orders.show', $order) }}" 
                                   class="px-2.5 py-1.5 rounded-lg bg-primary-50 text-primary-700 hover:bg-primary-100 font-bold transition inline-block">
                                    Review &amp; Verify
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-500">
                                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-xl mb-2">
                                    📚
                                </div>
                                <h4 class="font-bold text-slate-800 text-sm">No book orders found</h4>
                                <p class="text-xs text-slate-400 mt-1">Orders placed by customers will automatically appear here for verification.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    {{-- RECEIPT MODAL VIEWER --}}
    <div x-show="receiptModalOpen" 
         x-transition 
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4"
         style="display: none;"
         @click.self="receiptModalOpen = false"
         @keydown.escape.window="receiptModalOpen = false">
        
        <div class="relative max-w-3xl w-full bg-white rounded-3xl p-4 sm:p-6 shadow-2xl space-y-3 text-center border-2 border-gold-400">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <span class="text-xs font-bold text-slate-700" x-text="'Payment Receipt Proof – Order #' + modalOrderRef"></span>
                <button type="button" @click="receiptModalOpen = false" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-full hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="max-h-[75vh] overflow-auto rounded-xl bg-slate-900 p-2 flex items-center justify-center">
                <img :src="modalReceiptImg" alt="Payment Proof" class="max-h-[70vh] w-auto object-contain rounded-lg shadow">
            </div>

            <div class="flex items-center justify-between pt-2 text-xs">
                <a :href="modalReceiptImg" target="_blank" download class="btn-gold !text-xs !py-1.5 !px-3 font-bold">
                    Open / Download Original
                </a>
                <button type="button" @click="receiptModalOpen = false" class="text-slate-500 font-bold hover:underline">
                    Close
                </button>
            </div>
        </div>
    </div>

</div>
@endsection

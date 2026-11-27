@extends('layouts.public')

@section('title', 'Order Confirmation – ' . $order->order_reference . ' | Books Library')
@section('meta_description', 'Official order confirmation for book publication from Naath Nuer Leadership Global Assembly.')

@section('content')

<div class="py-14 sm:py-20 bg-gradient-to-b from-[#FDFBF7] via-[#F8FAFD] to-white border-b border-surface-border">
    <div class="container-institutional max-w-3xl mx-auto">
        
        {{-- Success Card Container --}}
        <div class="bg-white rounded-3xl p-6 sm:p-10 border-2 border-amber-300 shadow-2xl space-y-8">
            
            {{-- Top Icon & Heading --}}
            <div class="text-center space-y-3">
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-2xl font-bold shadow-sm">
                    ✓
                </div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-gold-100 text-gold-900 border border-gold-300">
                    Order Submitted Successfully
                </span>
                <h1 class="font-serif font-black text-2xl sm:text-3xl text-primary-950">
                    Thank You For Your Order
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 max-w-lg mx-auto leading-relaxed">
                    Your book acquisition request and payment receipt screenshot have been securely registered with the Secretariat.
                </p>
            </div>

            {{-- Reference Number Banner --}}
            <div class="p-5 bg-gradient-to-r from-primary-950 via-primary-900 to-primary-950 rounded-2xl text-white text-center space-y-1 shadow-md">
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-gold-400 block">
                    Your Official Order Reference Number
                </span>
                <span class="font-mono text-2xl sm:text-3xl font-black text-white tracking-widest block select-all">
                    {{ $order->order_reference }}
                </span>
                <span class="text-[11px] text-gray-300 block">
                    Please keep this reference for communication with our Secretariat desk.
                </span>
            </div>

            {{-- Order Summary Details --}}
            <div class="border border-slate-200 rounded-2xl divide-y divide-slate-100 text-xs text-slate-700">
                <div class="p-4 flex items-center justify-between bg-slate-50 rounded-t-2xl">
                    <span class="font-bold text-slate-900 uppercase">Verification Status:</span>
                    <span class="px-3 py-1 rounded-full font-bold uppercase text-[11px] {{ $order->status_badge_class }}">
                        {{ $order->status }}
                    </span>
                </div>

                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <span class="text-slate-500">Ordered Publication:</span>
                    <strong class="text-slate-900 text-sm font-serif">{{ $order->book_title }}</strong>
                </div>

                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <span class="text-slate-500">Customer Name:</span>
                    <strong class="text-slate-900">{{ $order->customer_name }}</strong>
                </div>

                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <span class="text-slate-500">Email & Telephone:</span>
                    <span class="text-slate-900 font-medium">{{ $order->customer_email }} &bull; {{ $order->phone_number }}</span>
                </div>

                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <span class="text-slate-500">Delivery Address:</span>
                    <span class="text-slate-900 font-medium">{{ $order->shipping_address }}, {{ $order->country }}</span>
                </div>

                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <span class="text-slate-500">Quantity & Total:</span>
                    <strong class="text-primary-950 font-extrabold text-sm">{{ $order->quantity }} Copy ({{ $order->total_price }})</strong>
                </div>

                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <span class="text-slate-500">Payment Method:</span>
                    <span class="text-slate-900 font-semibold">{{ $order->payment_method_label }}</span>
                </div>

                @if($order->receipt_path)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-emerald-50/50 rounded-b-2xl">
                    <span class="text-emerald-900 font-semibold">Payment Proof Receipt:</span>
                    <span class="text-emerald-700 font-bold flex items-center gap-1">
                        <span>📎 Receipt Uploaded</span>
                    </span>
                </div>
                @endif
            </div>

            {{-- MANDATORY NOTICE (NO AUTOMATED PDF DOWNLOAD) --}}
            <div class="p-5 bg-amber-50 rounded-2xl border-2 border-amber-300 space-y-2 text-xs text-amber-950 leading-relaxed">
                <div class="flex items-center gap-2 font-bold text-amber-900 uppercase tracking-wider">
                    <span>📌</span>
                    <span>Delivery & Manual Verification Process</span>
                </div>
                <p>
                    Please note that <strong>no automated PDF download is provided</strong>. In accordance with institutional procedures, the Secretariat finance team manually reviews all bank deposits and transfer receipts.
                </p>
                <p>
                    Once your payment of <strong>{{ $order->total_price }}</strong> is verified, our distribution coordinator will reach out directly to coordinate dispatch and delivery of your book copy.
                </p>
            </div>

            {{-- IMMEDIATE ACTION BUTTONS (WhatsApp, Telegram, Phone) --}}
            <div class="space-y-3 pt-2">
                <span class="text-xs font-bold text-slate-800 uppercase tracking-wider block text-center">
                    Have Questions? Contact the Secretariat Desk:
                </span>
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    {{-- WhatsApp --}}
                    @php
                        $waText = urlencode("Hello Secretariat, I have placed Book Order {$order->order_reference} for '{$order->book_title}'. Here is my name: {$order->customer_name}. Please confirm my receipt.");
                    @endphp
                    <a href="https://wa.me/251956364099?text={{ $waText }}" 
                       target="_blank" rel="noopener noreferrer"
                       class="py-3 px-4 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-bold uppercase tracking-wider text-center shadow transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        <span>WhatsApp Desk</span>
                    </a>

                    {{-- Telegram --}}
                    <a href="https://t.me/+251956364099" 
                       target="_blank" rel="noopener noreferrer"
                       class="py-3 px-4 rounded-xl bg-[#229ED9] hover:bg-[#1c8ec4] text-white text-xs font-bold uppercase tracking-wider text-center shadow transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                        <span>Telegram Desk</span>
                    </a>

                    {{-- Direct Call --}}
                    <a href="tel:+251956364099" 
                       class="py-3 px-4 rounded-xl bg-gold-500 hover:bg-gold-400 text-slate-950 text-xs font-bold uppercase tracking-wider text-center shadow transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>Call Secretariat</span>
                    </a>
                </div>
            </div>

            {{-- Back Navigation --}}
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('books') }}" class="text-xs font-bold text-primary-700 hover:text-gold-600 underline">
                    &larr; Back to Books Library
                </a>
                <button type="button" onclick="window.print()" class="text-xs font-bold text-slate-500 hover:text-slate-800 flex items-center gap-1">
                    <span>🖨️</span> Print Order Summary
                </button>
            </div>

        </div>

    </div>
</div>

@endsection

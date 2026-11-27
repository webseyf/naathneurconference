@extends('layouts.admin')

@section('title', 'Review Book Order #' . $order->order_reference)

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    
    {{-- Top Navigation & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.books.orders.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition" title="Back to Orders">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-bold font-serif text-slate-900">
                        Order #{{ $order->order_reference }}
                    </h1>
                    <span class="px-3 py-0.5 rounded-full text-xs font-extrabold uppercase border {{ $order->status_badge_class }}">
                        {{ $order->status }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }} ({{ $order->created_at->diffForHumans() }})
                </p>
            </div>
        </div>

        {{-- Direct Contact Buttons --}}
        <div class="flex items-center gap-2">
            @php
                $waMsg = urlencode("Hello {$order->customer_name}, this is the Secretariat regarding your book order #{$order->order_reference} ('{$order->book_title}').");
            @endphp
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->whatsapp_number ?: $order->phone_number) }}?text={{ $waMsg }}" 
               target="_blank" rel="noopener noreferrer"
               class="px-3 py-2 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5">
                <span>WhatsApp Customer</span>
            </a>
            <a href="mailto:{{ $order->customer_email }}?subject=Order%20Update%20#{{ $order->order_reference }}"
               class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5">
                <span>Email Customer</span>
            </a>
        </div>
    </div>

    {{-- Main Grid: Left Details & Right Verification Form --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        {{-- Left Column (8 cols): Order Information, Customer & Receipt --}}
        <div class="lg:col-span-8 space-y-6">
            
            {{-- Book & Pricing Card --}}
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block border-b border-slate-100 pb-2">
                    Ordered Publication
                </span>
                <div class="flex flex-col sm:flex-row items-center gap-5">
                    @if($book && !empty($book['cover_image']))
                        <img src="{{ asset($book['cover_image']) }}" alt="{{ $book['title'] }}" class="w-20 h-28 object-contain rounded-xl shadow border border-slate-200">
                    @endif
                    <div class="space-y-1 text-center sm:text-left flex-1">
                        <span class="text-[10px] font-bold text-gold-700 uppercase">{{ $book['edition'] ?? '' }}</span>
                        <h3 class="font-serif font-bold text-lg text-slate-950">{{ $order->book_title }}</h3>
                        <p class="text-xs text-slate-600">Author: Dr. Rebecca Nyajesus Nyayecu Duen Elect of God</p>
                        <div class="pt-2 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 text-xs">
                            <span>Quantity: <strong class="text-slate-900">{{ $order->quantity }} copy</strong></span>
                            <span>Total Price: <strong class="text-primary-950 text-sm font-extrabold">{{ $order->total_price }}</strong></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Customer Information Card --}}
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block border-b border-slate-100 pb-2">
                    Customer &amp; Delivery Information
                </span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Full Legal Name</span>
                        <strong class="text-slate-900 text-sm block mt-0.5">{{ $order->customer_name }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Email Address</span>
                        <a href="mailto:{{ $order->customer_email }}" class="text-primary-700 font-semibold block mt-0.5 hover:underline">{{ $order->customer_email }}</a>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Telephone</span>
                        <a href="tel:{{ $order->phone_number }}" class="text-slate-900 font-medium block mt-0.5 hover:underline">{{ $order->phone_number }}</a>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">WhatsApp Number</span>
                        <span class="text-slate-900 font-medium block mt-0.5">{{ $order->whatsapp_number ?: 'Not specified' }}</span>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Physical Delivery / Shipping Address</span>
                        <strong class="text-slate-900 block mt-0.5">{{ $order->shipping_address }}, {{ $order->city ? $order->city . ', ' : '' }}{{ $order->country }}</strong>
                    </div>
                </div>
            </div>

            {{-- Payment Details & Uploaded Receipt Proof --}}
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block border-b border-slate-100 pb-2">
                    Payment Method &amp; Proof Receipt Screenshot
                </span>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Payment Channel</span>
                        <strong class="text-slate-900 block mt-0.5">{{ $order->payment_method_label }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Deposit / Transaction Reference</span>
                        <strong class="text-amber-800 font-mono block mt-0.5">{{ $order->transaction_reference ?: 'None specified' }}</strong>
                    </div>
                </div>

                <div class="pt-2">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold mb-2">Uploaded Bank Receipt Screenshot:</span>
                    @if($order->receipt_path)
                        <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200">
                            @if(str_ends_with(strtolower($order->receipt_path), '.pdf'))
                                <div class="py-6 text-center">
                                    <span class="text-3xl block mb-2">📄</span>
                                    <p class="text-xs text-slate-600 mb-3">Receipt uploaded in PDF format</p>
                                    <a href="{{ asset($order->receipt_path) }}" target="_blank" class="btn-primary-blue !text-xs !py-2 !px-4">
                                        View PDF in New Tab &rarr;
                                    </a>
                                </div>
                            @else
                                <div class="max-h-[500px] overflow-auto flex items-center justify-center bg-slate-900 rounded-xl p-2">
                                    <img src="{{ asset($order->receipt_path) }}" alt="Receipt Proof" class="max-h-[460px] w-auto object-contain rounded shadow">
                                </div>
                                <div class="mt-3 flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Click button to download or inspect in full resolution</span>
                                    <a href="{{ asset($order->receipt_path) }}" target="_blank" download class="btn-gold !text-xs !py-1.5 !px-3 font-bold">
                                        Download Original File
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="p-6 bg-slate-50 rounded-2xl text-center text-slate-400 text-xs italic">
                            No payment receipt screenshot was uploaded for this order.
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- Right Column (4 cols): Review & Status Update Action Box --}}
        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-white rounded-3xl p-6 border-2 border-primary-200 shadow-md space-y-5">
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-primary-700 block border-b border-primary-100 pb-2">
                    Update Order Status
                </span>

                <form action="{{ route('admin.books.orders.status', $order) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase">
                            Order Status <span class="text-red-500">*</span>
                        </label>
                        <select id="status" name="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-primary-500 font-semibold">
                            <option value="Pending Verification" {{ $order->status === 'Pending Verification' ? 'selected' : '' }}>⏳ Pending Verification</option>
                            <option value="Payment Confirmed" {{ $order->status === 'Payment Confirmed' ? 'selected' : '' }}>💳 Payment Confirmed</option>
                            <option value="Completed" {{ $order->status === 'Completed' ? 'selected' : '' }}>✅ Completed / Dispatched</option>
                            <option value="Rejected" {{ $order->status === 'Rejected' ? 'selected' : '' }}>❌ Rejected / Invalid</option>
                        </select>
                    </div>

                    <div>
                        <label for="admin_notes" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase">
                            Internal Administrative Notes
                        </label>
                        <textarea id="admin_notes" name="admin_notes" rows="4" 
                                  placeholder="e.g. CBE deposit verified against bank statement. Book packaged for courier delivery..."
                                  class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-primary-500">{{ old('admin_notes', $order->admin_notes) }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary-blue w-full !py-3 !text-xs font-bold uppercase tracking-wider shadow">
                        Save Status &amp; Notes
                    </button>
                </form>
            </div>

            {{-- Danger Zone: Delete Order --}}
            <div class="bg-red-50/60 rounded-3xl p-5 border border-red-200 space-y-3">
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-red-800 block">
                    Danger Zone
                </span>
                <p class="text-xs text-red-700 leading-relaxed">
                    Deleting an order permanently removes it and deletes its uploaded receipt proof.
                </p>
                <form action="{{ route('admin.books.orders.destroy', $order) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to permanently delete order #{{ $order->order_reference }}? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-2 px-3 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold uppercase tracking-wider transition">
                        Delete Order
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection

@extends('layouts.public')

@section('title', $book['title'] . ' – ' . $book['subtitle'] . ' | Official Books Library')
@section('meta_description', substr($book['short_description'], 0, 160))
@section('og_image', asset($book['cover_image']))

@section('content')

{{-- BREADCRUMB NAVIGATION --}}
<div class="bg-surface-card border-b border-surface-border py-3">
    <div class="container-institutional flex items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-primary-700 font-medium">Home</a>
        <span>/</span>
        <a href="{{ route('books') }}" class="hover:text-primary-700 font-medium">Books Library</a>
        <span>/</span>
        <span class="text-slate-900 font-semibold truncate">{{ $book['title'] }} ({{ $book['edition'] }})</span>
    </div>
</div>

{{-- BOOK HERO HEADER --}}
<section class="py-12 lg:py-16 bg-gradient-to-b from-white via-surface-card to-white border-b border-surface-border">
    <div class="container-institutional">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            
            {{-- Left Column: High-Res Cover & Lightbox --}}
            <div class="lg:col-span-5 text-center">
                <div class="relative inline-block max-w-sm w-full group cursor-pointer"
                     onclick="openLightbox('{{ asset($book['cover_image']) }}', '{{ $book['title'] }}: {{ $book['edition'] }}')">
                    <div class="p-3 bg-white rounded-3xl shadow-2xl border-2 border-gold-400/60 overflow-hidden transform group-hover:scale-[1.02] transition duration-300">
                        <img src="{{ asset($book['cover_image']) }}" 
                             alt="{{ $book['title'] }}" 
                             class="w-full h-auto max-h-[520px] object-contain rounded-2xl mx-auto shadow-inner">
                    </div>
                    <div class="absolute inset-0 bg-primary-950/20 opacity-0 group-hover:opacity-100 transition-opacity rounded-3xl flex items-center justify-center pointer-events-none">
                        <span class="px-4 py-2 rounded-full bg-white/95 text-primary-950 text-xs font-bold shadow-xl flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                            Click to Enlarge Cover
                        </span>
                    </div>
                </div>

                {{-- Quick Actions below image --}}
                <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="#order-section" class="btn-gold !py-3 !px-6 text-xs font-bold uppercase tracking-wider w-full sm:w-auto shadow-md">
                        <span>Place Book Order</span> &darr;
                    </a>
                    <button type="button" 
                            onclick="openLightbox('{{ asset($book['cover_image']) }}', '{{ $book['title'] }}: {{ $book['edition'] }}')"
                            class="btn-outline-institutional !py-3 !px-5 text-xs font-bold uppercase tracking-wider w-full sm:w-auto">
                        Zoom Full Cover
                    </button>
                </div>
            </div>

            {{-- Right Column: Book Metadata, Author, Pricing & Synopsis --}}
            <div class="lg:col-span-7 space-y-6">
                
                {{-- Badges --}}
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-gold-100 text-gold-900 border border-gold-300">
                        Official Sovereign Publication
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-primary-100 text-primary-900 border border-primary-200">
                        Davidic Solomonic Dynasty
                    </span>
                </div>

                <div>
                    <h1 class="font-serif font-black text-3xl sm:text-4xl lg:text-5xl text-primary-950 leading-tight">
                        {{ $book['title'] }}
                    </h1>
                    <p class="font-serif italic text-lg sm:text-xl text-gold-700 mt-2">
                        {{ $book['edition'] }}
                    </p>
                    <p class="text-sm font-semibold text-slate-500 mt-1">
                        Subtitle: <strong class="text-slate-800">{{ $book['subtitle'] }}</strong>
                    </p>
                </div>

                {{-- Author Information Box --}}
                <div class="p-4 bg-gradient-to-r from-primary-950 via-primary-900 to-primary-950 rounded-2xl text-white border border-gold-400/40 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-gold-400 text-primary-950 flex items-center justify-center font-bold text-lg shrink-0 shadow">
                        ✍️
                    </div>
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-gold-300 block">Author & Sovereign Patron</span>
                        <h4 class="font-serif font-bold text-sm sm:text-base text-white">{{ $book['author'] }}</h4>
                        @if(!empty($book['lineage']))
                            <p class="text-[11px] text-gray-300 italic mt-0.5">{{ $book['lineage'] }}</p>
                        @endif
                    </div>
                </div>

                {{-- Official Pricing Box --}}
                <div class="p-5 bg-gradient-to-br from-amber-50 to-amber-100/70 rounded-2xl border-2 border-gold-400/70 shadow-sm space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <span class="text-xs uppercase font-extrabold text-amber-900 block">Official Assembly Fixed Price</span>
                            <div class="flex items-baseline gap-3 mt-1">
                                <span class="font-serif font-black text-2xl sm:text-3xl text-primary-950">USD $100</span>
                                <span class="text-base sm:text-lg font-bold text-amber-900">ETB 18,500</span>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white text-slate-900 border border-amber-300 shadow-sm">
                            Hardcover & Archival Edition
                        </span>
                    </div>
                    <p class="text-xs text-amber-950/80 leading-relaxed pt-2 border-t border-amber-300/60">
                        Payment is accepted via <strong>Commercial Bank of Ethiopia (CBE)</strong> in Ethiopian Birr or Foreign Currency (USD), as well as Telebirr and International Bank Wire.
                    </p>
                </div>

                {{-- Overview & Synopsis --}}
                <div class="space-y-3 pt-2">
                    <h3 class="font-serif font-bold text-lg text-slate-950 border-b border-slate-200 pb-2">
                        Publication Overview
                    </h3>
                    <div class="text-xs sm:text-sm text-slate-700 leading-relaxed space-y-3 font-serif">
                        @foreach(explode("\n\n", $book['full_description']) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>

                {{-- Table of Contents / Key Highlights --}}
                <div class="space-y-3 pt-2">
                    <h3 class="font-serif font-bold text-lg text-slate-950 border-b border-slate-200 pb-2">
                        Key Sections & Chapters
                    </h3>
                    <ul class="space-y-2 text-xs sm:text-sm text-slate-700">
                        @foreach($book['chapters'] as $chapter)
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-gold-100 text-gold-800 text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5 border border-gold-300">
                                    ✓
                                </span>
                                <span>{{ $chapter }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Specifications Table --}}
                <div class="pt-2">
                    <h3 class="font-serif font-bold text-lg text-slate-950 border-b border-slate-200 pb-2 mb-3">
                        Bibliographic Specifications
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        @foreach($book['specs'] as $label => $val)
                            <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-200 flex flex-col justify-between">
                                <span class="text-[10px] uppercase font-bold text-slate-400">{{ $label }}</span>
                                <strong class="text-slate-900 mt-0.5">{{ $val }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

{{-- ========================================================================= --}}
{{-- ORDER & MANUAL PAYMENT SECTION --}}
{{-- ========================================================================= --}}
<section id="order-section" class="py-16 bg-slate-50 border-b border-slate-200">
    <div class="container-institutional max-w-5xl mx-auto">
        
        <div class="text-center space-y-2 mb-12">
            <span class="text-xs font-extrabold uppercase tracking-widest text-primary-700 bg-primary-100 px-3 py-1 rounded-full border border-primary-200">
                Direct Secretariat Acquisition
            </span>
            <h2 class="font-serif font-extrabold text-2xl sm:text-4xl text-primary-950">
                Order Your Copy & Upload Payment Proof
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 max-w-2xl mx-auto leading-relaxed">
                Complete your deposit using our verified Ethiopian or International bank accounts below, then fill out your delivery details and upload your payment receipt screenshot.
            </p>
        </div>

        {{-- BANK ACCOUNT DETAILS DISPLAY CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            
            {{-- Ethiopian Birr (CBE) --}}
            <div class="bg-white rounded-3xl p-6 border-2 border-amber-300 shadow-md relative overflow-hidden space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="text-2xl">🇪🇹</span>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block">Ethiopian Birr (ETB) Account</span>
                            <h4 class="font-serif font-bold text-base text-slate-950">Commercial Bank of Ethiopia (CBE)</h4>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-900 font-extrabold text-xs">18,500 ETB</span>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="p-3 bg-amber-50/80 rounded-xl border border-amber-200 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-amber-900 font-semibold block uppercase">Account Number</span>
                            <strong class="text-lg font-mono font-bold text-slate-950 tracking-wider" id="cbe-birr-acc">1000221130905</strong>
                        </div>
                        <button type="button" 
                                onclick="navigator.clipboard.writeText('1000221130905'); alert('CBE Birr Account 1000221130905 copied to clipboard!');" 
                                class="px-3 py-1.5 rounded-lg bg-amber-200 hover:bg-amber-300 text-amber-950 font-bold text-xs shadow-sm transition">
                            Copy
                        </button>
                    </div>

                    <div class="text-[11px] text-slate-600 space-y-1 pt-1">
                        <p><strong>Account Name:</strong> Naath Nuer Leadership Global Assembly</p>
                        <p><strong>Branch:</strong> Addis Ababa Main Branch</p>
                        <p><strong>Telebirr Alternative:</strong> +251 956 364 099</p>
                    </div>
                </div>
            </div>

            {{-- International / USD Account (CBE) --}}
            <div class="bg-white rounded-3xl p-6 border-2 border-primary-300 shadow-md relative overflow-hidden space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="text-2xl">🌐</span>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block">Foreign Currency (USD) Account</span>
                            <h4 class="font-serif font-bold text-base text-slate-950">Commercial Bank of Ethiopia (CBE)</h4>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-primary-100 text-primary-900 font-extrabold text-xs">$100 USD</span>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="p-3 bg-blue-50/80 rounded-xl border border-blue-200 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-primary-900 font-semibold block uppercase">USD Account Number</span>
                            <strong class="text-lg font-mono font-bold text-slate-950 tracking-wider" id="cbe-usd-acc">1000811061631</strong>
                        </div>
                        <button type="button" 
                                onclick="navigator.clipboard.writeText('1000811061631'); alert('CBE USD Account 1000811061631 copied to clipboard!');" 
                                class="px-3 py-1.5 rounded-lg bg-primary-200 hover:bg-primary-300 text-primary-950 font-bold text-xs shadow-sm transition">
                            Copy
                        </button>
                    </div>

                    <div class="text-[11px] text-slate-600 space-y-1 pt-1">
                        <p><strong>Account Name:</strong> Naath Nuer Leadership Global Assembly</p>
                        <p><strong>SWIFT / BIC Code:</strong> CBETETAA</p>
                        <p><strong>Bank Address:</strong> Addis Ababa, Ethiopia</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- ORDER FORM CONTAINER --}}
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-xl">
            
            <form action="{{ route('books.order.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="book_slug" value="{{ $book['slug'] }}">

                {{-- Book Selected Summary --}}
                <div class="p-4 bg-primary-50 rounded-2xl border border-primary-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset($book['cover_image']) }}" alt="{{ $book['title'] }}" class="w-12 h-16 object-cover rounded-lg shadow border border-gold-300">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-primary-700">Ordering Selected Volume:</span>
                            <h4 class="font-serif font-bold text-sm sm:text-base text-primary-950">{{ $book['title'] }} ({{ $book['edition'] }})</h4>
                            <span class="text-xs text-gold-700 font-bold">{{ $book['price_formatted'] }} each</span>
                        </div>
                    </div>
                    <div class="text-right sm:text-right w-full sm:w-auto">
                        <span class="text-[11px] text-slate-500 block">Unit Rate:</span>
                        <strong class="text-primary-950 text-base font-extrabold">$100 USD / 18,500 ETB</strong>
                    </div>
                </div>

                {{-- Personal Information --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="customer_name" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase tracking-wider">
                            Full Legal Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="customer_name" name="customer_name" required value="{{ old('customer_name') }}"
                               placeholder="e.g. Gatluak Deng / Dr. Rebecca"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        @error('customer_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="customer_email" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase tracking-wider">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="customer_email" name="customer_email" required value="{{ old('customer_email') }}"
                               placeholder="you@domain.com"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        @error('customer_email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="phone_number" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase tracking-wider">
                            Phone / Mobile Number <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="phone_number" name="phone_number" required value="{{ old('phone_number') }}"
                               placeholder="+251 ... or international format"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        @error('phone_number') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="whatsapp_number" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase tracking-wider">
                            WhatsApp Contact Number (Optional)
                        </label>
                        <input type="tel" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}"
                               placeholder="For immediate delivery coordination"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        @error('whatsapp_number') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Delivery Location --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div class="sm:col-span-2">
                        <label for="shipping_address" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase tracking-wider">
                            Physical Shipping / Delivery Address <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="shipping_address" name="shipping_address" required value="{{ old('shipping_address') }}"
                               placeholder="Street, District/Subcity, Building, or Conference Pickup"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        @error('shipping_address') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="country" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase tracking-wider">
                            Country / Territory <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="country" name="country" required value="{{ old('country', 'Ethiopia') }}"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        @error('country') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Quantity & Payment Method Selection --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label for="quantity" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase tracking-wider">
                            Quantity of Copies
                        </label>
                        <select id="quantity" name="quantity" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-primary-500 text-sm">
                            <option value="1" {{ old('quantity') == 1 ? 'selected' : '' }}>1 Copy ($100 / 18,500 ETB)</option>
                            <option value="2" {{ old('quantity') == 2 ? 'selected' : '' }}>2 Copies ($200 / 37,000 ETB)</option>
                            <option value="3" {{ old('quantity') == 3 ? 'selected' : '' }}>3 Copies ($300 / 55,500 ETB)</option>
                            <option value="5" {{ old('quantity') == 5 ? 'selected' : '' }}>5 Copies ($500 / 92,500 ETB)</option>
                            <option value="10" {{ old('quantity') == 10 ? 'selected' : '' }}>10 Copies ($1,000 / 185,000 ETB)</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="payment_method" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase tracking-wider">
                            Payment Method Used <span class="text-red-500">*</span>
                        </label>
                        <select id="payment_method" name="payment_method" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-primary-500 text-sm">
                            <option value="cbe_birr" {{ old('payment_method') == 'cbe_birr' ? 'selected' : '' }}>Commercial Bank of Ethiopia (CBE Birr: 1000221130905)</option>
                            <option value="cbe_usd" {{ old('payment_method') == 'cbe_usd' ? 'selected' : '' }}>Commercial Bank of Ethiopia (CBE USD: 1000811061631)</option>
                            <option value="telebirr" {{ old('payment_method') == 'telebirr' ? 'selected' : '' }}>Telebirr Transfer (+251 956 364 099)</option>
                            <option value="international_wire" {{ old('payment_method') == 'international_wire' ? 'selected' : '' }}>International Wire Transfer (USD)</option>
                            <option value="cash_pickup" {{ old('payment_method') == 'cash_pickup' ? 'selected' : '' }}>On-Site Cash / General Conference Desk</option>
                        </select>
                        @error('payment_method') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Transaction Reference & RECEIPT UPLOAD --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="transaction_reference" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase tracking-wider">
                            Bank Reference / Transaction ID (Optional)
                        </label>
                        <input type="text" id="transaction_reference" name="transaction_reference" value="{{ old('transaction_reference') }}"
                               placeholder="e.g. FT2632... or CBE slip number"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        @error('transaction_reference') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="receipt_image" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase tracking-wider">
                            Upload Payment Receipt Screenshot <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="receipt_image" name="receipt_image" required accept="image/*,application/pdf"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-primary-900 file:text-white hover:file:bg-primary-800 cursor-pointer">
                        <span class="text-[11px] text-slate-500 mt-1 block">Accepted: JPG, PNG, WEBP, PDF (Max: 10MB)</span>
                        @error('receipt_image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Customer Notes --}}
                <div>
                    <label for="customer_notes" class="block text-xs font-bold text-slate-800 mb-1.5 uppercase tracking-wider">
                        Special Instructions / Dedication Request (Optional)
                    </label>
                    <textarea id="customer_notes" name="customer_notes" rows="2"
                              placeholder="Any specific delivery instructions or message for the Secretariat..."
                              class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">{{ old('customer_notes') }}</textarea>
                </div>

                {{-- IMPORTANT MANUAL VERIFICATION NOTICE (Per user request) --}}
                <div class="p-4 bg-amber-50 rounded-2xl border-2 border-amber-300/80 flex items-start gap-3 text-xs text-amber-950">
                    <span class="text-xl">⚠️</span>
                    <div class="leading-relaxed">
                        <strong class="font-bold block uppercase tracking-wide text-amber-900">Manual Verification Notice:</strong>
                        No automated PDF download is provided upon order submission. Each payment receipt is manually verified by the Secretariat. Upon confirmation, the author and Assembly distribution desk will coordinate your personal book fulfillment via physical delivery or registered dispatch.
                    </div>
                </div>

                {{-- SUBMIT BUTTON --}}
                <div class="pt-2">
                    <button type="submit" class="btn-gold w-full !py-4 text-sm font-bold uppercase tracking-wider shadow-xl flex items-center justify-center gap-2">
                        <span>Place Order & Submit Payment Proof</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>

            </form>

        </div>

    </div>
</section>

{{-- OTHER BOOKS IN COLLECTION (There is exactly one other book) --}}
@if($otherBooks->isNotEmpty())
<section class="py-14 bg-white border-b border-surface-border">
    <div class="container-institutional">
        <div class="flex items-center justify-between mb-8 pb-3 border-b border-slate-200">
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Complete Your Library</span>
                <h3 class="font-serif font-bold text-xl text-primary-950">Also Available in the Collection</h3>
            </div>
            <a href="{{ route('books') }}" class="text-xs font-bold text-primary-700 hover:text-gold-600 underline">
                View Library Directory &rarr;
            </a>
        </div>

        <div class="max-w-2xl">
            @foreach($otherBooks as $ob)
                <div class="p-5 bg-surface-card rounded-2xl border border-surface-border shadow-sm flex flex-col sm:flex-row items-center gap-5 group hover:border-gold-400 transition">
                    <img src="{{ asset($ob['cover_image']) }}" alt="{{ $ob['title'] }}" class="w-24 h-32 object-contain rounded-lg shadow border border-slate-200">
                    <div class="space-y-1.5 flex-1 text-center sm:text-left">
                        <span class="text-[10px] font-bold text-gold-700 uppercase">{{ $ob['edition'] }}</span>
                        <h4 class="font-serif font-bold text-base text-primary-950 group-hover:text-primary-700 transition">
                            {{ $ob['title'] }}
                        </h4>
                        <p class="text-xs text-slate-600">{{ $ob['subtitle'] }}</p>
                        <div class="pt-2 flex items-center justify-between">
                            <span class="text-xs font-bold text-primary-950">{{ $ob['price_formatted'] }}</span>
                            <a href="{{ route('books.detail', $ob['slug']) }}" class="btn-primary-blue !text-xs !py-1.5 !px-3 font-bold">
                                View Book &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

@extends('layouts.public')

@section('title', 'Official Books Library & Literary Collection | Dr. Rebecca Nyajesus Nyayecu Duen')
@section('meta_description', 'Welcome to the official Books Library of the Naath Nuer Leadership Global Assembly. Featuring Queen of Kings by Dr. Rebecca Nyajesus Nyayecu Duen Elect of God.')
@section('meta_keywords', 'Queen of Kings, Dr Rebecca Nyajesus Nyayecu Duen, Empress Nyajesus Nyayecu, Books Library, Naath Nuer Leadership Global Assembly, Davidic Solomonic Dynasty, Kingdom of Canaan United Afro States Wakanda, Hebrew Israelites True Biblical History, Nile heritage books')
@section('canonical', route('books'))

@section('content')

{{-- HERO SECTION --}}
<section class="relative bg-gradient-to-b from-primary-950 via-primary-900 to-primary-950 text-white py-16 lg:py-24 overflow-hidden border-b-2 border-gold-500/40">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#C5A059_1px,transparent_1px)] [background-size:24px_24px]"></div>
    
    <div class="container-institutional relative z-10 text-center max-w-4xl mx-auto">
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest bg-gold-500/20 text-gold-300 border border-gold-500/40 mb-6 backdrop-blur-sm shadow-sm">
            <svg class="w-3.5 h-3.5 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/></svg>
            Naath Nuer Leadership Global Assembly &bull; Literary Archive
        </span>
        
        <h1 class="font-serif font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-white tracking-tight leading-tight">
            Official Books <span class="text-gold-400 italic">Library</span>
        </h1>
        
        <p class="mt-4 text-xs sm:text-sm font-semibold uppercase tracking-widest text-gold-300">
            Author and Literary Collection of Dr. Rebecca Nyajesus Nyayecu Duen Elect of God
        </p>

        {{-- Welcome Statement --}}
        <div class="mt-8 p-6 sm:p-8 bg-white/5 backdrop-blur-md rounded-3xl border border-gold-400/30 text-slate-200 text-sm sm:text-base leading-relaxed text-left max-w-3xl mx-auto shadow-2xl relative">
            <div class="absolute -top-3 left-8 bg-gold-500 text-primary-950 px-3 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider">
                Official Welcome
            </div>
            <p>
                "Welcome to the official Books Library of the <strong>Naath Nuer Leadership Global Assembly General Conference</strong>. This library is dedicated to preserving, presenting and sharing the literary works, historical writings, royal heritage, knowledge and publications of <strong>Dr. Rebecca Nyajesus Nyayecu Duen Elect of God</strong>."
            </p>
            <div class="mt-4 pt-3 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-gold-400 font-semibold">
                <span>Knowledge &bull; History &bull; Heritage &bull; Leadership</span>
                <span>Official Assembly Digital Archive</span>
            </div>
        </div>

        {{-- Quick Stat Pill Bar --}}
        <div class="mt-8 flex flex-wrap items-center justify-center gap-4 text-xs font-semibold text-slate-300">
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 backdrop-blur border border-white/10">
                <span class="w-2 h-2 rounded-full bg-gold-400"></span>
                <span>2 Featured Sovereign Works</span>
            </div>
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 backdrop-blur border border-white/10">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>USD $100 &bull; ETB 18,500 Each</span>
            </div>
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 backdrop-blur border border-white/10">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                <span>CBE Direct Bank Settlement</span>
            </div>
        </div>
    </div>
</section>

{{-- SECTION 1: THE TWO FEATURED PUBLICATIONS --}}
<section class="py-16 sm:py-24 bg-gradient-to-b from-white via-primary-50/20 to-white border-b border-surface-border">
    <div class="container-institutional">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-xs font-extrabold uppercase tracking-widest text-primary-700 bg-primary-100/70 px-3 py-1 rounded-full border border-primary-200">
                Official Literary Collection (2 Books)
            </span>
            <h2 class="font-serif font-extrabold text-2xl sm:text-3xl lg:text-4xl text-primary-950 mt-3">
                The Queen of Kings Masterworks
            </h2>
            <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                Authored by Dr. Rebecca Nyajesus Nyayecu Duen Elect of God, chronicling the dynastic Solomonic heritage, biblical origins, and the sovereign leadership of the Naath Nuer people. Click on any book to view its dedicated page, inspect chapters, or place an order.
            </p>
        </div>

        {{-- Exactly Two Books Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-stretch max-w-6xl mx-auto">
            
            {{-- BOOK 1: QUEEN OF KINGS - EDITION 2 --}}
            @php $book1 = $books['queen-of-kings-edition-2']; @endphp
            <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-gold-400/70 shadow-institutional-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between group">
                <div>
                    {{-- Cover Image Container --}}
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-center">
                        <div class="sm:col-span-5 relative overflow-hidden rounded-2xl bg-primary-950/5 p-2 flex items-center justify-center cursor-pointer group-hover:scale-102 transition"
                             onclick="openLightbox('{{ asset($book1['cover_image']) }}', '{{ $book1['title'] }}: {{ $book1['edition'] }}')">
                            <img src="{{ asset($book1['cover_image']) }}" 
                                 alt="{{ $book1['title'] }} Edition 2 Cover" 
                                 class="w-full max-h-96 object-contain rounded-xl shadow-lg border border-gold-400/40">
                            <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity rounded-2xl flex items-center justify-center">
                                <span class="px-3 py-1.5 rounded-full bg-white/90 text-primary-950 text-xs font-bold shadow flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                    Enlarge
                                </span>
                            </div>
                        </div>

                        <div class="sm:col-span-7 space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-gold-100 text-gold-900 border border-gold-300">
                                    Book 01
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-blue-100 text-primary-900 border border-blue-200">
                                    Edition 2
                                </span>
                            </div>

                            <h3 class="font-serif font-extrabold text-xl sm:text-2xl text-primary-950 leading-tight">
                                {{ $book1['title'] }}
                            </h3>
                            <p class="text-xs font-bold text-gold-700 uppercase tracking-wider">
                                {{ $book1['edition'] }}
                            </p>
                            <p class="text-[11px] text-slate-500 font-semibold">
                                Subtitle: <span class="text-slate-800">{{ $book1['subtitle'] }}</span>
                            </p>
                            <p class="text-[11px] text-slate-500 font-semibold">
                                Author: <span class="text-primary-950 font-bold">{{ $book1['author'] }}</span>
                            </p>

                            <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100">
                                {{ $book1['short_description'] }}
                            </p>

                            {{-- Price Tag Pill --}}
                            <div class="p-3 bg-gradient-to-r from-amber-50 to-amber-100/60 rounded-xl border border-amber-300 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-extrabold text-amber-900 block">Official Library Price</span>
                                    <div class="flex items-baseline gap-2">
                                        <span class="font-serif font-extrabold text-xl text-primary-950">USD $100</span>
                                        <span class="text-xs font-bold text-amber-800">18,500 Birr (ETB)</span>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-amber-900 uppercase bg-white/80 px-2 py-1 rounded border border-amber-300">Hardcover Volume</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-3">
                    <a href="{{ route('books.detail', $book1['slug']) }}" 
                       class="btn-primary-blue !py-2.5 !px-5 text-xs uppercase tracking-wider font-bold shadow flex-1 text-center inline-flex items-center justify-center gap-1.5">
                        <span>View Book Details &amp; Excerpt</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('books.detail', $book1['slug']) }}#order-section" 
                       class="btn-gold !py-2.5 !px-5 text-xs uppercase tracking-wider font-bold shadow flex-1 text-center inline-flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>Order ($100 / 18,500 ETB)</span>
                    </a>
                </div>
            </div>

            {{-- BOOK 2: QUEEN OF KINGS - CANAAN UNITED AFRO STATES WAKANDA --}}
            @php $book2 = $books['queen-of-kings-canaan-wakanda']; @endphp
            <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-primary-300 shadow-institutional-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between group">
                <div>
                    {{-- Cover Image Container --}}
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-center">
                        <div class="sm:col-span-5 relative overflow-hidden rounded-2xl bg-primary-950/5 p-2 flex items-center justify-center cursor-pointer group-hover:scale-102 transition"
                             onclick="openLightbox('{{ asset($book2['cover_image']) }}', '{{ $book2['title'] }}: {{ $book2['edition'] }}')">
                            <img src="{{ asset($book2['cover_image']) }}" 
                                 alt="{{ $book2['title'] }} Canaan Wakanda Cover" 
                                 class="w-full max-h-96 object-contain rounded-xl shadow-lg border border-primary-300/40">
                            <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity rounded-2xl flex items-center justify-center">
                                <span class="px-3 py-1.5 rounded-full bg-white/90 text-primary-950 text-xs font-bold shadow flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                    Enlarge
                                </span>
                            </div>
                        </div>

                        <div class="sm:col-span-7 space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-purple-100 text-purple-900 border border-purple-200">
                                    Book 02
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-100 text-emerald-900 border border-emerald-200">
                                    Hebrew Israelites Origin
                                </span>
                            </div>

                            <h3 class="font-serif font-extrabold text-xl sm:text-2xl text-primary-950 leading-tight">
                                {{ $book2['title'] }}
                            </h3>
                            <p class="text-xs font-bold text-primary-800 uppercase tracking-wider">
                                {{ $book2['edition'] }}
                            </p>
                            <p class="text-[11px] text-slate-500 font-semibold">
                                Subtitle: <span class="text-slate-800">{{ $book2['subtitle'] }}</span>
                            </p>
                            <p class="text-[11px] text-slate-500 font-semibold">
                                Inscription: <span class="text-slate-800">{{ $book2['lineage'] }}</span>
                            </p>

                            <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100 line-clamp-3">
                                {{ $book2['short_description'] }}
                            </p>

                            {{-- Price Tag Pill --}}
                            <div class="p-3 bg-gradient-to-r from-blue-50 to-primary-100/60 rounded-xl border border-primary-200 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-extrabold text-primary-900 block">Official Library Price</span>
                                    <div class="flex items-baseline gap-2">
                                        <span class="font-serif font-extrabold text-xl text-primary-950">USD $100</span>
                                        <span class="text-xs font-bold text-primary-800">18,500 Birr (ETB)</span>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-primary-900 uppercase bg-white/80 px-2 py-1 rounded border border-primary-300">Complete Volume</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-3">
                    <a href="{{ route('books.detail', $book2['slug']) }}" 
                       class="btn-primary-blue !py-2.5 !px-5 text-xs uppercase tracking-wider font-bold shadow flex-1 text-center inline-flex items-center justify-center gap-1.5">
                        <span>View Book Details &amp; Excerpt</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('books.detail', $book2['slug']) }}#order-section" 
                       class="btn-gold !py-2.5 !px-5 text-xs uppercase tracking-wider font-bold shadow flex-1 text-center inline-flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>Order ($100 / 18,500 ETB)</span>
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

{{-- SECTION 2: VERIFIED BANK ACCOUNT DETAILS & PAYMENT GUIDE --}}
<section class="py-16 bg-surface-card border-b border-surface-border">
    <div class="container-institutional max-w-5xl mx-auto">
        
        <div class="text-center space-y-2 mb-10">
            <span class="text-xs font-extrabold uppercase tracking-widest text-gold-600 block">Verified Assembly Accounts</span>
            <h2 class="font-serif font-extrabold text-2xl sm:text-3xl text-primary-950">
                Official Bank Settlement Information
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 max-w-2xl mx-auto">
                Customers acquire books via direct bank transfer or deposit. After making your transfer, navigate to the book's detail page and upload your payment receipt screenshot.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- Ethiopian Birr (CBE) --}}
            <div class="bg-white rounded-3xl p-6 border-2 border-amber-300 shadow-sm space-y-3">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="text-xl">🇪🇹</span>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block">Domestic Transfer (ETB)</span>
                            <h4 class="font-serif font-bold text-sm sm:text-base text-slate-950">Commercial Bank of Ethiopia</h4>
                        </div>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 font-extrabold text-xs">18,500 ETB</span>
                </div>

                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-amber-900 uppercase font-bold block">Account Number</span>
                        <strong class="text-base sm:text-lg font-mono font-bold text-slate-950 tracking-wider">1000221130905</strong>
                    </div>
                    <button type="button" 
                            onclick="navigator.clipboard.writeText('1000221130905'); alert('CBE Birr Account 1000221130905 copied!');" 
                            class="px-2.5 py-1 rounded bg-amber-200 hover:bg-amber-300 text-amber-950 font-bold text-xs transition">
                        Copy
                    </button>
                </div>
                <p class="text-[11px] text-slate-600">
                    <strong>Account Name:</strong> Naath Nuer Leadership Global Assembly &bull; <strong>Telebirr:</strong> +251 956 364 099
                </p>
            </div>

            {{-- Foreign Currency (USD) --}}
            <div class="bg-white rounded-3xl p-6 border-2 border-primary-300 shadow-sm space-y-3">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="text-xl">🌐</span>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block">International / USD Transfer</span>
                            <h4 class="font-serif font-bold text-sm sm:text-base text-slate-950">Commercial Bank of Ethiopia (USD)</h4>
                        </div>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full bg-primary-100 text-primary-900 font-extrabold text-xs">$100 USD</span>
                </div>

                <div class="p-3 bg-blue-50 rounded-xl border border-blue-200 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-primary-900 uppercase font-bold block">USD Account Number</span>
                        <strong class="text-base sm:text-lg font-mono font-bold text-slate-950 tracking-wider">1000811061631</strong>
                    </div>
                    <button type="button" 
                            onclick="navigator.clipboard.writeText('1000811061631'); alert('CBE USD Account 1000811061631 copied!');" 
                            class="px-2.5 py-1 rounded bg-primary-200 hover:bg-primary-300 text-primary-950 font-bold text-xs transition">
                        Copy
                    </button>
                </div>
                <p class="text-[11px] text-slate-600">
                    <strong>Account Name:</strong> Naath Nuer Leadership Global Assembly &bull; <strong>SWIFT:</strong> CBETETAA
                </p>
            </div>

        </div>

        {{-- Verification Process Note --}}
        <div class="mt-6 p-4 bg-amber-50 rounded-2xl border border-amber-300/80 text-xs text-amber-950 flex items-start gap-3">
            <span class="text-lg">ℹ️</span>
            <div>
                <strong>Manual Verification Protocol:</strong>
                All book orders undergo manual review by the Secretariat finance desk upon receipt upload. No automated PDF download is provided. Customers receive their publication through physical delivery or coordinated personal dispatch.
            </div>
        </div>

    </div>
</section>

{{-- SECTION 3: LIBRARY OBJECTIVES (The 5 Core Mandates) --}}
<section class="py-16 sm:py-20 bg-white border-b border-surface-border">
    <div class="container-institutional">
        
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-xs font-extrabold uppercase tracking-widest text-gold-600 block">Constitutional Charter</span>
            <h2 class="font-serif font-extrabold text-2xl sm:text-3xl text-primary-950 mt-1">
                Library Objectives & Mandate
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-2">
                The institutional mission guiding the collection, preservation, and global dissemination of the Assembly's royal and scholarly writings.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
            
            <div class="bg-surface-card rounded-2xl p-6 border border-surface-border shadow-sm text-center flex flex-col items-center justify-between space-y-3 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-gold-700 flex items-center justify-center font-serif font-extrabold text-lg border border-gold-200">
                    01
                </div>
                <h4 class="font-serif font-bold text-sm text-primary-950">Preserve Publications</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Preserve literary and historical publications for current and future generations.
                </p>
            </div>

            <div class="bg-surface-card rounded-2xl p-6 border border-surface-border shadow-sm text-center flex flex-col items-center justify-between space-y-3 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-primary-50 text-primary-700 flex items-center justify-center font-serif font-extrabold text-lg border border-primary-200">
                    02
                </div>
                <h4 class="font-serif font-bold text-sm text-primary-950">Promote Knowledge</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Promote education, scholarly research, and cultural understanding across communities.
                </p>
            </div>

            <div class="bg-surface-card rounded-2xl p-6 border border-surface-border shadow-sm text-center flex flex-col items-center justify-between space-y-3 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center font-serif font-extrabold text-lg border border-purple-200">
                    03
                </div>
                <h4 class="font-serif font-bold text-sm text-primary-950">Document Heritage</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Document the royal, ancestral, and dynastic heritage of the Solomonic lineages.
                </p>
            </div>

            <div class="bg-surface-card rounded-2xl p-6 border border-surface-border shadow-sm text-center flex flex-col items-center justify-between space-y-3 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-serif font-extrabold text-lg border border-emerald-200">
                    04
                </div>
                <h4 class="font-serif font-bold text-sm text-primary-950">Provide Book Access</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Provide access to the author's published books through verified physical and digital distribution.
                </p>
            </div>

            <div class="bg-surface-card rounded-2xl p-6 border border-surface-border shadow-sm text-center flex flex-col items-center justify-between space-y-3 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-700 flex items-center justify-center font-serif font-extrabold text-lg border border-sky-200">
                    05
                </div>
                <h4 class="font-serif font-bold text-sm text-primary-950">Digital Collection</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Establish a permanent digital literary collection accessible to scholars worldwide.
                </p>
            </div>

        </div>

    </div>
</section>

{{-- SECTION 4: CALL TO ACTION (Conference Connection) --}}
<section class="py-16 bg-gradient-to-r from-primary-950 via-primary-900 to-primary-950 text-white text-center border-t border-gold-500/30">
    <div class="container-institutional max-w-3xl mx-auto">
        <span class="text-xs font-extrabold uppercase tracking-widest text-gold-400 bg-gold-500/10 px-3 py-1 rounded-full border border-gold-500/30">
            December 12, 2026 &bull; Addis Ababa, Ethiopia
        </span>
        <h3 class="font-serif font-extrabold text-2xl sm:text-3xl lg:text-4xl text-white mt-4">
            Meet the Author & Obtain Signed Copies
        </h3>
        <p class="text-sm text-slate-300 mt-3 leading-relaxed">
            Special book signing sessions with Dr. Rebecca Nyajesus Nyayecu Duen Elect of God will be held during the General Conference 2026 at Adwa Victory Memorial Hall.
        </p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('conference.register') }}" class="btn-gold !py-3.5 !px-8 text-xs uppercase tracking-wider font-bold shadow-lg">
                Register as Delegate &rarr;
            </a>
            <a href="https://wa.me/251956364099?text=Hello%20Secretariat,%20I%20have%20an%20inquiry%20regarding%20the%20Books%20Library" 
               target="_blank" rel="noopener noreferrer" 
               class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl border-2 border-white/40 hover:border-white text-white text-xs uppercase tracking-wider font-bold hover:bg-white/10 transition">
                <span>💬 WhatsApp Secretariat</span>
            </a>
        </div>
    </div>
</section>

@endsection

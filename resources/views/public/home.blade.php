@extends('layouts.public')

@section('title', 'Naath Nuer Leadership Global Assembly | Official Portal & General Conference 2026')
@section('meta_description', 'The official sovereign portal of the Naath Nuer Leadership Global Assembly (NNLGA). Convening the General Conference 2026 on Dec 12 in Addis Ababa under royal patronage, uniting leaders, cultural heritage, and diaspora governance.')
@section('meta_keywords', 'Naath Nuer, Naath Nuer Leadership Global Assembly, NNLGA, General Conference 2026, Addis Ababa Ethiopia, Adwa Victory Memorial Hall, Dr Rebecca Nyajesus Nyayecu Duen, Khoat Chuol Kuoth, Thok Nath, Nuer community, Canaan United Afro States')

@section('content')

    @php
        $confCity = \App\Models\WebsiteSetting::get('conference_city', 'Addis Ababa, Ethiopia');
        $confVenue = \App\Models\WebsiteSetting::get('conference_venue', 'Adwa Victory Memorial Hall');
        $confDate = \App\Models\WebsiteSetting::get('conference_date', 'December 12, 2026');
        $confTitle = \App\Models\WebsiteSetting::get('conference_title', $conference ? $conference->title : 'General Conference 2026');
        $confTheme = \App\Models\WebsiteSetting::get('conference_theme', $conference && $conference->theme ? $conference->theme : 'One People, One Purpose, A Stronger Naath Nuer Community');
        $venueText = !empty($confVenue) ? "{$confVenue}, {$confCity}" : "Adwa Victory Memorial Hall, {$confCity}";

        // Dynamic auto-expiry: countdown automatically retires 13 days after convening
        $targetDateCarbon = ($conference && $conference->start_date)
            ? \Carbon\Carbon::parse($conference->start_date)
            : \Carbon\Carbon::parse('2026-12-12 09:00:00');
        $targetIsoDate = $targetDateCarbon->toIso8601String();
        $cutoffDate = $targetDateCarbon->copy()->addDays(13);
        $showCountdown = now()->lt($cutoffDate) && $conference && $conference->status === 'upcoming';
    @endphp

    {{-- ========================================================================= --}}
    {{-- 1. BRIGHT, MAJESTIC HERO SECTION (Light Ivory Canvas, Royal Blue & Gold) --}}
    {{-- ========================================================================= --}}
    <section
        class="relative bg-gradient-to-b from-[#FDFBF7] via-[#F8FAFD] to-white pt-10 pb-16 lg:pt-14 lg:pb-24 overflow-hidden border-b border-slate-200/80">
        {{-- Subtle Ambient Radial Glow --}}
        <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] bg-gradient-to-b from-amber-100/50 via-blue-50/30 to-transparent blur-3xl pointer-events-none -z-10">
        </div>
        <div class="absolute top-20 right-0 w-96 h-96 bg-gold-200/30 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="container-institutional">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

                {{-- Left Column: Impactful Institutional Message & CTAs --}}
                <div class="lg:col-span-7 space-y-6 text-left">

                    {{-- Official Emblem & Assembly Badge --}}
                    <div
                        class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white border border-amber-300/80 text-primary-900 text-xs font-bold tracking-wide shadow-sm">
                        <img src="{{ asset('images/logo.png') }}" alt="NNLGA Emblem"
                            class="w-6 h-6 rounded-full object-contain">
                        <span class="text-gold-700 font-extrabold uppercase tracking-wider text-[11px]">Official
                            Institutional Portal</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-600 text-[11px]">Addis Ababa &bull; Worldwide</span>
                    </div>

                    {{-- Hero Headline with Refined Typography --}}
                    <h1
                        class="text-3xl sm:text-5xl lg:text-5xl font-serif font-bold text-slate-950 tracking-tight leading-[1.15]">
                        United in Leadership.
                        <span class="block font-serif font-normal text-2xl sm:text-4xl text-primary-700 mt-1">
                            Connected Through Heritage.
                        </span>
                        <span class="block font-serif font-extrabold text-2xl sm:text-4xl text-gradient-gold mt-1">
                            Working for a Stronger Future.
                        </span>
                    </h1>

                    {{-- Value Proposition --}}
                    <p class="text-sm sm:text-base text-slate-600 max-w-2xl leading-relaxed">
                        The sovereign global assembly uniting community leaders, elders, diaspora constituencies, scholars,
                        and international partners for principled governance, Thok Nath cultural preservation, and
                        sustainable community advancement.
                    </p>

                    {{-- Action CTAs --}}
                    <div class="flex flex-col sm:flex-row items-center gap-3.5 pt-2">
                        <a href="{{ route('conference') }}"
                            class="btn-gold !py-3.5 !px-8 text-xs font-bold uppercase tracking-wider w-full sm:w-auto shadow-xl">
                            Register for Conference &rarr;
                        </a>
                        <a href="#ticket-tiers"
                            class="btn-outline-institutional !py-3.5 !px-7 text-xs font-bold uppercase tracking-wider w-full sm:w-auto flex items-center justify-center gap-2">
                            <span>🎟️</span> View Official Ticket Tiers
                        </a>
                    </div>

                    {{-- Key Fact Ribbon (Light Cards) --}}
                    <div class="pt-4 grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                        <div class="p-3 bg-white rounded-xl border border-slate-200/90 shadow-sm flex items-center gap-2.5">
                            <div
                                class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                📅
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">General Convening</span>
                                <strong class="text-slate-900 text-xs">{{ $confDate }}</strong>
                            </div>
                        </div>

                        <div class="p-3 bg-white rounded-xl border border-slate-200/90 shadow-sm flex items-center gap-2.5">
                            <div
                                class="w-8 h-8 rounded-lg bg-blue-50 text-primary-700 flex items-center justify-center shrink-0">
                                📍
                            </div>
                            <div class="truncate">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Host Location</span>
                                <strong class="text-slate-900 text-xs truncate block">{{ $confCity }}</strong>
                            </div>
                        </div>

                        <a href="{{ route('membership.apply') }}"
                            class="p-3 bg-gradient-to-br from-amber-50/80 to-amber-100/40 rounded-xl border border-amber-300/80 shadow-sm flex items-center gap-2.5 col-span-2 sm:col-span-1 hover:border-gold-500 transition group">
                            <div
                                class="w-8 h-8 rounded-lg bg-gold-500 text-slate-950 flex items-center justify-center font-bold text-xs shrink-0 group-hover:scale-110 transition-transform">
                                ✓
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-gold-800 block">Assembly Registry</span>
                                <strong class="text-primary-950 text-xs group-hover:underline">Join Assembly &rarr;</strong>
                            </div>
                        </a>
                    </div>

                </div>

                {{-- Right Column: Stunning Multi-Layered Royal Image & Poster Composition --}}
                <div class="lg:col-span-5 relative space-y-4">

                    {{-- Decorative Backdrop Elements --}}
                    <div
                        class="absolute -top-6 -left-6 w-72 h-72 bg-gradient-to-tr from-amber-200/40 to-blue-200/30 rounded-3xl blur-2xl -z-10">
                    </div>
                    <div class="absolute -bottom-8 -right-8 w-60 h-60 bg-gold-300/30 rounded-full blur-xl -z-10"></div>

                    {{-- Main Feature Card: Her Majesty Empress Dr. Rebecca Nyajesus Nyayecu Duen --}}
                    <div
                        class="relative bg-white p-3 sm:p-4 rounded-3xl border-2 border-amber-300/80 shadow-2xl overflow-hidden group">
                        <div class="relative h-[340px] sm:h-[390px] rounded-2xl overflow-hidden bg-slate-950">
                            <img src="{{ asset('images/client/image30.jpeg') }}"
                                alt="Founder & President Dr. Rebecca Nyajesus Nyayecu Duen"
                                class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700">

                            {{-- Subtle Bottom Gradient Vignette for Text Legibility --}}
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent">
                            </div>

                            {{-- Text Overlay on Photo --}}
                            <div class="absolute bottom-4 left-4 right-4 text-white space-y-1">
                                <span
                                    class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gold-400 text-slate-950">
                                    Founder & President
                                </span>
                                <h3 class="font-serif font-bold text-lg sm:text-xl text-white leading-tight">
                                    Dr. Rebecca Nyajesus Nyayecu Duen
                                </h3>
                                <p class="text-[11px] text-amber-200">
                                    Elect of God &bull; Ph.D. in Leadership and Global Development
                                </p>
                            </div>
                        </div>



                        {{-- Floating Badge: Assembly Seal --}}
                        <div class="absolute -top-3 -right-3 bg-white p-1 rounded-full shadow-xl border-2 border-gold-400">
                            <img src="{{ asset('images/client/image15.jpeg') }}" alt="Official Assembly Seal"
                                class="w-14 h-14 rounded-full object-contain">
                        </div>

                    </div>

                    {{-- Prominent Official Poster Quick-Card Docked in Hero --}}
                    <div
                        class="bg-gradient-to-r from-amber-50 via-white to-blue-50 p-3.5 rounded-2xl border border-amber-300/90 shadow-lg flex items-center justify-between gap-3 group hover:border-gold-500 transition">
                        <div class="flex items-center gap-3">
                            <div class="relative w-16 h-12 rounded-lg overflow-hidden border border-amber-300 shrink-0 cursor-pointer shadow"
                                @click="openLightbox('{{ asset('images/conference-official-poster-2026.jpg') }}', 'Official General Conference Convocation & Ticket Categories Poster')">
                                <img src="{{ asset('images/conference-official-poster-2026.jpg') }}" alt="Official Poster"
                                    class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                                <span
                                    class="absolute inset-0 bg-slate-900/20 flex items-center justify-center text-white text-[10px]">🔍</span>
                            </div>
                            <div>
                                <span
                                    class="text-[9px] font-extrabold uppercase tracking-wider text-gold-800 bg-gold-200/80 px-2 py-0.5 rounded-full inline-block">Official
                                    Convocation Poster</span>
                                <strong class="text-xs font-serif font-bold text-slate-950 block mt-0.5">8 Official Ticket
                                    Categories & Prices</strong>
                                <span class="text-[10px] text-slate-500 block">Adwa Victory Memorial Hall &bull; Dec 12,
                                    2026</span>
                            </div>
                        </div>
                        <a href="#ticket-tiers"
                            class="shrink-0 p-2 rounded-xl bg-gold-500 text-slate-950 font-bold hover:bg-gold-400 transition text-xs shadow"
                            title="View Ticket Tiers">
                            &darr;
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 2. VIDEO SECTION IMMEDIATELY AFTER HERO (Sophisticated Glowing Frame) --}}
    {{-- ========================================================================= --}}
    <section class="py-16 sm:py-20 bg-[#F6F8FC] border-b border-slate-200/80 relative overflow-hidden">

        {{-- Ambient Light Accents --}}
        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[400px] bg-gradient-to-r from-amber-200/20 via-blue-200/20 to-amber-200/20 blur-3xl pointer-events-none -z-10">
        </div>

        <div class="container-institutional">

            {{-- Section Header --}}
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-10">
                <div
                    class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white border border-amber-300/80 text-xs font-bold text-gold-800 shadow-sm uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                    <span>Official Institutional Address & Assembly Overview</span>
                </div>

                <h2 class="text-2xl sm:text-4xl font-serif font-bold text-slate-950 leading-tight">
                    Witness the Vision, Dignity & Historic Convocation of the Naath Nuer Nation
                </h2>

                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Watch the official keynote presentation by Founder and President Dr. Rebecca Nyajesus Nyayecu Duen
                    detailing the sovereign convening, cultural heritage, and international partnerships guiding the
                    December 12, 2026 General Conference.
                </p>
            </div>

            {{-- Video Container with Refined Animated Glowing Border --}}
            <div class="max-w-4xl mx-auto">
                <div class="glowing-border-frame">
                    <div class="glowing-border-inner aspect-video relative group">

                        {{-- Responsive Video Element --}}
                        <video id="assemblyOverviewVideo" controls playsinline preload="metadata"
                            poster="{{ asset('images/video-poster.jpg') }}"
                            class="w-full h-full object-cover rounded-[1.55rem]">
                            <source src="{{ asset('videos/assembly-overview.mp4') }}" type="video/mp4">
                            Your browser does not support HTML5 video.
                        </video>

                    </div>
                </div>

                {{-- Context & Highlights Cards Below Video --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">

                    <div
                        class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-sm flex items-start gap-3 hover:border-gold-400 transition">
                        <div
                            class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 font-bold text-base">
                            🏛️
                        </div>
                        <div>
                            <strong class="text-xs font-bold text-slate-900 block">Presidential Address</strong>
                            <p class="text-[11px] text-slate-500 leading-relaxed mt-0.5">Keynote by Dr. Rebecca Nyajesus
                                Nyayecu Duen on governance & diaspora unity.</p>
                        </div>
                    </div>

                    <div
                        class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-sm flex items-start gap-3 hover:border-gold-400 transition">
                        <div
                            class="w-9 h-9 rounded-xl bg-blue-50 text-primary-700 flex items-center justify-center shrink-0 font-bold text-base">
                            🤝
                        </div>
                        <div>
                            <strong class="text-xs font-bold text-slate-900 block">Sovereign Unity</strong>
                            <p class="text-[11px] text-slate-500 leading-relaxed mt-0.5">Royal covenant, Council of Elders,
                                and regional governance cooperation.</p>
                        </div>
                    </div>

                    <div
                        class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-sm flex items-start gap-3 hover:border-gold-400 transition">
                        <div
                            class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 font-bold text-base">
                            🌍
                        </div>
                        <div>
                            <strong class="text-xs font-bold text-slate-900 block">Addis Ababa 2026</strong>
                            <p class="text-[11px] text-slate-500 leading-relaxed mt-0.5">300+ international delegates
                                convening on December 12, 2026.</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>


    {{-- ========================================================================= --}}
    {{-- 3. UPCOMING EVENT PRIORITY: GENERAL CONFERENCE 2026 (Prominent & Bright) --}}
    {{-- ========================================================================= --}}
    @if($conference)
        <section class="py-16 sm:py-20 bg-white border-b border-slate-200/80">
            <div class="container-institutional">

                {{-- High-Priority Event Showcase Canvas --}}
                <div
                    class="bg-gradient-to-br from-[#FFFDF9] via-white to-[#F6F9FF] rounded-3xl border-2 border-amber-300/80 shadow-2xl p-6 sm:p-10 lg:p-12 relative overflow-hidden">

                    {{-- Watermark --}}
                    <div class="absolute -right-12 -bottom-12 opacity-5 pointer-events-none">
                        <img src="{{ asset('images/logo.png') }}" class="w-96 h-96 object-contain" alt="">
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center relative z-10">

                        {{-- Left Side: Event Details & Action --}}
                        <div class="lg:col-span-7 space-y-5">

                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-gold-400 text-slate-950 shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-slate-950 animate-ping"></span>
                                    Priority Event
                                </span>
                                <span class="text-xs font-semibold text-slate-500">First Annual Plenary Convening</span>
                            </div>

                            <h2 class="text-2xl sm:text-4xl font-serif font-bold text-slate-950 leading-tight">
                                {{ $conference->title }}
                            </h2>

                            {{-- Venue & Date Badges --}}
                            <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
                                <div
                                    class="flex items-center gap-2 bg-amber-50 px-3.5 py-2 rounded-xl border border-amber-200 text-amber-900">
                                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ $confDate }}</span>
                                </div>
                                <div
                                    class="flex items-center gap-2 bg-blue-50 px-3.5 py-2 rounded-xl border border-blue-200 text-primary-900">
                                    <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    </svg>
                                    <span>{{ $venueText }}</span>
                                </div>
                                <div
                                    class="flex items-center gap-2 bg-emerald-50 px-3.5 py-2 rounded-xl border border-emerald-200 text-emerald-900">
                                    <span>👥 300+ Expected Delegates</span>
                                </div>
                            </div>

                            <div class="p-4 bg-white rounded-2xl border border-slate-200 shadow-sm space-y-1">
                                <span class="text-[11px] font-bold text-gold-700 uppercase tracking-wider block">Official
                                    Conference Theme:</span>
                                <p class="font-serif italic text-sm text-slate-800">
                                    &ldquo;{{ $confTheme }}&rdquo;
                                </p>
                            </div>

                            {{-- Call to Actions --}}
                            <div class="flex flex-wrap items-center gap-3 pt-2">
                                <a href="{{ route('conference') }}"
                                    class="btn-gold !py-3.5 !px-8 text-xs font-bold uppercase tracking-wider shadow-lg">
                                    Register as Delegate &rarr;
                                </a>
                                <a href="{{ route('conference') }}" class="btn-secondary !py-3.5 !px-6 text-xs font-bold">
                                    View Conference Details
                                </a>
                                <a href="{{ route('partnerships') }}"
                                    class="text-xs font-bold text-primary-700 hover:text-gold-600 underline pl-2">
                                    Sponsorship Tiers &rarr;
                                </a>
                            </div>

                        </div>

                        {{-- Right Side: Dynamic Luxury Countdown & Visual Banner --}}
                        <div class="lg:col-span-5 space-y-6">

                            {{-- Countdown Component --}}
                            @if($showCountdown)
                                <div class="bg-white p-6 rounded-2xl border border-amber-200/90 shadow-lg text-center space-y-4"
                                    x-data="{
                                                                 target: new Date('{{ $targetIsoDate }}').getTime(),
                                                                 now: new Date().getTime(),
                                                                 days: 0, hours: 0, minutes: 0, seconds: 0,
                                                                 isPast: false,
                                                                 init() {
                                                                     this.update();
                                                                     setInterval(() => { this.update(); }, 1000);
                                                                 },
                                                                 update() {
                                                                     this.now = new Date().getTime();
                                                                     let diff = this.target - this.now;
                                                                     if (diff <= 0) {
                                                                         this.isPast = true;
                                                                     } else {
                                                                         this.days = Math.floor(diff / (1000 * 60 * 60 * 24));
                                                                         this.hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                                                         this.minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                                                                         this.seconds = Math.floor((diff % (1000 * 60)) / 1000);
                                                                     }
                                                                 }
                                                             }">

                                    <div class="flex items-center justify-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-gold-500 animate-pulse"></span>
                                        <span class="text-xs font-bold uppercase tracking-widest text-slate-700">Official Assembly
                                            Countdown</span>
                                    </div>

                                    {{-- 4 Luminous Countdown Tiles --}}
                                    <div class="grid grid-cols-4 gap-2.5">
                                        <div
                                            class="p-3 bg-gradient-to-b from-amber-50/60 to-white rounded-xl border border-amber-200/90 shadow-sm">
                                            <span class="block text-2xl sm:text-3xl font-serif font-bold text-gold-700"
                                                x-text="days">0</span>
                                            <span class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Days</span>
                                        </div>
                                        <div
                                            class="p-3 bg-gradient-to-b from-amber-50/60 to-white rounded-xl border border-amber-200/90 shadow-sm">
                                            <span class="block text-2xl sm:text-3xl font-serif font-bold text-gold-700"
                                                x-text="hours">0</span>
                                            <span class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Hours</span>
                                        </div>
                                        <div
                                            class="p-3 bg-gradient-to-b from-amber-50/60 to-white rounded-xl border border-amber-200/90 shadow-sm">
                                            <span class="block text-2xl sm:text-3xl font-serif font-bold text-gold-700"
                                                x-text="minutes">0</span>
                                            <span class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Mins</span>
                                        </div>
                                        <div
                                            class="p-3 bg-gradient-to-b from-amber-50/60 to-white rounded-xl border border-amber-200/90 shadow-sm">
                                            <span class="block text-2xl sm:text-3xl font-serif font-bold text-gold-700"
                                                x-text="seconds">0</span>
                                            <span class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Secs</span>
                                        </div>
                                    </div>

                                    <p class="text-[11px] text-slate-500">Accreditation is open for delegates, guests, and media.
                                    </p>
                                </div>
                            @endif

                            {{-- Official Conference Poster Thumbnail --}}
                            <div class="relative rounded-2xl overflow-hidden border border-amber-300/80 shadow-md group cursor-pointer"
                                @click="openLightbox('{{ asset('images/conference-official-poster-2026.jpg') }}', 'Official General Conference Convocation & Ticket Categories Poster')">
                                <img src="{{ asset('images/conference-official-poster-2026.jpg') }}"
                                    alt="General Conference 2026 Poster"
                                    class="w-full h-48 object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-transparent flex items-end justify-between p-4 text-white">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-amber-300 block">Adwa
                                            Victory Memorial Hall &bull; Dec 12, 2026</span>
                                        <strong class="text-xs font-serif font-bold text-white block">Official Convocation &
                                            Ticket Categories</strong>
                                    </div>
                                    <span class="px-2 py-1 bg-gold-400 text-slate-950 rounded-lg text-[10px] font-bold shadow">
                                        Enlarge 🔍
                                    </span>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </section>
    @endif

    {{-- ========================================================================= --}}
    {{-- 3B. OFFICIAL CONVOCATION POSTER & 8 ACCREDITATION TIER CATEGORIES --}}
    {{-- ========================================================================= --}}
    <section id="ticket-tiers"
        class="py-16 sm:py-24 bg-gradient-to-b from-[#FDFBF7] via-white to-[#F6F8FC] border-b border-slate-200/80 relative overflow-hidden">
        {{-- Ambient Royal Accents --}}
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-amber-200/30 rounded-full blur-3xl pointer-events-none -z-10">
        </div>
        <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-blue-100/40 rounded-full blur-3xl pointer-events-none -z-10">
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('gallery') }}" class="btn-gold !py-3.5 !px-8 text-xs uppercase tracking-wider font-bold shadow-md inline-flex items-center gap-2">
                <span>View Complete Visual Archive & Official Seals Directory</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="container-institutional space-y-12">

            {{-- Section Header --}}
            <div class="text-center max-w-4xl mx-auto space-y-4">
                <div
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-amber-300 text-xs font-bold text-gold-800 shadow-sm uppercase tracking-wider">
                    <span class="text-gold-600">⚖️</span>
                    <span>Official General Conference Convocation & Accreditation Tiers</span>
                    <span class="text-gold-600">👑</span>
                </div>

                <h2 class="text-2xl sm:text-4xl lg:text-5xl font-serif font-bold text-slate-950 leading-tight">
                    Official Ticket Categories, Seating & Privileges
                </h2>

                <p class="text-xs sm:text-sm text-slate-600 max-w-3xl mx-auto leading-relaxed">
                    Under the Distinguished Patronage of <strong>Her Divineness Majesty Queen of Kings Empress Nyajesus
                        Nyayecu Elect of God</strong> and the Government of the <strong>Kingdom of Canaan United Afro
                        States</strong>. Convening on <strong>December 12, 2026</strong> at <strong>Adwa Victory Memorial
                        Hall, Addis Ababa, Ethiopia</strong>.
                </p>
            </div>

            {{-- Master Poster Visual Showcase with Expandable Lightbox --}}
            <div
                class="max-w-5xl mx-auto bg-white p-3 sm:p-5 rounded-3xl border-2 border-amber-300/80 shadow-2xl overflow-hidden group">
                <div class="relative rounded-2xl overflow-hidden bg-slate-950 cursor-pointer"
                    @click="openLightbox('{{ asset('images/conference-official-poster-2026.jpg') }}', 'Naath Nuer Leadership Global Assembly — Official General Conference Poster & Ticket Categories')">
                    <img src="{{ asset('images/conference-official-poster-2026.jpg') }}"
                        alt="Official General Conference Poster and Ticket Categories"
                        class="w-full h-auto object-cover group-hover:scale-[1.02] transition-transform duration-500">

                    {{-- Interactive Hover Overlay --}}
                    <div
                        class="absolute inset-0 bg-slate-950/20 group-hover:bg-slate-950/40 transition-colors flex items-center justify-center opacity-0 group-hover:opacity-100">
                        <span
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gold-500 text-slate-950 font-bold text-xs uppercase tracking-wider shadow-2xl">
                            <span>🔍</span> Click to Expand Full Master Poster in High Definition
                        </span>
                    </div>
                </div>

                <div
                    class="p-4 sm:p-5 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs bg-gradient-to-r from-amber-50/70 via-white to-blue-50/70 rounded-2xl mt-3 border border-amber-200/70">
                    <div class="flex items-center gap-3 text-left">
                        <span class="text-2xl">🏛️</span>
                        <div>
                            <strong class="text-slate-900 block font-serif text-sm">Adwa Victory Memorial Hall &bull; Addis
                                Ababa, Ethiopia</strong>
                            <span class="text-slate-500 text-[11px]">One Assembly &bull; One Leadership &bull; One
                                Future!</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ asset('images/conference-official-poster-2026.jpg') }}"
                            download="NNLGA-General-Conference-Official-Poster-2026.jpg"
                            class="btn-outline-institutional !text-xs !py-2 !px-4">
                            Download Official Poster &darr;
                        </a>
                        <a href="{{ route('conference.register') }}" class="btn-gold !text-xs !py-2 !px-5 shadow">
                            Accredit Now &rarr;
                        </a>
                    </div>
                </div>
            </div>

            {{-- 8 Official Ticket Category Cards (Matching the Official Poster Exactly) --}}
            <div class="space-y-4">
                <div class="text-center max-w-xl mx-auto space-y-1">
                    <h3 class="font-serif font-bold text-xl sm:text-2xl text-slate-900">
                        8 Official Accreditation Tiers & Dual Currency Rates
                    </h3>
                    <p class="text-xs text-slate-500">
                        Select your designation below to initiate delegate credentials and security clearance.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    {{-- 1. VVIP (Sovereign Leaders) --}}
                    <div
                        class="bg-white rounded-3xl border-2 border-amber-400 shadow-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between overflow-hidden group">
                        <div
                            class="bg-gradient-to-r from-amber-600 via-yellow-500 to-amber-600 text-slate-950 p-4 text-center">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest block text-slate-900/80">Tier
                                01</span>
                            <h4 class="font-serif font-extrabold text-xl tracking-tight text-slate-950">VVIP</h4>
                            <span class="text-[11px] font-bold uppercase tracking-wider block">Sovereign Leaders</span>
                        </div>

                        <div class="p-5 space-y-4 flex-1 flex flex-col justify-between text-xs">
                            <div class="space-y-3">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Target
                                        Constituents</span>
                                    <p class="text-slate-800 font-medium leading-relaxed mt-0.5">
                                        Heads of State & Government, Kings & Queens, Emperors & Monarchs, Presidents &
                                        Vice-Presidents.
                                    </p>
                                </div>

                                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200">
                                    <span
                                        class="text-[10px] font-bold text-amber-900 uppercase tracking-wider block">Premium
                                        Privileges:</span>
                                    <p class="text-amber-950 font-bold text-xs mt-0.5">
                                        Front-Row Seating, VIP Reception, Protocol Support.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 text-center space-y-2">
                                <div class="space-y-0.5">
                                    <span class="text-xl sm:text-2xl font-serif font-extrabold text-slate-950 block">USD
                                        5,000</span>
                                    <span class="text-xs font-bold text-amber-800 block">ETB 925,000</span>
                                </div>
                                <a href="{{ route('conference.register') }}?category=VVIP"
                                    class="btn-gold !py-2.5 w-full text-center text-xs font-bold uppercase tracking-wider block shadow">
                                    Register as VVIP &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 2. VIP (Government & Diplomatic Leaders) --}}
                    <div
                        class="bg-white rounded-3xl border-2 border-blue-600 shadow-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between overflow-hidden group">
                        <div class="bg-gradient-to-r from-blue-900 via-primary-700 to-blue-900 text-white p-4 text-center">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest block text-blue-200">Tier
                                02</span>
                            <h4 class="font-serif font-extrabold text-xl tracking-tight text-white">VIP</h4>
                            <span class="text-[11px] font-bold uppercase tracking-wider block text-blue-100">Government &
                                Diplomatic</span>
                        </div>

                        <div class="p-5 space-y-4 flex-1 flex flex-col justify-between text-xs">
                            <div class="space-y-3">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Target
                                        Constituents</span>
                                    <p class="text-slate-800 font-medium leading-relaxed mt-0.5">
                                        Prime Ministers, Cabinet Ministers, Ambassadors, Speakers of Parliament.
                                    </p>
                                </div>

                                <div class="p-3 bg-blue-50 rounded-xl border border-blue-200">
                                    <span class="text-[10px] font-bold text-primary-900 uppercase tracking-wider block">VIP
                                        Privileges:</span>
                                    <p class="text-primary-950 font-bold text-xs mt-0.5">
                                        VIP Seating, Priority Access.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 text-center space-y-2">
                                <div class="space-y-0.5">
                                    <span class="text-xl sm:text-2xl font-serif font-extrabold text-slate-950 block">USD
                                        2,000</span>
                                    <span class="text-xs font-bold text-primary-800 block">ETB 370,000</span>
                                </div>
                                <a href="{{ route('conference.register') }}?category=VIP"
                                    class="btn-primary-blue !py-2.5 w-full text-center text-xs font-bold uppercase tracking-wider block shadow">
                                    Register as VIP &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 3. GOLD (Traditional & Community Leaders) --}}
                    <div
                        class="bg-white rounded-3xl border-2 border-emerald-600 shadow-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between overflow-hidden group">
                        <div
                            class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-emerald-800 text-white p-4 text-center">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest block text-emerald-200">Tier
                                03</span>
                            <h4 class="font-serif font-extrabold text-xl tracking-tight text-white">GOLD</h4>
                            <span class="text-[11px] font-bold uppercase tracking-wider block text-emerald-100">Traditional
                                & Community</span>
                        </div>

                        <div class="p-5 space-y-4 flex-1 flex flex-col justify-between text-xs">
                            <div class="space-y-3">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Target
                                        Constituents</span>
                                    <p class="text-slate-800 font-medium leading-relaxed mt-0.5">
                                        Paramount Chiefs, Traditional Kings & Queens, Council of Elders, Regional Leaders.
                                    </p>
                                </div>

                                <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200">
                                    <span
                                        class="text-[10px] font-bold text-emerald-900 uppercase tracking-wider block">Leadership
                                        Privileges:</span>
                                    <p class="text-emerald-950 font-bold text-xs mt-0.5">
                                        Reserved Seating.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 text-center space-y-2">
                                <div class="space-y-0.5">
                                    <span class="text-xl sm:text-2xl font-serif font-extrabold text-slate-950 block">USD
                                        1,000</span>
                                    <span class="text-xs font-bold text-emerald-800 block">ETB 185,000</span>
                                </div>
                                <a href="{{ route('conference.register') }}?category=Gold"
                                    class="bg-emerald-700 hover:bg-emerald-800 text-white !py-2.5 w-full text-center text-xs font-bold uppercase tracking-wider block rounded-xl shadow transition">
                                    Register as Gold &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 4. WHITE (Special Guests) --}}
                    <div
                        class="bg-white rounded-3xl border-2 border-slate-300 shadow-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between overflow-hidden group">
                        <div
                            class="bg-gradient-to-r from-slate-200 via-slate-100 to-slate-200 text-slate-900 p-4 text-center border-b border-slate-300">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest block text-slate-500">Tier
                                04</span>
                            <h4 class="font-serif font-extrabold text-xl tracking-tight text-slate-950">WHITE</h4>
                            <span class="text-[11px] font-bold uppercase tracking-wider block text-slate-700">Special
                                Guests</span>
                        </div>

                        <div class="p-5 space-y-4 flex-1 flex flex-col justify-between text-xs">
                            <div class="space-y-3">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Target
                                        Constituents</span>
                                    <p class="text-slate-800 font-medium leading-relaxed mt-0.5">
                                        Academics, Researchers, Humanitarian Partners, Invited Personalities.
                                    </p>
                                </div>

                                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                                    <span class="text-[10px] font-bold text-slate-700 uppercase tracking-wider block">Guest
                                        Privileges:</span>
                                    <p class="text-slate-900 font-bold text-xs mt-0.5">
                                        General Access.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 text-center space-y-2">
                                <div class="space-y-0.5">
                                    <span class="text-xl sm:text-2xl font-serif font-extrabold text-slate-950 block">USD
                                        500</span>
                                    <span class="text-xs font-bold text-slate-600 block">ETB 92,500</span>
                                </div>
                                <a href="{{ route('conference.register') }}?category=White"
                                    class="bg-slate-800 hover:bg-slate-950 text-white !py-2.5 w-full text-center text-xs font-bold uppercase tracking-wider block rounded-xl shadow transition">
                                    Register as Guest &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 5. BLUE (Official Delegation) --}}
                    <div
                        class="bg-white rounded-3xl border-2 border-sky-500 shadow-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between overflow-hidden group">
                        <div class="bg-gradient-to-r from-sky-600 via-sky-500 to-sky-600 text-white p-4 text-center">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest block text-sky-200">Tier
                                05</span>
                            <h4 class="font-serif font-extrabold text-xl tracking-tight text-white">BLUE</h4>
                            <span class="text-[11px] font-bold uppercase tracking-wider block text-sky-100">Official
                                Delegation</span>
                        </div>

                        <div class="p-5 space-y-4 flex-1 flex flex-col justify-between text-xs">
                            <div class="space-y-3">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Target
                                        Constituents</span>
                                    <p class="text-slate-800 font-medium leading-relaxed mt-0.5">
                                        Country Representatives, International Delegates, Assembly Members, Institutional
                                        Representatives.
                                    </p>
                                </div>

                                <div class="p-3 bg-sky-50 rounded-xl border border-sky-200">
                                    <span
                                        class="text-[10px] font-bold text-sky-900 uppercase tracking-wider block">Delegation
                                        Privileges:</span>
                                    <p class="text-sky-950 font-bold text-xs mt-0.5">
                                        Conference Access.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 text-center space-y-2">
                                <div class="space-y-0.5">
                                    <span class="text-xl sm:text-2xl font-serif font-extrabold text-slate-950 block">USD
                                        300</span>
                                    <span class="text-xs font-bold text-sky-800 block">ETB 55,500</span>
                                </div>
                                <a href="{{ route('conference.register') }}?category=Blue"
                                    class="bg-sky-600 hover:bg-sky-700 text-white !py-2.5 w-full text-center text-xs font-bold uppercase tracking-wider block rounded-xl shadow transition">
                                    Register as Delegate &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 6. GREEN (Religious & Spiritual Leaders) --}}
                    <div
                        class="bg-white rounded-3xl border-2 border-teal-600 shadow-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between overflow-hidden group">
                        <div class="bg-gradient-to-r from-teal-700 via-emerald-600 to-teal-700 text-white p-4 text-center">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest block text-teal-200">Tier
                                06</span>
                            <h4 class="font-serif font-extrabold text-xl tracking-tight text-white">GREEN</h4>
                            <span class="text-[11px] font-bold uppercase tracking-wider block text-teal-100">Religious &
                                Spiritual</span>
                        </div>

                        <div class="p-5 space-y-4 flex-1 flex flex-col justify-between text-xs">
                            <div class="space-y-3">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Target
                                        Constituents</span>
                                    <p class="text-slate-800 font-medium leading-relaxed mt-0.5">
                                        Religious Leaders, Chief Rabbis, Bishops & Clergy, Spiritual Representatives.
                                    </p>
                                </div>

                                <div class="p-3 bg-teal-50 rounded-xl border border-teal-200">
                                    <span
                                        class="text-[10px] font-bold text-teal-900 uppercase tracking-wider block">Spiritual
                                        Privileges:</span>
                                    <p class="text-teal-950 font-bold text-xs mt-0.5">
                                        Designated Seating.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 text-center space-y-2">
                                <div class="space-y-0.5">
                                    <span class="text-xl sm:text-2xl font-serif font-extrabold text-slate-950 block">USD
                                        300</span>
                                    <span class="text-xs font-bold text-teal-800 block">ETB 55,500</span>
                                </div>
                                <a href="{{ route('conference.register') }}?category=Green"
                                    class="bg-teal-700 hover:bg-teal-800 text-white !py-2.5 w-full text-center text-xs font-bold uppercase tracking-wider block rounded-xl shadow transition">
                                    Register as Spiritual &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 7. MEDIA (Press & Broadcasting) --}}
                    <div
                        class="bg-white rounded-3xl border-2 border-purple-500 shadow-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between overflow-hidden group">
                        <div
                            class="bg-gradient-to-r from-purple-800 via-purple-700 to-purple-800 text-white p-4 text-center">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest block text-purple-200">Tier
                                07</span>
                            <h4 class="font-serif font-extrabold text-xl tracking-tight text-white">MEDIA</h4>
                            <span class="text-[11px] font-bold uppercase tracking-wider block text-purple-100">Press &
                                Broadcasting</span>
                        </div>

                        <div class="p-5 space-y-4 flex-1 flex flex-col justify-between text-xs">
                            <div class="space-y-3">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Target
                                        Constituents</span>
                                    <p class="text-slate-800 font-medium leading-relaxed mt-0.5">
                                        Journalists, Photographers, Media Teams, Broadcast Crews.
                                    </p>
                                </div>

                                <div class="p-3 bg-purple-50 rounded-xl border border-purple-200">
                                    <span class="text-[10px] font-bold text-purple-900 uppercase tracking-wider block">Media
                                        Access:</span>
                                    <p class="text-purple-950 font-bold text-xs mt-0.5">
                                        Press Briefings.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 text-center space-y-2">
                                <div class="space-y-0.5">
                                    <span class="text-xl sm:text-2xl font-serif font-extrabold text-slate-950 block">USD
                                        200</span>
                                    <span class="text-xs font-bold text-purple-800 block">ETB 37,000</span>
                                </div>
                                <a href="{{ route('conference.register') }}?category=Media"
                                    class="bg-purple-700 hover:bg-purple-800 text-white !py-2.5 w-full text-center text-xs font-bold uppercase tracking-wider block rounded-xl shadow transition">
                                    Apply for Media Pass &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 8. STAFF (Organizing Committee) --}}
                    <div
                        class="bg-white rounded-3xl border-2 border-amber-300 shadow-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between overflow-hidden group">
                        <div class="bg-gradient-to-r from-amber-700 via-amber-600 to-amber-700 text-white p-4 text-center">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest block text-amber-200">Tier
                                08</span>
                            <h4 class="font-serif font-extrabold text-xl tracking-tight text-white">STAFF</h4>
                            <span class="text-[11px] font-bold uppercase tracking-wider block text-amber-100">Organizing
                                Committee</span>
                        </div>

                        <div class="p-5 space-y-4 flex-1 flex flex-col justify-between text-xs">
                            <div class="space-y-3">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Target
                                        Constituents</span>
                                    <p class="text-slate-800 font-medium leading-relaxed mt-0.5">
                                        Secretariat, Protocol Officers, Security Personnel, Logistics Team.
                                    </p>
                                </div>

                                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200">
                                    <span class="text-[10px] font-bold text-amber-900 uppercase tracking-wider block">Staff
                                        Access:</span>
                                    <p class="text-amber-950 font-bold text-xs mt-0.5">
                                        Work Area.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 text-center space-y-2">
                                <div class="space-y-0.5">
                                    <span class="text-xl sm:text-2xl font-serif font-extrabold text-slate-950 block">USD
                                        100</span>
                                    <span class="text-xs font-bold text-amber-800 block">ETB 18,500</span>
                                </div>
                                <a href="{{ route('conference.register') }}?category=Staff"
                                    class="bg-amber-600 hover:bg-amber-700 text-white !py-2.5 w-full text-center text-xs font-bold uppercase tracking-wider block rounded-xl shadow transition">
                                    Staff Accreditation &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Official Payment Options & Secretariat Support Strip --}}
            <div class="bg-white rounded-3xl border-2 border-amber-300/80 p-6 sm:p-8 shadow-xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

                    {{-- Payment Options --}}
                    <div class="lg:col-span-6 space-y-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gold-700 block">
                            Official Payment Options Accepted:
                        </span>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs font-bold">
                            <div
                                class="flex items-center gap-2 p-3 bg-emerald-50 text-emerald-900 rounded-xl border border-emerald-200">
                                <span class="text-emerald-600">✓</span>
                                <span>UAS Gooy (Canaan Currency)</span>
                            </div>
                            <div
                                class="flex items-center gap-2 p-3 bg-blue-50 text-primary-900 rounded-xl border border-blue-200">
                                <span class="text-primary-600">✓</span>
                                <span>Ethiopian Birr (ETB)</span>
                            </div>
                            <div
                                class="flex items-center gap-2 p-3 bg-amber-50 text-amber-900 rounded-xl border border-amber-200">
                                <span class="text-amber-600">✓</span>
                                <span>USD (International)</span>
                            </div>
                        </div>
                    </div>

                    {{-- Registration & Inquiries --}}
                    <div class="lg:col-span-6 flex flex-col sm:flex-row items-center justify-end gap-3 text-xs">
                        <a href="tel:+251956364099"
                            class="w-full sm:w-auto p-3 bg-slate-50 hover:bg-slate-100 rounded-xl border border-slate-200 flex items-center gap-2.5 font-bold text-slate-900 transition">
                            <span class="text-gold-600 text-base">📞</span>
                            <span>+251 956 364 099</span>
                        </a>
                        <a href="https://t.me/+251956364099" target="_blank"
                            class="w-full sm:w-auto p-3 bg-sky-50 hover:bg-sky-100 rounded-xl border border-sky-200 flex items-center gap-2.5 font-bold text-sky-900 transition">
                            <span>✈️</span>
                            <span>Telegram Desk</span>
                        </a>
                        <a href="mailto:conference@canaanuas.org"
                            class="w-full sm:w-auto p-3 bg-amber-50 hover:bg-amber-100 rounded-xl border border-amber-200 flex items-center gap-2.5 font-bold text-amber-900 transition">
                            <span>✉️</span>
                            <span>conference@canaanuas.org</span>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 4. BILATERAL SUMMITS & INTERNATIONAL DIPLOMATIC ENGAGEMENT --}}
    {{-- ========================================================================= --}}
    <section class="py-16 sm:py-20 bg-[#FAFBFD] border-b border-slate-200/80">
        <div class="container-institutional">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

                {{-- Left Side: Bilateral Summit Real Photo --}}
                <div class="lg:col-span-6 relative">
                    <div
                        class="relative bg-white p-3 rounded-3xl border border-amber-300/80 shadow-2xl overflow-hidden group">
                        <div class="h-[360px] sm:h-[420px] rounded-2xl overflow-hidden bg-slate-950">
                            <img src="{{ asset('images/client/image19.jpeg') }}" alt="Bilateral Summit with Dr. Riek Machar"
                                class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700">
                        </div>

                        {{-- Caption Badge --}}
                        <div class="p-4 bg-white text-slate-800 space-y-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-gold-700 block">High-Level
                                Bilateral Summit</span>
                            <h4 class="font-bold text-sm text-slate-900 leading-snug">
                                Empress Dr. Rebecca Nyajesus Nyayecu Duen with H.E. Dr. Riek Machar
                            </h4>
                            <p class="text-xs text-slate-500">First Vice President of the Republic of South Sudan &bull;
                                Sovereign Diplomatic Engagement</p>
                        </div>
                    </div>

                    {{-- Second Overlapping Real Photo: Invited Heads of State & Guests --}}
                    <div
                        class="hidden sm:block absolute -bottom-8 -right-6 w-60 bg-white p-2 rounded-2xl border border-slate-200 shadow-2xl">
                        <img src="{{ asset('images/client/image9.jpeg') }}" alt="Distinguished Invited Guests"
                            class="w-full h-32 object-cover rounded-xl">
                        <span class="block text-[10px] font-bold text-slate-800 mt-1.5 text-center">Invited Heads of State &
                            Dignitaries</span>
                    </div>
                </div>

                {{-- Right Side: Diplomatic Standing & Purpose --}}
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 text-xs font-bold text-gold-700 uppercase tracking-widest">
                        <span>Diplomatic Recognition & Sovereignty</span>
                        <span class="w-8 h-px bg-gold-400"></span>
                    </div>


                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-slate-950 leading-tight">
                        Engaging Regional Governments & International Dignitaries
                    </h2>

                    <p class="text-sm text-slate-600 leading-relaxed">
                        The Naath Nuer Leadership Global Assembly operates at the highest echelon of civic, cultural, and
                        institutional stewardship. Through constructive dialogue with sovereign states, regional
                        administrations in Ethiopia and South Sudan, and the African Union, the Assembly champions peace,
                        reconciliation, and sustainable development.
                    </p>

                    {{-- Key Pillars of Engagement --}}
                    <div class="space-y-3 pt-2 text-xs">
                        <div class="p-3.5 bg-white rounded-xl border border-slate-200 shadow-sm flex items-start gap-3">
                            <div
                                class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center shrink-0 text-xs">
                                ✓</div>
                            <div>
                                <strong class="text-slate-900 block font-bold">Cross-Border Peace & Stability</strong>
                                <span class="text-slate-500 leading-relaxed">Strengthening communal harmony between
                                    Gambella, Ethiopia and Upper Nile, South Sudan.</span>
                            </div>
                        </div>

                        <div class="p-3.5 bg-white rounded-xl border border-slate-200 shadow-sm flex items-start gap-3">
                            <div
                                class="w-6 h-6 rounded-full bg-blue-100 text-primary-800 font-bold flex items-center justify-center shrink-0 text-xs">
                                ✓</div>
                            <div>
                                <strong class="text-slate-900 block font-bold">Heads of State & Diplomatic
                                    Participation</strong>
                                <span class="text-slate-500 leading-relaxed">Invited representation from African leadership,
                                    royal families, and international delegations.</span>
                            </div>
                        </div>

                        <div class="p-3.5 bg-white rounded-xl border border-slate-200 shadow-sm flex items-start gap-3">
                            <div
                                class="w-6 h-6 rounded-full bg-amber-100 text-amber-800 font-bold flex items-center justify-center shrink-0 text-xs">
                                ✓</div>
                            <div>
                                <strong class="text-slate-900 block font-bold">Academic & Leadership Credentials</strong>
                                <span class="text-slate-500 leading-relaxed">Led by scholars and doctorates committed to
                                    institutional accountability.</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 flex items-center gap-4">
                        <a href="{{ route('partnerships') }}"
                            class="btn-primary-blue !text-xs !py-3 !px-6 font-bold uppercase tracking-wider">
                            Institutional Partnerships &rarr;
                        </a>
                        <a href="{{ route('leadership') }}"
                            class="text-xs font-bold text-primary-700 hover:text-gold-600 underline">
                            Meet Assembly Executives &rarr;
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 5. LIVING ANCESTRAL HERITAGE & THE JOURNEY TO GAMBELLA --}}
    {{-- ========================================================================= --}}
    <section class="py-16 sm:py-20 bg-white border-b border-slate-200/80">
        <div class="container-institutional">

            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14">
                <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Historical Identity &
                    Heritage</span>
                <h2 class="text-2xl sm:text-4xl font-serif font-bold text-slate-950">
                    From Ancient Canaan to Ethiopia and Sudan: The Ancestral Journey
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Grounding contemporary leadership in our historical narrative, traditional spiritual pioneers Prophet
                    Nyeguech and Lajor, and the enduring identity of the Naath Nuer people.
                </p>
            </div>

            {{-- 3 Rich Visual Storytelling Panels --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                {{-- Panel 1: Ancient Migration Map & Heritage --}}
                <div
                    class="bg-[#FAFBFD] rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:border-gold-400 hover:shadow-xl transition flex flex-col justify-between group">
                    <div class="relative h-60 overflow-hidden bg-slate-950">
                        <img src="{{ asset('images/client/image11.jpeg') }}" alt="From Canaan to Ethiopia and Sudan"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur-md px-2.5 py-1 rounded-full text-[10px] font-bold text-slate-900 border border-amber-300">
                            12th Century Roots
                        </div>
                    </div>
                    <div class="p-6 space-y-3 flex-1 flex flex-col justify-between">
                        <div class="space-y-2">
                            <h3
                                class="font-serif font-bold text-base text-slate-900 group-hover:text-primary-700 transition">
                                Our Ancestral Origins & Migration
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Documenting the historical migration across Egypt to Sudan and the fertile lands of
                                Ethiopia, establishing enduring communities of faith, courage, and cultural depth.
                            </p>
                        </div>
                        <div class="pt-3 border-t border-slate-200">
                            <span class="text-[11px] font-bold text-gold-700">One People &bull; One History &bull; One
                                Heritage</span>
                        </div>
                    </div>
                </div>

                {{-- Panel 2: Prophet Nyeguech & Lajor's Arrival in Gambella --}}
                <div
                    class="bg-[#FAFBFD] rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:border-gold-400 hover:shadow-xl transition flex flex-col justify-between group">
                    <div class="relative h-60 overflow-hidden bg-slate-950">
                        <img src="{{ asset('images/client/image14.jpeg') }}" alt="Prophet Nyeguech and Lajor in Gambella"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur-md px-2.5 py-1 rounded-full text-[10px] font-bold text-slate-900 border border-amber-300">
                            Gambella, Ethiopia
                        </div>
                    </div>
                    <div class="p-6 space-y-3 flex-1 flex flex-col justify-between">
                        <div class="space-y-2">
                            <h3
                                class="font-serif font-bold text-base text-slate-900 group-hover:text-primary-700 transition">
                                Prophet Nyeguech & Lajor: Sacred Pioneers
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Honoring the historic leadership of Prophet Nyeguech (holy seer and spiritual guide) and
                                warrior-leader Lajor in establishing peaceful settlements in Gambella.
                            </p>
                        </div>
                        <div class="pt-3 border-t border-slate-200">
                            <span class="text-[11px] font-bold text-gold-700">A New Home &bull; A New Chapter</span>
                        </div>
                    </div>
                </div>

                {{-- Panel 3: Journey to Great River Poow --}}
                <div
                    class="bg-[#FAFBFD] rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:border-gold-400 hover:shadow-xl transition flex flex-col justify-between group">
                    <div class="relative h-60 overflow-hidden bg-slate-950">
                        <img src="{{ asset('images/client/image21.jpeg') }}" alt="Journey to Great River Poow"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div
                            class="absolute top-3 left-3 bg-white/90 backdrop-blur-md px-2.5 py-1 rounded-full text-[10px] font-bold text-slate-900 border border-amber-300">
                            River Poow Legacy
                        </div>
                    </div>
                    <div class="p-6 space-y-3 flex-1 flex flex-col justify-between">
                        <div class="space-y-2">
                            <h3
                                class="font-serif font-bold text-base text-slate-900 group-hover:text-primary-700 transition">
                                The River Poow Journey
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                The chronicle of resilience, spiritual devotion, and community preservation across
                                generational rivers, riversides, and regional expanses.
                            </p>
                        </div>
                        <div class="pt-3 border-t border-slate-200">
                            <a href="{{ route('history-heritage') }}"
                                class="text-xs font-bold text-primary-700 hover:text-gold-600 underline">
                                Read Full Heritage Analysis &rarr;
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

        <div class="mt-10 text-center">
            <a href="{{ route('gallery') }}" class="btn-gold !py-3.5 !px-8 text-xs uppercase tracking-wider font-bold shadow-md inline-flex items-center gap-2">
                <span>View Complete Visual Archive & Official Seals Directory</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

{{-- ========================================================================= --}}
    {{-- 5.5 OFFICIAL BOOKS LIBRARY FEATURED COLLECTION --}}
    {{-- ========================================================================= --}}
    <section class="py-16 sm:py-20 bg-gradient-to-b from-slate-900 via-primary-950 to-slate-950 text-white relative overflow-hidden border-y-2 border-gold-400/30">
        {{-- Subtle Gold Ambient Glow --}}
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[800px] h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="container-institutional relative z-10">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-8 mb-12 border-b border-gold-400/20 pb-8">
                <div class="space-y-2 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold-400/10 border border-gold-400/30 text-gold-300 text-xs font-bold tracking-wider uppercase">
                        <span>📚 Author &amp; Literary Collection</span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white tracking-tight">
                        Official Books Library
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                        Dedicated to preserving, presenting and sharing the literary works, historical writings, royal heritage and publications of <strong class="text-gold-300">Dr. Rebecca Nyajesus Nyayecu Duen Elect of God</strong>.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('books') }}" class="btn-gold !py-3 !px-6 text-xs uppercase tracking-wider font-bold shadow-xl inline-flex items-center gap-2">
                        <span>Explore Full Library (2 Books)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('books.detail', 'queen-of-kings-edition-2') }}#order-section" class="btn-outline-gold !py-3 !px-5 text-xs uppercase tracking-wider font-bold inline-flex items-center gap-2">
                        <span>Order Book ($100 / ETB 18,500)</span>
                    </a>
                </div>
            </div>

            {{-- Exactly Two Featured Publications --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                {{-- Book 1 --}}
                <div class="bg-slate-900/80 border border-gold-400/40 rounded-3xl p-6 sm:p-8 backdrop-blur-md hover:border-gold-400 hover:shadow-2xl transition flex flex-col sm:flex-row gap-6 items-center sm:items-start group">
                    <div class="w-40 sm:w-44 shrink-0 rounded-xl overflow-hidden shadow-2xl border-2 border-gold-400/60 cursor-pointer group-hover:scale-105 transition-transform"
                         onclick="openLightbox('{{ asset('images/books/queen-of-kings-edition-2.jpg') }}', 'QUEEN OF KINGS: Empress Nyajesus Nyayecu Elect of God – Edition 2')">
                        <img src="{{ asset('images/books/queen-of-kings-edition-2.jpg') }}" alt="Queen of Kings Edition 2" class="w-full h-auto object-cover">
                    </div>
                    <div class="space-y-3 flex-1 text-center sm:text-left">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-gold-400 text-slate-950">Book 01 &bull; Edition 2</span>
                        <h3 class="font-serif font-bold text-lg text-white group-hover:text-gold-300 transition">
                            QUEEN OF KINGS
                        </h3>
                        <p class="text-xs text-gold-300 font-medium">
                            Empress Nyajesus Nyayecu Elect of God – Edition 2
                        </p>
                        <p class="text-[11px] text-slate-300 leading-relaxed">
                            Davidic Solomonic Dynasty. Documenting royal heritage, divine sovereign lineage, and sacred African leadership.
                        </p>
                        <div class="pt-2 flex items-center justify-between border-t border-slate-800">
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase font-bold">Official Rate</span>
                                <strong class="text-gold-300 text-sm font-extrabold">$100 USD / 18,500 ETB</strong>
                            </div>
                            <a href="{{ route('books.detail', 'queen-of-kings-edition-2') }}" class="btn-primary-blue !py-1.5 !px-3 !text-xs font-bold">Details &amp; Order &rarr;</a>
                        </div>
                    </div>
                </div>

                {{-- Book 2 --}}
                <div class="bg-slate-900/80 border border-gold-400/40 rounded-3xl p-6 sm:p-8 backdrop-blur-md hover:border-gold-400 hover:shadow-2xl transition flex flex-col sm:flex-row gap-6 items-center sm:items-start group">
                    <div class="w-40 sm:w-44 shrink-0 rounded-xl overflow-hidden shadow-2xl border-2 border-gold-400/60 cursor-pointer group-hover:scale-105 transition-transform"
                         onclick="openLightbox('{{ asset('images/books/queen-of-kings-canaan-wakanda.png') }}', 'QUEEN OF KINGS: Empress Nyajesus Nyayecu Elect of God of the Kingdom of Canaan United Afro States')">
                        <img src="{{ asset('images/books/queen-of-kings-canaan-wakanda.png') }}" alt="Queen of Kings Kingdom of Canaan" class="w-full h-auto object-cover">
                    </div>
                    <div class="space-y-3 flex-1 text-center sm:text-left">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-primary-800 text-gold-300 border border-gold-400/40">Book 02 &bull; Canaan Wakanda</span>
                        <h3 class="font-serif font-bold text-lg text-white group-hover:text-gold-300 transition">
                            QUEEN OF KINGS
                        </h3>
                        <p class="text-xs text-gold-300 font-medium">
                            Kingdom of Canaan United Afro States Southern Sudan Wakanda
                        </p>
                        <p class="text-[11px] text-slate-300 leading-relaxed">
                            Hebrew Israelites True Biblical History Origin. Inscription: Nyajesus Rebecca Duen 108 Tunebunysang Menelik IV.
                        </p>
                        <div class="pt-2 flex items-center justify-between border-t border-slate-800">
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase font-bold">Official Rate</span>
                                <strong class="text-gold-300 text-sm font-extrabold">$100 USD / 18,500 ETB</strong>
                            </div>
                            <a href="{{ route('books.detail', 'queen-of-kings-canaan-wakanda') }}" class="btn-primary-blue !py-1.5 !px-3 !text-xs font-bold">Details &amp; Order &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================================= --}}
    {{-- 6. OFFICIAL STRATEGIC PILLARS & 4-PHASE ROADMAP --}}
    {{-- ========================================================================= --}}
    <section class="py-16 sm:py-20 bg-[#F8FAFD] border-b border-slate-200/80">
        <div class="container-institutional">

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div class="space-y-2 max-w-xl">
                    <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Institutional
                        Architecture</span>
                    <h2 class="text-2xl sm:text-3xl font-serif font-bold text-slate-950">
                        5 Strategic Pillars of the Assembly
                    </h2>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Adopted in the official assembly framework for institutional sustainability, community protection,
                        and global growth.
                    </p>
                </div>
                <a href="{{ route('programmes') }}" class="btn-secondary text-xs font-semibold shrink-0">
                    Explore All Focus Areas &rarr;
                </a>
            </div>

            {{-- 5 Official Pillars Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

                <div
                    class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-gold-400 hover:shadow-md transition space-y-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-sm">
                        1
                    </div>
                    <h4 class="font-serif font-bold text-sm text-slate-900">Sponsorship & Fundraising</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Building robust corporate, diaspora, and philanthropic funding partnerships.
                    </p>
                </div>

                <div
                    class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-gold-400 hover:shadow-md transition space-y-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-50 text-primary-700 flex items-center justify-center font-bold text-sm">
                        2
                    </div>
                    <h4 class="font-serif font-bold text-sm text-slate-900">Global Participation</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Mobilizing traditional elders, women, youth, scholars, and international guests.
                    </p>
                </div>

                <div
                    class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-gold-400 hover:shadow-md transition space-y-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center font-bold text-sm">
                        3
                    </div>
                    <h4 class="font-serif font-bold text-sm text-slate-900">Institutional Growth</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Establishing formal secretariats, accountability standards, and governance policies.
                    </p>
                </div>

                <div
                    class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-gold-400 hover:shadow-md transition space-y-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-sm">
                        4
                    </div>
                    <h4 class="font-serif font-bold text-sm text-slate-900">Partnership MoUs</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Executing structured bilateral agreements with NGOs, universities, and institutions.
                    </p>
                </div>

                <div
                    class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-gold-400 hover:shadow-md transition space-y-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center font-bold text-sm">
                        5
                    </div>
                    <h4 class="font-serif font-bold text-sm text-slate-900">Humanitarian Relief</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Delivering vital assistance in food security, healthcare, shelter, and education.
                    </p>
                </div>

            </div>

            {{-- 4-Phase Roadmap Showcase --}}
            <div class="mt-10 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-4">
                <span class="text-xs font-bold uppercase tracking-wider text-gold-700 block">Long-Term Institutional Roadmap
                    (2026 – 2031+)</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80">
                        <span class="px-2 py-0.5 rounded-full bg-gold-400 text-slate-950 font-bold text-[10px]">Phase 1:
                            2026</span>
                        <strong class="text-slate-900 font-bold block mt-2 text-sm">Conference Preparation</strong>
                        <p class="text-slate-500 mt-1">Sponsorship, registration, and Addis Ababa convening.</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80">
                        <span class="px-2 py-0.5 rounded-full bg-primary-700 text-white font-bold text-[10px]">Phase 2:
                            2027-2028</span>
                        <strong class="text-slate-900 font-bold block mt-2 text-sm">Institutional Strengthening</strong>
                        <p class="text-slate-500 mt-1">Operational secretariats, systems, and ratified policies.</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80">
                        <span class="px-2 py-0.5 rounded-full bg-primary-800 text-white font-bold text-[10px]">Phase 3:
                            2029-2030</span>
                        <strong class="text-slate-900 font-bold block mt-2 text-sm">International Expansion</strong>
                        <p class="text-slate-500 mt-1">Global diaspora chapters across North America, Europe & Australia.
                        </p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80">
                        <span class="px-2 py-0.5 rounded-full bg-emerald-700 text-white font-bold text-[10px]">Phase 4:
                            2031+</span>
                        <strong class="text-slate-900 font-bold block mt-2 text-sm">Sustainable Growth</strong>
                        <p class="text-slate-500 mt-1">Autonomous development funds, universities, and permanent civic
                            centers.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

        <div class="mt-10 text-center">
            <a href="{{ route('gallery') }}" class="btn-gold !py-3.5 !px-8 text-xs uppercase tracking-wider font-bold shadow-md inline-flex items-center gap-2">
                <span>View Complete Visual Archive & Official Seals Directory</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

    {{-- ========================================================================= --}}
    {{-- 7. EXECUTIVE LEADERSHIP SHOWCASE (Authentic Photography & Profiles) --}}
    {{-- ========================================================================= --}}
    <section class="py-16 sm:py-20 bg-white border-b border-slate-200/80">
        <div class="container-institutional">

            <div class="text-center max-w-2xl mx-auto space-y-2 mb-14">
                <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Executive Leadership</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-slate-950">
                    Assembly Executive Officers
                </h2>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Guided by visionary leadership, international statesmanship, and proven institutional stewardship.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                {{-- 1. Founder & President: Dr. Rebecca Nyajesus Nyayecu Duen --}}
                <div
                    class="group relative bg-[#FAFBFD] rounded-3xl p-6 sm:p-8 border border-slate-200 hover:border-gold-400 shadow-sm hover:shadow-xl transition duration-300 flex flex-col justify-between space-y-6">
                    <div
                        class="absolute top-0 left-8 right-8 h-1 bg-gradient-to-r from-transparent via-gold-500 to-transparent rounded-t-full">
                    </div>

                    <div class="text-center space-y-4">
                        <div class="relative w-32 h-32 mx-auto">
                            <div
                                class="w-32 h-32 rounded-full overflow-hidden border-2 border-gold-400 shadow-lg bg-slate-950">
                                <img src="{{ asset('images/client/image30.jpeg') }}" alt="Dr. Rebecca Nyajesus Nyayecu Duen"
                                    class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-300">
                            </div>
                            <span
                                class="absolute bottom-0 right-0 w-8 h-8 rounded-full bg-gold-400 text-slate-950 font-bold text-xs flex items-center justify-center border-2 border-white shadow">
                                👑
                            </span>
                        </div>

                        <div class="space-y-1">
                            <h3 class="font-serif font-bold text-lg text-slate-900 group-hover:text-primary-700 transition">
                                Dr. Rebecca Nyajesus Nyayecu Duen
                            </h3>
                            <span
                                class="inline-block px-3 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 border border-gold-300">
                                Founder and President
                            </span>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed text-center px-1">
                            Elect of God. Visionary leader, doctorate in Leadership and Global Development, coordinating
                            regional governance, cultural unification, and international diplomatic engagements.
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-200 text-center">
                        <a href="mailto:Nyajesusnyayecu@gmail.com"
                            class="text-xs text-primary-700 font-semibold hover:underline">
                            Nyajesusnyayecu@gmail.com
                        </a>
                    </div>
                </div>


                {{-- 2. Deputy President: David Khoat Chuol Kuoth --}}
                <div
                    class="group relative bg-[#FAFBFD] rounded-3xl p-6 sm:p-8 border border-slate-200 hover:border-gold-400 shadow-sm hover:shadow-xl transition duration-300 flex flex-col justify-between space-y-6">
                    <div
                        class="absolute top-0 left-8 right-8 h-1 bg-gradient-to-r from-transparent via-primary-500 to-transparent rounded-t-full">
                    </div>

                    <div class="text-center space-y-4">
                        <div class="relative w-32 h-32 mx-auto">
                            <div
                                class="w-32 h-32 rounded-full overflow-hidden border-2 border-primary-600 shadow-lg bg-slate-950">
                                <img src="{{ asset('images/leaders/david-khoat-hd.jpg') }}" alt="David Khoat Chuol Kuoth"
                                    class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-300">
                            </div>
                        </div>

                        <div class="space-y-1">
                            <h3 class="font-serif font-bold text-lg text-slate-900 group-hover:text-primary-700 transition">
                                David Khoat Chuol Kuoth
                            </h3>
                            <span
                                class="inline-block px-3 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-primary-900 border border-blue-200">
                                Deputy President
                            </span>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed text-center px-1">
                            Overseeing executive implementation, strategic community outreach, inter-state cooperation, and
                            institutional policy compliance across regional secretariats.
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-200 text-center">
                        <span class="text-[11px] text-slate-400 italic">Office of the Deputy President</span>
                    </div>
                </div>

                {{-- 3. General Secretary / Spokesperson: James GokGok Pelpel --}}
                <div
                    class="group relative bg-[#FAFBFD] rounded-3xl p-6 sm:p-8 border border-slate-200 hover:border-gold-400 shadow-sm hover:shadow-xl transition duration-300 flex flex-col justify-between space-y-6">
                    <div
                        class="absolute top-0 left-8 right-8 h-1 bg-gradient-to-r from-transparent via-gold-500 to-transparent rounded-t-full">
                    </div>

                    <div class="text-center space-y-4">
                        <div class="relative w-32 h-32 mx-auto">
                            <div
                                class="w-32 h-32 rounded-full overflow-hidden border-2 border-gold-400 shadow-lg bg-slate-950">
                                <img src="{{ asset('images/leaders/gokgok-pelpel-hd.jpg') }}" alt="James GokGok Pelpel"
                                    class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-300">
                            </div>
                        </div>

                        <div class="space-y-1">
                            <h3 class="font-serif font-bold text-lg text-slate-900 group-hover:text-primary-700 transition">
                                James GokGok Pelpel
                            </h3>
                            <span
                                class="inline-block px-3 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 border border-gold-300">
                                Secretary & Spokesperson
                            </span>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed text-center px-1">
                            Directing public communications, secretariat coordination, press communiqués, official
                            notifications, and accredited media partnerships.
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-200 text-center">
                        <a href="tel:+251956364099" class="text-xs text-primary-700 font-semibold hover:underline">
                            +251 956 364 099
                        </a>
                    </div>
                </div>

            </div>

            {{-- Full Governance Link --}}
            <div class="mt-12 text-center">
                <a href="{{ route('leadership') }}"
                    class="btn-secondary !text-xs !py-3 !px-8 font-bold uppercase tracking-wider">
                    View Complete Leadership Directory & High Council &rarr;
                </a>
            </div>

        </div>
    </section>


    {{-- ========================================================================= --}}
    {{-- 8. COMPREHENSIVE CURATED PHOTOGRAPHIC GALLERY --}}
    {{-- ========================================================================= --}}
    <section class="py-16 sm:py-20 bg-[#F6F8FC] border-b border-slate-200/80" x-data="{ activeTab: 'all' }">
        <div class="container-institutional">

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div class="space-y-2 max-w-2xl">
                    <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Visual Storytelling & Real
                        Imagery</span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-slate-950">
                        Moments of the Assembly & Our People
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Explore real photographs documenting our assemblies, royal convenings, community participants,
                        historical journey, and diplomatic missions.
                    </p>
                </div>

                {{-- Filter Tabs --}}
                <div
                    class="flex flex-wrap gap-1.5 p-1 bg-white rounded-2xl border border-slate-200 shadow-sm text-xs font-semibold shrink-0">
                    <button type="button" @click="activeTab = 'all'"
                        :class="activeTab === 'all' ? 'bg-primary-950 text-gold-300 font-bold shadow' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-xl transition">
                    All Photographs
                </button>
                <button type="button" @click="activeTab = 'seals'" 
                        :class="activeTab === 'seals' ? 'bg-primary-950 text-gold-300 font-bold shadow' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-xl transition">
                    Official Seals
                </button>
                <button type="button" @click="activeTab = 'conference'" 
                        :class="activeTab === 'conference' ? 'bg-primary-950 text-gold-300 font-bold shadow' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-xl transition">
                        General Conference
                    </button>
                    <button type="button" @click="activeTab = 'royal'"
                        :class="activeTab === 'royal' ? 'bg-primary-950 text-gold-300 font-bold shadow' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-xl transition">
                        Royal Assemblies
                    </button>
                    <button type="button" @click="activeTab = 'heritage'"
                        :class="activeTab === 'heritage' ? 'bg-primary-950 text-gold-300 font-bold shadow' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-xl transition">
                        Ancestral Heritage
                    </button>
                    <button type="button" @click="activeTab = 'diplomacy'"
                        :class="activeTab === 'diplomacy' ? 'bg-primary-950 text-gold-300 font-bold shadow' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-1.5 rounded-xl transition">
                        Diplomacy & Honours
                    </button>
                </div>
            </div>

        {{-- Dynamic Photo Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

            {{-- Seal 1: Assembly Council Seal --}}
            <div x-show="activeTab === 'all' || activeTab === 'seals'" 
                 @click="openLightbox('{{ asset('images/seals/seal-assembly-council.jpg') }}', 'Official Seal of the General Conference & Council')"
                 class="group relative h-64 sm:h-72 rounded-2xl overflow-hidden bg-white cursor-pointer shadow-sm hover:shadow-xl border-2 border-gold-400/60 transition p-4 flex flex-col items-center justify-between">
                <img src="{{ asset('images/seals/seal-assembly-council.jpg') }}" alt="Assembly Council Seal" class="w-full h-44 object-contain group-hover:scale-105 transition-transform duration-500">
                <div class="w-full text-center pt-2 border-t border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-gold-700 block">Sovereign Insignia</span>
                    <strong class="text-xs text-primary-950 block truncate">General Conference & Council Seal</strong>
                </div>
            </div>

            {{-- Seal 2: Supreme Court Seal --}}
            <div x-show="activeTab === 'all' || activeTab === 'seals'" 
                 @click="openLightbox('{{ asset('images/seals/seal-supreme-court.jpg') }}', 'Official Seal of the Naath Nuer Council Supreme Court')"
                 class="group relative h-64 sm:h-72 rounded-2xl overflow-hidden bg-white cursor-pointer shadow-sm hover:shadow-xl border-2 border-primary-400/60 transition p-4 flex flex-col items-center justify-between">
                <img src="{{ asset('images/seals/seal-supreme-court.jpg') }}" alt="Supreme Court Seal" class="w-full h-44 object-contain group-hover:scale-105 transition-transform duration-500">
                <div class="w-full text-center pt-2 border-t border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-primary-700 block">Judicial Authority</span>
                    <strong class="text-xs text-primary-950 block truncate">Council Supreme Court Seal</strong>
                </div>
            </div>

            {{-- Seal 3: Flag & Paddle Seal --}}
            <div x-show="activeTab === 'all' || activeTab === 'seals' || activeTab === 'heritage'" 
                 @click="openLightbox('{{ asset('images/seals/seal-flag-paddle.jpg') }}', 'National Flag & Sacred Nile Paddle Emblem')"
                 class="group relative h-64 sm:h-72 rounded-2xl overflow-hidden bg-white cursor-pointer shadow-sm hover:shadow-xl border-2 border-emerald-400/60 transition p-4 flex flex-col items-center justify-between">
                <img src="{{ asset('images/seals/seal-flag-paddle.jpg') }}" alt="National Flag & Paddle Emblem" class="w-full h-44 object-contain group-hover:scale-105 transition-transform duration-500">
                <div class="w-full text-center pt-2 border-t border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-emerald-700 block">Heritage Emblem</span>
                    <strong class="text-xs text-primary-950 block truncate">National Flag & Paddle Emblem</strong>
                </div>
            </div>
            
            {{-- Image 1: Royal Retinue outside Grand Entrance --}}
            <div x-show="activeTab === 'all' || activeTab === 'royal'" 
                 @click="openLightbox('{{ asset('images/client/image1.jpeg') }}', 'Royal Retinue in Blue Velvet & Gold Regalia')"
                 class="group relative h-64 sm:h-72 rounded-2xl overflow-hidden bg-slate-900 cursor-pointer shadow-sm hover:shadow-xl border border-slate-200 transition">
                <img src="{{ asset('images/client/image1.jpeg') }}" alt="Royal Retinue" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-4 flex flex-col justify-end text-white">
                    <span class="text-[10px] uppercase font-bold text-amber-300">Royal Assembly</span>
                    <strong class="text-xs leading-snug">Canaan UAS High Council</strong>
                </div>

                {{-- Image 2: Hand Stack Ceremony over Crown --}}
                <div x-show="activeTab === 'all' || activeTab === 'royal'"
                    @click="openLightbox('{{ asset('images/client/image4.jpeg') }}', 'The Sovereign Covenant of Unity & Leadership')"
                    class="group relative h-64 sm:h-72 rounded-2xl overflow-hidden bg-slate-900 cursor-pointer shadow-sm hover:shadow-xl border border-slate-200 transition">
                    <img src="{{ asset('images/client/image4.jpeg') }}" alt="Royal Unity"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-4 flex flex-col justify-end text-white">
                        <span class="text-[10px] uppercase font-bold text-amber-300">Sacred Covenant</span>
                        <strong class="text-xs leading-snug">Royal Unity Hands Over Crown</strong>
                    </div>
                </div>

                {{-- Image 3: Real Assembly Delegates at Tables --}}
                <div x-show="activeTab === 'all' || activeTab === 'conference'"
                    @click="openLightbox('{{ asset('images/client/image23.jpeg') }}', 'Assembly Delegates Participating in Plenary Session')"
                    class="group relative h-64 sm:h-72 rounded-2xl overflow-hidden bg-slate-900 cursor-pointer shadow-sm hover:shadow-xl border border-slate-200 transition">
                    <img src="{{ asset('images/client/image23.jpeg') }}" alt="Assembly Delegates in Hall"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-4 flex flex-col justify-end text-white">
                        <span class="text-[10px] uppercase font-bold text-amber-300">General Conference</span>
                        <strong class="text-xs leading-snug">Delegates in Plenary Session</strong>
                    </div>
                </div>

                {{-- Image 4: Bilateral Summit with South Sudan VP --}}
                <div x-show="activeTab === 'all' || activeTab === 'diplomacy'"
                    @click="openLightbox('{{ asset('images/client/image19.jpeg') }}', 'Bilateral Meeting with Dr. Riek Machar, South Sudan First Vice President')"
                    class="group relative h-64 sm:h-72 rounded-2xl overflow-hidden bg-slate-900 cursor-pointer shadow-sm hover:shadow-xl border border-slate-200 transition">
                    <img src="{{ asset('images/client/image19.jpeg') }}" alt="Bilateral Summit"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-4 flex flex-col justify-end text-white">
                        <span class="text-[10px] uppercase font-bold text-amber-300">Diplomacy</span>
                        <strong class="text-xs leading-snug">Bilateral Summit with South Sudan VP</strong>
                    </div>
                </div>

                {{-- Image 5: Historical Prophet Nyeguech & Lajor Arrival in Gambella --}}
                <div x-show="activeTab === 'all' || activeTab === 'heritage'"
                    @click="openLightbox('{{ asset('images/client/image17.jpeg') }}', 'Arrival of Prophet Nyeguech & Lajor in Gambella, Ethiopia')"
                    class="group relative h-64 sm:h-72 rounded-2xl overflow-hidden bg-slate-900 cursor-pointer shadow-sm hover:shadow-xl border border-slate-200 transition">
                    <img src="{{ asset('images/client/image17.jpeg') }}" alt="Arrival in Gambella"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-4 flex flex-col justify-end text-white">
                        <span class="text-[10px] uppercase font-bold text-amber-300">Heritage</span>
                        <strong class="text-xs leading-snug">Arrival in Gambella, Ethiopia</strong>
                    </div>
                </div>

                {{-- Image 6: First General Conference in Gambella Crowd --}}
                <div x-show="activeTab === 'all' || activeTab === 'conference'"
                    @click="openLightbox('{{ asset('images/client/image18.jpeg') }}', 'First General Conference in Gambella & Second in Addis Ababa')"
                    class="group relative h-64 sm:h-72 rounded-2xl overflow-hidden bg-slate-900 cursor-pointer shadow-sm hover:shadow-xl border border-slate-200 transition">
                    <img src="{{ asset('images/client/image18.jpeg') }}" alt="Gambella and Addis Ababa Assembly"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-4 flex flex-col justify-end text-white">
                        <span class="text-[10px] uppercase font-bold text-amber-300">Convenings</span>
                        <strong class="text-xs leading-snug">Gambella & Addis Ababa Assemblies</strong>
                    </div>
                </div>

                {{-- Image 7: Academic Doctoral Conferral Celebration --}}
                <div x-show="activeTab === 'all' || activeTab === 'diplomacy'"
                    @click="openLightbox('{{ asset('images/client/image29.jpeg') }}', 'Doctoral Graduation Celebration of Dr. Rebecca Nyajesus Nyayecu Duen')"
                    class="group relative h-64 sm:h-72 rounded-2xl overflow-hidden bg-slate-900 cursor-pointer shadow-sm hover:shadow-xl border border-slate-200 transition">
                    <img src="{{ asset('images/client/image29.jpeg') }}" alt="Doctoral Graduation Celebration"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-4 flex flex-col justify-end text-white">
                        <span class="text-[10px] uppercase font-bold text-amber-300">Academic Honors</span>
                        <strong class="text-xs leading-snug">Ph.D. Doctoral Conferral</strong>
                    </div>
                </div>

                {{-- Image 8: Sovereign Seated Portrait with Council --}}
                <div x-show="activeTab === 'all' || activeTab === 'royal'"
                    @click="openLightbox('{{ asset('images/client/image20.jpeg') }}', 'Founder & President with Kingdom UAS Prime Minister & President')"
                    class="group relative h-64 sm:h-72 rounded-2xl overflow-hidden bg-slate-900 cursor-pointer shadow-sm hover:shadow-xl border border-slate-200 transition">
                    <img src="{{ asset('images/client/image20.jpeg') }}" alt="Council Seated Portrait"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-4 flex flex-col justify-end text-white">
                        <span class="text-[10px] uppercase font-bold text-amber-300">Executive Council</span>
                        <strong class="text-xs leading-snug">Leadership Plenary Portrait</strong>
                    </div>
                </div>

            </div>

        </div>
    </section>

        <div class="mt-10 text-center">
            <a href="{{ route('gallery') }}" class="btn-gold !py-3.5 !px-8 text-xs uppercase tracking-wider font-bold shadow-md inline-flex items-center gap-2">
                <span>View Complete Visual Archive & Official Seals Directory</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

    {{-- ========================================================================= --}}
    {{-- 9. LATEST SECRETARIAT COMMUNIQUES & OFFICIAL NOTICES --}}
    {{-- ========================================================================= --}}
    @if(isset($latestNews) && $latestNews->count() > 0)
        <section class="py-16 sm:py-20 bg-white border-b border-slate-200/80">
            <div class="container-institutional">

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Secretariat Communiqués</span>
                        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-slate-950 mt-1">
                            Official Press Notices & Updates
                        </h2>
                    </div>
                    <a href="{{ route('news') }}" class="btn-secondary !text-xs !py-2 !px-5 font-semibold shrink-0">
                        Read All Communiqués &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($latestNews->take(3) as $art)
                        <div
                            class="card-institutional p-6 rounded-2xl flex flex-col justify-between space-y-4 hover:border-gold-400 hover:shadow-lg transition">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between text-[11px] text-slate-400 font-medium">
                                    <span
                                        class="text-gold-700 font-bold uppercase tracking-wider">{{ $art->category ? $art->category->name : 'Official Notice' }}</span>
                                    <span>{{ $art->published_at ? $art->published_at->format('M d, Y') : '' }}</span>
                                </div>
                                <h4 class="font-serif font-bold text-base text-slate-950 hover:text-primary-700 transition">
                                    <a href="{{ route('news.show', $art->slug) }}">{{ $art->title }}</a>
                                </h4>
                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                                    {{ $art->excerpt }}
                                </p>
                            </div>
                            <div class="pt-3 border-t border-slate-100">
                                <a href="{{ route('news.show', $art->slug) }}"
                                    class="text-xs font-bold text-primary-700 hover:text-gold-600 inline-flex items-center gap-1">
                                    <span>Read Notice &rarr;</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>
    @endif


    {{-- ========================================================================= --}}
    {{-- 10. BRIGHT & PRESTIGIOUS DELEGATE ACCREDITATION CTA CANVAS --}}
    {{-- ========================================================================= --}}
    <section class="py-16 sm:py-24 bg-gradient-to-br from-[#FFFDF9] via-white to-[#F0F5FD] border-t border-slate-200">
        <div class="container-institutional">
            <div class="bg-white rounded-3xl border-2 border-amber-300/80 shadow-2xl p-8 sm:p-12 lg:p-14">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

                    <div class="lg:col-span-7 space-y-5">
                        <span
                            class="text-xs font-bold uppercase tracking-widest text-gold-700 bg-amber-50 px-3 py-1 rounded-full border border-amber-200">
                            Official Accreditation Desk Open
                        </span>
                        <h2 class="text-2xl sm:text-4xl font-serif font-bold text-slate-950 leading-tight">
                            Secure Your Delegate Credentials for December 12, 2026
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Join government leaders, royal families, scholars, diaspora representatives, and international
                            institutions convening in Addis Ababa, Ethiopia. Official accreditation guarantees plenary hall
                            access, certified voting/advisory status, and commemorative documentation.
                        </p>
                        <div class="pt-2 flex flex-wrap gap-4">
                            <a href="{{ route('conference') }}"
                                class="btn-gold !py-3.5 !px-8 text-xs font-bold uppercase tracking-wider shadow-xl">
                                Register for Conference &rarr;
                            </a>
                            <a href="{{ route('membership.apply') }}"
                                class="btn-outline-institutional !py-3.5 !px-6 text-xs font-bold uppercase tracking-wider">
                                Apply for Membership
                            </a>
                        </div>
                    </div>

                    {{-- Delegate Pass Preview Card --}}
                    <div
                        class="lg:col-span-5 bg-gradient-to-br from-slate-900 to-primary-950 rounded-3xl p-6 sm:p-8 text-white space-y-5 shadow-2xl border-2 border-gold-400/60 relative overflow-hidden">
                        <div class="flex items-center justify-between border-b border-white/10 pb-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('images/logo.png') }}"
                                    class="w-10 h-10 rounded-full border border-gold-400" alt="">
                                <div>
                                    <span class="font-serif font-bold text-sm block text-white">Delegate Accreditation
                                        Pass</span>
                                    <span class="text-[10px] text-gold-400 uppercase tracking-widest">Addis Ababa &bull;
                                        2026</span>
                                </div>
                            </div>
                            <span
                                class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gold-400 text-slate-950">
                                Official
                            </span>
                        </div>

                        <div class="space-y-2 text-xs text-slate-300">
                            <div class="flex justify-between py-1 border-b border-white/10">
                                <span class="text-slate-400">Convening:</span>
                                <strong class="text-white">{{ $confDate }}</strong>
                            </div>
                            <div class="flex justify-between py-1 border-b border-white/10">
                                <span class="text-slate-400">Location:</span>
                                <strong class="text-white">{{ $venueText }}</strong>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="text-slate-400">Secretariat Line:</span>
                                <a href="tel:+251956364099" class="text-gold-300 hover:underline">+251 956 364 099</a>
                            </div>
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('contact') }}"
                                class="block text-center py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-gold-300 transition border border-white/10">
                                Contact Secretariat Desk &rarr;
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

@endsection
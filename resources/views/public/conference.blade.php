@extends('layouts.public')

@section('title', 'General Conference 2026 | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Official convening, theme, date, and delegate accreditation for the Naath Nuer Leadership Global Assembly General Conference on December 12, 2026 in Addis Ababa, Ethiopia.')

@section('content')

@php
    $confCity = \App\Models\WebsiteSetting::get('conference_city', 'Addis Ababa, Ethiopia');
    $confVenue = \App\Models\WebsiteSetting::get('conference_venue', 'Adwa Victory Memorial Hall');
    $confDate = \App\Models\WebsiteSetting::get('conference_date', 'December 12, 2026');
    $venueText = !empty($confVenue) ? "{$confVenue}, {$confCity}" : "Adwa Victory Memorial Hall, {$confCity}";
    $isVenueSet = true;

    $targetDateCarbon = ($conference && $conference->start_date)
        ? \Carbon\Carbon::parse($conference->start_date)
        : \Carbon\Carbon::parse('2026-12-12 09:00:00');
    $targetIsoDate = $targetDateCarbon->toIso8601String();
    $cutoffDate = $targetDateCarbon->copy()->addDays(13);
    $showCountdown = now()->lt($cutoffDate) && $conference && $conference->status === 'upcoming';
@endphp

{{-- Hero Section with Bright Luminous Royal Theme --}}
<div class="relative bg-gradient-to-r from-primary-800 via-primary-700 to-primary-800 text-white py-16 sm:py-24 border-b-2 border-gold-400/40 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(#d4af37_1px,transparent_1px)] [background-size:24px_24px] opacity-15"></div>
    <div class="absolute -right-20 -top-20 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="container-institutional relative z-10">
        <div class="max-w-4xl mx-auto text-center space-y-6">
            
            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-gold-400/50 text-gold-300 text-xs font-bold uppercase tracking-widest backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-gold-400 animate-ping"></span>
                First Annual Global Convening &bull; {{ $confDate }}
            </div>

            {{-- Main Title --}}
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-serif font-bold text-white tracking-tight leading-tight">
                Naath Nuer Leadership Global Assembly<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-300 via-gold-200 to-gold-400 font-serif">
                    General Conference 2026
                </span>
            </h1>

            {{-- Theme Banner --}}
            <div class="py-3 px-6 inline-block bg-primary-900/90 border-2 border-gold-400/60 rounded-2xl shadow-xl backdrop-blur-sm">
                <span class="text-xs font-bold text-gold-400 uppercase tracking-widest block mb-1">Official Conference Theme</span>
                <p class="text-base sm:text-xl font-serif font-bold text-white italic">
                    "One People, One Purpose, A Stronger Naath Nuer Community"
                </p>
            </div>

            {{-- Key Metadata Pills --}}
            <div class="flex flex-wrap justify-center items-center gap-4 text-xs font-medium text-gray-200 pt-2">
                <div class="flex items-center gap-2 bg-white/10 px-4 py-2 rounded-xl backdrop-blur-sm border border-white/10">
                    <span class="text-gold-400 text-base">📅</span>
                    <span><strong>Date:</strong> {{ $confDate }}</span>
                </div>
                <div class="flex items-center gap-2 bg-white/10 px-4 py-2 rounded-xl backdrop-blur-sm border border-white/10">
                    <span class="text-gold-400 text-base">📍</span>
                    <span><strong>Location:</strong> {{ $isVenueSet ? $confVenue . ', ' . $confCity : $confCity }}</span>
                </div>
                <div class="flex items-center gap-2 bg-white/10 px-4 py-2 rounded-xl backdrop-blur-sm border border-white/10">
                    <span class="text-gold-400 text-base">👥</span>
                    <span><strong>Participants:</strong> 300+ Expected Delegates</span>
                </div>
            </div>

            {{-- Hero Action Buttons --}}
            <div class="pt-4 flex flex-wrap justify-center items-center gap-4">
                <a href="{{ route('conference.register') }}" class="btn-gold !py-3.5 !px-8 text-sm font-bold uppercase tracking-wider shadow-lg hover:shadow-gold-500/30">
                    Register as Delegate &rarr;
                </a>
                <a href="#sponsorship" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-bold text-sm text-gold-300 border-2 border-gold-400/60 bg-primary-900/80 hover:bg-gold-500 hover:text-primary-950 hover:border-gold-500 transition-all duration-200 shadow-md backdrop-blur-sm">
                    Sponsorship Packages
                </a>
            </div>

        </div>
    </div>
</div>

{{-- Live Countdown Bar --}}
@if($showCountdown)
<div class="bg-[#0D2040] border-b border-gold-400/30 py-6"
     x-data="{
         target: new Date('{{ $targetIsoDate }}').getTime(),
         days: 0, hours: 0, minutes: 0, seconds: 0,
         isPast: false,
         init() {
             this.tick();
             setInterval(() => this.tick(), 1000);
         },
         tick() {
             let diff = this.target - new Date().getTime();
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
    <div class="container-institutional">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-center md:text-left">
                <span class="text-xs font-bold text-gold-400 uppercase tracking-widest block">Official Convening Countdown</span>
                <span class="text-xs text-gray-300">Time remaining until opening plenary in {{ $confCity }}</span>
            </div>

            <div x-show="!isPast" class="flex items-center gap-3">
                <div class="bg-primary-900 border border-gold-500/30 rounded-xl px-4 py-2 text-center min-w-[70px]">
                    <span class="text-xl sm:text-2xl font-bold font-serif text-white block" x-text="days">0</span>
                    <span class="text-[9px] uppercase tracking-wider text-gold-400 font-semibold">Days</span>
                </div>
                <div class="bg-primary-900 border border-gold-500/30 rounded-xl px-4 py-2 text-center min-w-[70px]">
                    <span class="text-xl sm:text-2xl font-bold font-serif text-white block" x-text="hours">0</span>
                    <span class="text-[9px] uppercase tracking-wider text-gold-400 font-semibold">Hours</span>
                </div>
                <div class="bg-primary-900 border border-gold-500/30 rounded-xl px-4 py-2 text-center min-w-[70px]">
                    <span class="text-xl sm:text-2xl font-bold font-serif text-white block" x-text="minutes">0</span>
                    <span class="text-[9px] uppercase tracking-wider text-gold-400 font-semibold">Mins</span>
                </div>
                <div class="bg-primary-900 border border-gold-500/30 rounded-xl px-4 py-2 text-center min-w-[70px]">
                    <span class="text-xl sm:text-2xl font-bold font-serif text-white block" x-text="seconds">0</span>
                    <span class="text-[9px] uppercase tracking-wider text-gold-400 font-semibold">Secs</span>
                </div>
            </div>

            <div x-show="isPast" style="display:none;" class="text-xs text-gold-300 font-bold">
                The {{ $confDate }} General Conference has convened.
            </div>
        </div>
    </div>
</div>
@endif

{{-- Main Page Body --}}
<div class="py-16 bg-[#FAFBFD]">
    <div class="container-institutional">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            {{-- Main Column --}}
            <div class="lg:col-span-8 space-y-12">
                
                {{-- Master Official Convocation & Ticket Categories Poster (Client Uploaded Master Graphic) --}}
                <div class="bg-white rounded-3xl border-2 border-amber-300/80 p-6 sm:p-8 shadow-xl space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <span class="text-xs font-bold text-gold-700 uppercase tracking-widest block">Official Master Convocation</span>
                            <h2 class="text-2xl font-serif font-bold text-slate-900 mt-0.5">
                                General Conference 2026 & Ticket Categories
                            </h2>
                            <p class="text-xs text-slate-500 mt-1">
                                Under the Distinguished Patronage of Her Divineness Majesty Queen of Kings Empress Nyajesus Nyayecu Elect of God
                            </p>
                        </div>
                        <a href="{{ asset('images/conference-official-poster-2026.jpg') }}" download="NNLGA-General-Conference-2026-Poster.jpg" class="btn-outline-institutional !text-xs !py-2 !px-4">
                            Download Poster &darr;
                        </a>
                    </div>

                    <div class="rounded-2xl overflow-hidden border border-amber-200 shadow-md group cursor-pointer"
                         @click="openLightbox('{{ asset('images/conference-official-poster-2026.jpg') }}', 'Official General Conference 2026 Poster and Ticket Categories')">
                        <img src="{{ asset('images/conference-official-poster-2026.jpg') }}" alt="Naath Nuer Global Assembly General Conference Official Poster" class="w-full h-auto object-cover group-hover:scale-[1.02] transition duration-500">
                    </div>

                    <div class="p-4 bg-amber-50/70 rounded-2xl border border-amber-200 text-xs flex flex-col sm:flex-row items-center justify-between gap-3">
                        <span class="text-amber-950 font-medium">
                            📍 <strong>Venue:</strong> Adwa Victory Memorial Hall, Addis Ababa, Ethiopia &bull; <strong>Date:</strong> December 12, 2026
                        </span>
                        <a href="#ticket-categories" class="text-primary-700 font-bold hover:underline">
                            View 8 Ticket Tiers &darr;
                        </a>
                    </div>
                </div>

                {{-- 8 Official Ticket Categories & Prices --}}
                <div id="ticket-categories" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <span class="text-xs font-bold text-gold-700 uppercase tracking-widest block">Delegate Accreditation</span>
                            <h2 class="text-2xl font-serif font-bold text-slate-900 mt-0.5">
                                Official Ticket Categories & Prices
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">Dual pricing in USD and Ethiopian Birr (ETB). Payment accepted in UAS Gooy, ETB, and USD.</p>
                        </div>
                        <a href="{{ route('conference.register') }}" class="btn-gold !text-xs !py-2 !px-4">
                            Register as Delegate &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        
                        {{-- 1. VVIP --}}
                        <div class="p-5 bg-gradient-to-br from-amber-50 to-white rounded-2xl border-2 border-amber-400 shadow-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-amber-200 text-amber-900">Tier 1 &bull; VVIP</span>
                                <div class="text-right">
                                    <strong class="text-lg font-serif font-bold text-slate-900 block leading-tight">USD 5,000</strong>
                                    <span class="text-[11px] font-bold text-amber-800">ETB 925,000</span>
                                </div>
                            </div>
                            <div>
                                <strong class="text-slate-900 text-sm font-bold block">Sovereign Leaders</strong>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">Heads of State & Government, Kings & Queens, Emperors & Monarchs, Presidents & Vice-Presidents.</p>
                            </div>
                            <div class="p-2.5 bg-white rounded-xl border border-amber-200 text-[11px]">
                                <strong class="text-amber-900 block font-semibold">Premium Privileges:</strong>
                                <span class="text-slate-700">Front-Row Seating, VIP Reception, Protocol Support.</span>
                            </div>
                            <a href="{{ route('conference.register') }}?category=VVIP" class="btn-gold !py-2 w-full text-center text-xs font-bold block">
                                Register as VVIP &rarr;
                            </a>
                        </div>

                        {{-- 2. VIP --}}
                        <div class="p-5 bg-gradient-to-br from-blue-50 to-white rounded-2xl border-2 border-blue-400 shadow-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-blue-100 text-primary-900">Tier 2 &bull; VIP</span>
                                <div class="text-right">
                                    <strong class="text-lg font-serif font-bold text-slate-900 block leading-tight">USD 2,000</strong>
                                    <span class="text-[11px] font-bold text-primary-800">ETB 370,000</span>
                                </div>
                            </div>
                            <div>
                                <strong class="text-slate-900 text-sm font-bold block">Government & Diplomatic Leaders</strong>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">Prime Ministers, Cabinet Ministers, Ambassadors, Speakers of Parliament.</p>
                            </div>
                            <div class="p-2.5 bg-white rounded-xl border border-blue-200 text-[11px]">
                                <strong class="text-primary-900 block font-semibold">VIP Privileges:</strong>
                                <span class="text-slate-700">VIP Seating, Priority Access.</span>
                            </div>
                            <a href="{{ route('conference.register') }}?category=VIP" class="btn-primary-blue !py-2 w-full text-center text-xs font-bold block">
                                Register as VIP &rarr;
                            </a>
                        </div>

                        {{-- 3. GOLD --}}
                        <div class="p-5 bg-gradient-to-br from-emerald-50 to-white rounded-2xl border-2 border-emerald-400 shadow-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-900">Tier 3 &bull; GOLD</span>
                                <div class="text-right">
                                    <strong class="text-lg font-serif font-bold text-slate-900 block leading-tight">USD 1,000</strong>
                                    <span class="text-[11px] font-bold text-emerald-800">ETB 185,000</span>
                                </div>
                            </div>
                            <div>
                                <strong class="text-slate-900 text-sm font-bold block">Traditional & Community Leaders</strong>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">Paramount Chiefs, Traditional Kings & Queens, Council of Elders, Regional Leaders.</p>
                            </div>
                            <div class="p-2.5 bg-white rounded-xl border border-emerald-200 text-[11px]">
                                <strong class="text-emerald-900 block font-semibold">Leadership Privileges:</strong>
                                <span class="text-slate-700">Reserved Seating.</span>
                            </div>
                            <a href="{{ route('conference.register') }}?category=Gold" class="bg-emerald-700 hover:bg-emerald-800 text-white !py-2 w-full text-center text-xs font-bold rounded-xl block transition">
                                Register as Gold &rarr;
                            </a>
                        </div>

                        {{-- 4. WHITE --}}
                        <div class="p-5 bg-gradient-to-br from-slate-50 to-white rounded-2xl border-2 border-slate-300 shadow-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-slate-200 text-slate-800">Tier 4 &bull; WHITE</span>
                                <div class="text-right">
                                    <strong class="text-lg font-serif font-bold text-slate-900 block leading-tight">USD 500</strong>
                                    <span class="text-[11px] font-bold text-slate-600">ETB 92,500</span>
                                </div>
                            </div>
                            <div>
                                <strong class="text-slate-900 text-sm font-bold block">Special Guests</strong>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">Academics, Researchers, Humanitarian Partners, Invited Personalities.</p>
                            </div>
                            <div class="p-2.5 bg-white rounded-xl border border-slate-200 text-[11px]">
                                <strong class="text-slate-800 block font-semibold">Guest Privileges:</strong>
                                <span class="text-slate-700">General Access.</span>
                            </div>
                            <a href="{{ route('conference.register') }}?category=White" class="bg-slate-800 hover:bg-slate-950 text-white !py-2 w-full text-center text-xs font-bold rounded-xl block transition">
                                Register as Guest &rarr;
                            </a>
                        </div>

                        {{-- 5. BLUE --}}
                        <div class="p-5 bg-gradient-to-br from-sky-50 to-white rounded-2xl border-2 border-sky-400 shadow-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-sky-100 text-sky-900">Tier 5 &bull; BLUE</span>
                                <div class="text-right">
                                    <strong class="text-lg font-serif font-bold text-slate-900 block leading-tight">USD 300</strong>
                                    <span class="text-[11px] font-bold text-sky-800">ETB 55,500</span>
                                </div>
                            </div>
                            <div>
                                <strong class="text-slate-900 text-sm font-bold block">Official Delegation</strong>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">Country Representatives, International Delegates, Assembly Members, Institutional Representatives.</p>
                            </div>
                            <div class="p-2.5 bg-white rounded-xl border border-sky-200 text-[11px]">
                                <strong class="text-sky-900 block font-semibold">Delegation Privileges:</strong>
                                <span class="text-slate-700">Conference Access.</span>
                            </div>
                            <a href="{{ route('conference.register') }}?category=Blue" class="bg-sky-600 hover:bg-sky-700 text-white !py-2 w-full text-center text-xs font-bold rounded-xl block transition">
                                Register as Delegate &rarr;
                            </a>
                        </div>

                        {{-- 6. GREEN --}}
                        <div class="p-5 bg-gradient-to-br from-teal-50 to-white rounded-2xl border-2 border-teal-400 shadow-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-teal-100 text-teal-900">Tier 6 &bull; GREEN</span>
                                <div class="text-right">
                                    <strong class="text-lg font-serif font-bold text-slate-900 block leading-tight">USD 300</strong>
                                    <span class="text-[11px] font-bold text-teal-800">ETB 55,500</span>
                                </div>
                            </div>
                            <div>
                                <strong class="text-slate-900 text-sm font-bold block">Religious & Spiritual Leaders</strong>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">Religious Leaders, Chief Rabbis, Bishops & Clergy, Spiritual Representatives.</p>
                            </div>
                            <div class="p-2.5 bg-white rounded-xl border border-teal-200 text-[11px]">
                                <strong class="text-teal-900 block font-semibold">Spiritual Privileges:</strong>
                                <span class="text-slate-700">Designated Seating.</span>
                            </div>
                            <a href="{{ route('conference.register') }}?category=Green" class="bg-teal-700 hover:bg-teal-800 text-white !py-2 w-full text-center text-xs font-bold rounded-xl block transition">
                                Register as Spiritual &rarr;
                            </a>
                        </div>

                        {{-- 7. MEDIA --}}
                        <div class="p-5 bg-gradient-to-br from-purple-50 to-white rounded-2xl border-2 border-purple-400 shadow-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-purple-100 text-purple-900">Tier 7 &bull; MEDIA</span>
                                <div class="text-right">
                                    <strong class="text-lg font-serif font-bold text-slate-900 block leading-tight">USD 200</strong>
                                    <span class="text-[11px] font-bold text-purple-800">ETB 37,000</span>
                                </div>
                            </div>
                            <div>
                                <strong class="text-slate-900 text-sm font-bold block">Press & Broadcasting</strong>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">Journalists, Photographers, Media Teams, Broadcast Crews.</p>
                            </div>
                            <div class="p-2.5 bg-white rounded-xl border border-purple-200 text-[11px]">
                                <strong class="text-purple-900 block font-semibold">Media Access:</strong>
                                <span class="text-slate-700">Press Briefings.</span>
                            </div>
                            <a href="{{ route('conference.register') }}?category=Media" class="bg-purple-700 hover:bg-purple-800 text-white !py-2 w-full text-center text-xs font-bold rounded-xl block transition">
                                Apply for Media Pass &rarr;
                            </a>
                        </div>

                        {{-- 8. STAFF --}}
                        <div class="p-5 bg-gradient-to-br from-amber-50 to-white rounded-2xl border-2 border-amber-300 shadow-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-amber-100 text-amber-900">Tier 8 &bull; STAFF</span>
                                <div class="text-right">
                                    <strong class="text-lg font-serif font-bold text-slate-900 block leading-tight">USD 100</strong>
                                    <span class="text-[11px] font-bold text-amber-800">ETB 18,500</span>
                                </div>
                            </div>
                            <div>
                                <strong class="text-slate-900 text-sm font-bold block">Organizing Committee</strong>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">Secretariat, Protocol Officers, Security Personnel, Logistics Team.</p>
                            </div>
                            <div class="p-2.5 bg-white rounded-xl border border-amber-200 text-[11px]">
                                <strong class="text-amber-900 block font-semibold">Staff Access:</strong>
                                <span class="text-slate-700">Work Area.</span>
                            </div>
                            <a href="{{ route('conference.register') }}?category=Staff" class="bg-amber-600 hover:bg-amber-700 text-white !py-2 w-full text-center text-xs font-bold rounded-xl block transition">
                                Staff Accreditation &rarr;
                            </a>
                        </div>

                    </div>
                </div>

                {{-- Conference Delegates in Session (Real Photo) --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="space-y-2 border-b border-slate-100 pb-4">
                        <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Plenary Atmosphere</span>
                        <h2 class="text-2xl font-serif font-bold text-slate-900">
                            Assembly Delegates in Session
                        </h2>
                        <p class="text-xs text-slate-600">Real photographs of participants and delegates actively engaging in assembly deliberations.</p>
                    </div>

                    <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-md group">
                        <img src="{{ asset('images/client/image23.jpeg') }}" alt="Assembly Delegates in Session" class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>

                {{-- Official Sponsorship Packages Section (Derived directly from client image8.jpeg) --}}
                <div id="sponsorship" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Partnership & Support</span>
                            <h2 class="text-2xl font-serif font-bold text-slate-900 mt-1">
                                Sponsorship Packages & Opportunities
                            </h2>
                        </div>
                        <a href="{{ route('partnerships') }}" class="btn-secondary !text-xs !py-2 !px-4">
                            Inquire for Partnership &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 bg-[#FAFBFD] rounded-2xl border border-amber-300 shadow-sm flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-amber-700 uppercase tracking-wider block">⭐ Diamond Sponsor</span>
                                <strong class="text-xl font-bold font-serif text-slate-900">USD 50,000</strong>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Premier Status</span>
                        </div>

                        <div class="p-4 bg-[#FAFBFD] rounded-2xl border border-slate-300 shadow-sm flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block">⭐ Platinum Sponsor</span>
                                <strong class="text-xl font-bold font-serif text-slate-900">USD 30,000</strong>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-slate-200 text-slate-800 text-[10px] font-bold">Executive</span>
                        </div>

                        <div class="p-4 bg-[#FAFBFD] rounded-2xl border border-gold-300 shadow-sm flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-gold-700 uppercase tracking-wider block">⭐ Gold Sponsor</span>
                                <strong class="text-xl font-bold font-serif text-slate-900">USD 20,000</strong>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-gold-100 text-gold-800 text-[10px] font-bold">Leadership</span>
                        </div>

                        <div class="p-4 bg-[#FAFBFD] rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-slate-600 uppercase tracking-wider block">⭐ Silver Sponsor</span>
                                <strong class="text-xl font-bold font-serif text-slate-900">USD 10,000</strong>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[10px] font-bold">Partner</span>
                        </div>

                        <div class="p-4 bg-[#FAFBFD] rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-amber-800 uppercase tracking-wider block">⭐ Bronze Sponsor</span>
                                <strong class="text-xl font-bold font-serif text-slate-900">USD 5,000</strong>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 text-[10px] font-bold">Associate</span>
                        </div>

                        <div class="p-4 bg-[#FAFBFD] rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider block">⭐ Supporting Sponsor</span>
                                <strong class="text-xl font-bold font-serif text-slate-900">USD 2,500</strong>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold">Community</span>
                        </div>
                    </div>

                    <div class="rounded-2xl overflow-hidden border border-slate-200">
                        <img src="{{ asset('images/client/image8.jpeg') }}" alt="Sponsorship and Partnership Framework" class="w-full h-auto object-contain">
                    </div>
                </div>

                {{-- Invited Dignitaries & Heads of State --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="space-y-2 border-b border-slate-100 pb-4">
                        <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Global Representation</span>
                        <h2 class="text-2xl font-serif font-bold text-slate-900">
                            Distinguished Invited Guests & Diplomats
                        </h2>
                        <p class="text-xs text-slate-600">Welcoming heads of state, royal families, traditional leaders, and ambassadors from Africa, the Caribbean, and around the world.</p>
                    </div>

                    <div class="rounded-2xl overflow-hidden border border-slate-200">
                        <img src="{{ asset('images/client/image9.jpeg') }}" alt="Invited Guests and Dignitaries" class="w-full h-auto object-contain">
                    </div>
                </div>

            </div>

            {{-- Sidebar Column --}}
            <div class="lg:col-span-4 space-y-8">
                
                {{-- Registration CTA Card --}}
                <div class="p-8 bg-gradient-to-br from-primary-900 to-primary-950 text-white rounded-3xl border-2 border-gold-400/50 space-y-5 shadow-xl">
                    <div class="w-12 h-12 rounded-2xl bg-gold-500/20 text-gold-400 flex items-center justify-center font-serif font-bold text-xl border border-gold-500/30">
                        🎟
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-gold-400 block mb-1">Official Accreditation</span>
                        <h3 class="text-2xl font-serif font-bold text-white">
                            Register as a Delegate
                        </h3>
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Secure your participation as a community delegate, youth leader, academic observer, or partner representative in Addis Ababa, Ethiopia.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('conference.register') }}" class="btn-gold !py-3.5 w-full text-center text-xs font-bold uppercase tracking-wider block shadow-lg">
                            Complete Delegate Application &rarr;
                        </a>
                    </div>
                </div>

                {{-- Host City & Travel Information --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-6 space-y-4 shadow-sm text-xs">
                    <h4 class="font-serif font-bold text-base text-slate-900 pb-2 border-b border-slate-100">
                        Host City & Travel Information
                    </h4>
                    
                    <div class="space-y-3 text-slate-700">
                        <div>
                            <span class="text-slate-400 font-bold uppercase text-[10px] block">Host City</span>
                            <strong class="text-slate-900 text-sm font-serif">{{ $confCity }}</strong>
                        </div>

                        <div>
                            <span class="text-slate-400 font-bold uppercase text-[10px] block">Convening Date</span>
                            <strong class="text-slate-900 text-sm font-serif">{{ $confDate }}</strong>
                        </div>

                        <div>
                            <span class="text-slate-400 font-bold uppercase text-[10px] block">Conference Venue</span>
                            <strong class="text-slate-900 text-sm">
                                {{ $isVenueSet ? $confVenue : $confCity }}
                            </strong>
                        </div>

                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-slate-400 font-bold uppercase text-[10px] block mb-1">International Arrivals</span>
                            <p class="text-slate-600 leading-relaxed">
                                International delegates arriving via Bole International Airport (ADD) will receive logistical briefings and delegate transport notes upon formal registration approval.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Secretariat Conference Desk --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-6 space-y-4 shadow-sm text-xs">
                    <h4 class="font-serif font-bold text-base text-slate-900 pb-2 border-b border-slate-100">
                        Conference Secretariat
                    </h4>
                    <p class="text-slate-600 leading-relaxed">
                        For institutional delegations, media credentials, and sponsorship arrangements:
                    </p>
                    <div class="space-y-2.5 pt-1 text-slate-700">
                        <a href="tel:+251956364099" class="flex items-center gap-2 p-2.5 rounded-xl bg-slate-50 hover:bg-gold-50 transition font-bold text-slate-900 border border-slate-200">
                            <span class="text-gold-600">📞</span> +251 956 364 099
                        </a>
                        <a href="mailto:Nyajesusnyayecu@gmail.com" class="flex items-center gap-2 p-2.5 rounded-xl bg-slate-50 hover:bg-gold-50 transition font-bold text-slate-900 border border-slate-200 break-all">
                            <span class="text-gold-600">✉️</span> Nyajesusnyayecu@gmail.com
                        </a>
                        <a href="https://t.me/+251956364099" target="_blank" class="flex items-center gap-2 p-2.5 rounded-xl bg-sky-50 text-sky-900 hover:bg-sky-100 transition font-bold border border-sky-200">
                            <span>✈️</span> Telegram: +251 956 364 099
                        </a>
                        <a href="https://wa.me/251956364099" target="_blank" class="flex items-center gap-2 p-2.5 rounded-xl bg-emerald-50 text-emerald-800 hover:bg-emerald-100 transition font-bold border border-emerald-200">
                            <span>💬</span> WhatsApp Direct Message
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection

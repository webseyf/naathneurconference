@extends('layouts.public')

@section('title', 'Official Visual Archive, Gallery & Sovereign Seals | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Explore the official photograph gallery, historical archives, leadership assemblies, and sacred official seals of the Naath Nuer Leadership Global Assembly.')

@section('content')

{{-- Hero Section --}}
<section class="relative bg-gradient-to-b from-primary-950 via-primary-900 to-primary-950 text-white py-16 lg:py-24 overflow-hidden border-b-2 border-gold-500/30">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#C5A059_1px,transparent_1px)] [background-size:24px_24px]"></div>
    
    <div class="container-institutional relative z-10 text-center max-w-4xl mx-auto">
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest bg-gold-500/20 text-gold-300 border border-gold-500/40 mb-6 backdrop-blur-sm shadow-sm">
            <svg class="w-3.5 h-3.5 text-gold-400" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 100 4 2 2 0 000-4zM10 3a2 2 0 100 4 2 2 0 000-4zM16 3a2 2 0 100 4 2 2 0 000-4zM4 9a2 2 0 100 4 2 2 0 000-4zM10 9a2 2 0 100 4 2 2 0 000-4zM16 9a2 2 0 100 4 2 2 0 000-4zM4 15a2 2 0 100 4 2 2 0 000-4zM10 15a2 2 0 100 4 2 2 0 000-4zM16 15a2 2 0 100 4 2 2 0 000-4z"/></svg>
            Official Photographic Archive & Insignia
        </span>
        
        <h1 class="font-serif font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-white tracking-tight leading-tight">
            Institutional Gallery & <span class="text-gold-400 italic">Official Seals</span>
        </h1>
        
        <p class="mt-6 text-base sm:text-lg text-slate-300 leading-relaxed max-w-3xl mx-auto">
            Documenting the historic assemblies, sovereign leadership summits, cultural heritage, and the authenticated official seals of the Naath Nuer Leadership Global Assembly.
        </p>

        {{-- Quick Stat Pill Bar --}}
        <div class="mt-8 flex flex-wrap items-center justify-center gap-4 text-xs font-semibold text-slate-300">
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 backdrop-blur border border-white/10">
                <span class="w-2 h-2 rounded-full bg-gold-400"></span>
                <span>3 Official Sovereign Seals</span>
            </div>
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 backdrop-blur border border-white/10">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                <span>8 Sovereign State Portraits</span>
            </div>
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 backdrop-blur border border-white/10">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Verified Archival Records</span>
            </div>
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 backdrop-blur border border-white/10">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                <span>High-Definition Lightbox</span>
            </div>
        </div>
    </div>
</section>

{{-- SECTION 1: THE THREE OFFICIAL SEALS OF THE ASSEMBLY (Client Priority) --}}
<section class="py-16 bg-gradient-to-b from-white via-primary-50/30 to-white border-b border-surface-border">
    <div class="container-institutional">
        
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-xs font-extrabold uppercase tracking-widest text-primary-700 bg-primary-100/70 px-3 py-1 rounded-full border border-primary-200">
                Constitutional & Sovereign Insignia
            </span>
            <h2 class="font-serif font-extrabold text-2xl sm:text-3xl lg:text-4xl text-primary-950 mt-3">
                The Official Seals of the Assembly
            </h2>
            <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                The authenticated sovereign seals and sacred emblems representing constitutional authority, the Supreme Court judiciary, and the historical Nile heritage of the Naath Nuer people. Click on any seal to enlarge in high resolution.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            {{-- SEAL 1: Assembly Council & General Conference Seal --}}
            <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-gold-400/50 shadow-institutional-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between group">
                <div>
                    <div class="relative overflow-hidden rounded-2xl bg-primary-950/5 p-4 flex items-center justify-center cursor-pointer group-hover:bg-primary-950/10 transition"
                         @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-assembly-council.jpg') }}', title: 'Official Seal of the Naath Nuer Leadership Global Assembly General Conference & Council' })">
                        <img src="{{ asset('images/seals/seal-assembly-council.jpg') }}" 
                             alt="Official Seal of Naath Nuer Leadership Global Assembly General Conference & Council" 
                             class="w-64 h-64 object-contain mx-auto group-hover:scale-105 transition-transform duration-300 filter drop-shadow-xl">
                        
                        <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center rounded-2xl">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 text-primary-950 text-xs font-bold shadow">
                                <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                Enlarge HD Seal
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 text-center">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-gold-100 text-gold-900 border border-gold-300">
                            Supreme Council Seal
                        </span>
                        <h3 class="font-serif font-bold text-xl text-primary-950 mt-2">
                            General Conference & Council Seal
                        </h3>
                        <p class="text-xs font-semibold text-gold-700 italic mt-1">
                            "Unity &bull; Leadership &bull; Development for a Greater Africa"
                        </p>
                        <p class="text-xs text-slate-600 mt-3 leading-relaxed text-left">
                            The supreme institutional seal of the Assembly. Featuring the African continent framed by the radiant sunrise of unity, sovereign African lions crowned in majesty, the open Book of Wisdom, and bilateral ceremonial shields representing protection and peace.
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <button type="button" 
                            @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-assembly-council.jpg') }}', title: 'Official Seal of the Naath Nuer Leadership Global Assembly General Conference & Council' })"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-primary-700 hover:text-gold-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>View High Resolution</span>
                    </button>
                    <a href="{{ asset('images/seals/seal-assembly-council.jpg') }}" download="NNLGA-Assembly-Council-Seal.jpg" class="text-slate-400 hover:text-primary-700 p-1.5 rounded-lg hover:bg-slate-100 transition" title="Download Official Seal">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </a>
                </div>
            </div>

            {{-- SEAL 2: Supreme Court Seal --}}
            <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-primary-300 shadow-institutional-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between group">
                <div>
                    <div class="relative overflow-hidden rounded-2xl bg-primary-950/5 p-4 flex items-center justify-center cursor-pointer group-hover:bg-primary-950/10 transition"
                         @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-supreme-court.jpg') }}', title: 'Official Seal of the Naath Nuer Council Supreme Court' })">
                        <img src="{{ asset('images/seals/seal-supreme-court.jpg') }}" 
                             alt="Official Seal of Naath Nuer Council Supreme Court" 
                             class="w-64 h-64 object-contain mx-auto group-hover:scale-105 transition-transform duration-300 filter drop-shadow-xl">
                        
                        <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center rounded-2xl">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 text-primary-950 text-xs font-bold shadow">
                                <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                Enlarge HD Seal
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 text-center">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-blue-100 text-primary-900 border border-blue-300">
                            Judicial Authority Seal
                        </span>
                        <h3 class="font-serif font-bold text-xl text-primary-950 mt-2">
                            Council Supreme Court Seal
                        </h3>
                        <p class="text-xs font-semibold text-primary-700 italic mt-1">
                            "Law &bull; Justice &bull; Service for Our People"
                        </p>
                        <p class="text-xs text-slate-600 mt-3 leading-relaxed text-left">
                            The sovereign judicial seal representing legal integrity and community justice. Featuring the Golden Scales of Justice, the judicial gavel, crowned guardian lions, the open Law Book, and the fundamental constitutional pillars of Equality, Law, Peace, and Development.
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <button type="button" 
                            @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-supreme-court.jpg') }}', title: 'Official Seal of the Naath Nuer Council Supreme Court' })"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-primary-700 hover:text-gold-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>View High Resolution</span>
                    </button>
                    <a href="{{ asset('images/seals/seal-supreme-court.jpg') }}" download="NNLGA-Supreme-Court-Seal.jpg" class="text-slate-400 hover:text-primary-700 p-1.5 rounded-lg hover:bg-slate-100 transition" title="Download Official Seal">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </a>
                </div>
            </div>

            {{-- SEAL 3: National Flag & Sacred Paddle Emblem --}}
            <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-emerald-300 shadow-institutional-lg hover:shadow-2xl transition duration-300 flex flex-col justify-between group">
                <div>
                    <div class="relative overflow-hidden rounded-2xl bg-primary-950/5 p-4 flex items-center justify-center cursor-pointer group-hover:bg-primary-950/10 transition"
                         @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-flag-paddle.jpg') }}', title: 'National Flag & Sacred Nile Paddle Emblem' })">
                        <img src="{{ asset('images/seals/seal-flag-paddle.jpg') }}" 
                             alt="National Flag & Sacred Nile Paddle Emblem" 
                             class="w-64 h-64 object-contain mx-auto group-hover:scale-105 transition-transform duration-300 filter drop-shadow-xl">
                        
                        <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center rounded-2xl">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 text-primary-950 text-xs font-bold shadow">
                                <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                Enlarge HD Seal
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 text-center">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-100 text-emerald-900 border border-emerald-300">
                            Heritage & Nile Emblem
                        </span>
                        <h3 class="font-serif font-bold text-xl text-primary-950 mt-2">
                            National Flag & Nile Paddle Emblem
                        </h3>
                        <p class="text-xs font-semibold text-emerald-700 italic mt-1">
                            "Ancestral Guidance &bull; Sovereign River Heritage"
                        </p>
                        <p class="text-xs text-slate-600 mt-3 leading-relaxed text-left">
                            The circular national emblem featuring the historic Red, Black, and Green tricolor: Red honoring ancestral sacrifices, Black embodying community identity, and Green symbolizing Nile fertility. Adorned with the Golden Star of Hope and the sacred engraved Nile Paddle.
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <button type="button" 
                            @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-flag-paddle.jpg') }}', title: 'National Flag & Sacred Nile Paddle Emblem' })"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-primary-700 hover:text-gold-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>View High Resolution</span>
                    </button>
                    <a href="{{ asset('images/seals/seal-flag-paddle.jpg') }}" download="NNLGA-National-Flag-Paddle-Seal.jpg" class="text-slate-400 hover:text-primary-700 p-1.5 rounded-lg hover:bg-slate-100 transition" title="Download Official Seal">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

{{-- SECTION 1.5: THE OFFICIAL SOVEREIGN STATE PORTRAITS (Her Divineness Majesty Queen of Kings Empress Nyajesus Nyayecu Elect of God) --}}
<section class="py-16 sm:py-20 bg-gradient-to-b from-primary-950 via-primary-900 to-primary-950 text-white border-b-2 border-gold-500/40 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#C5A059_1px,transparent_1px)] [background-size:24px_24px]"></div>

    <div class="container-institutional relative z-10">
        
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest bg-gold-500/20 text-gold-300 border border-gold-500/40 backdrop-blur-sm shadow-sm">
                <span>👑</span>
                <span>Official Sovereign State Portraits</span>
            </span>
            <h2 class="font-serif font-extrabold text-2xl sm:text-3xl lg:text-4xl text-white mt-4 tracking-tight">
                Her Divineness Majesty Queen of Kings <br class="hidden sm:inline">
                <span class="text-gold-400 italic">Empress Nyajesus Nyayecu Elect of God</span>
            </h2>
            <p class="text-sm text-slate-300 mt-3 leading-relaxed">
                Official photographic collection of Dr. Rebecca Nyajesus Nyayecu Duen, Founder & President of the Naath Nuer Leadership Global Assembly General Conference. Convening the Kingdom of Canaan United Afro States under the sovereign proclamation: <em>"One Nation &bull; One Currency &bull; One Language &bull; One Army."</em>
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            {{-- Portrait 1 --}}
            <div class="bg-primary-900/60 rounded-3xl p-4 border border-gold-500/30 backdrop-blur-sm shadow-xl flex flex-col justify-between group hover:border-gold-400 transition-all duration-300">
                <div class="relative overflow-hidden rounded-2xl cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-1.png') }}', title: 'Her Divineness Majesty Queen of Kings Empress Nyajesus Nyayecu Elect of God - Imperial Sovereign Coronation & Assembly Flag (November 21, 2026, Kingdom of Canaan United Afro States)' })">
                    <img src="{{ asset('images/gallery/gallery-new-1.png') }}" 
                         alt="Imperial Sovereign Coronation Portrait" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-primary-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2.5 rounded-full bg-white/90 text-primary-950 shadow-lg">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="pt-4 text-left">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-gold-400 text-slate-950 mb-1.5">
                        Coronation Regalia
                    </span>
                    <h4 class="font-serif font-bold text-sm text-white leading-snug group-hover:text-gold-300 transition">
                        Imperial Sovereign Coronation & Assembly Flag
                    </h4>
                    <p class="text-xs text-slate-300 mt-1 line-clamp-2">
                        Her Majesty in golden gown and royal crown at the dais with the official Assembly Flag • Kingdom of Canaan United Afro States.
                    </p>
                    <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between">
                        <button type="button" 
                                @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-1.png') }}', title: 'Imperial Sovereign Coronation & Assembly Flag (Kingdom of Canaan United Afro States)' })"
                                class="text-[11px] font-bold text-gold-400 hover:text-white transition">
                            View HD Portrait &rarr;
                        </button>
                        <a href="{{ asset('images/gallery/gallery-new-1.png') }}" download="Empress-Nyajesus-Coronation-Portrait.png" class="text-slate-400 hover:text-gold-300" title="Download HD Portrait">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Portrait 2 --}}
            <div class="bg-primary-900/60 rounded-3xl p-4 border border-gold-500/30 backdrop-blur-sm shadow-xl flex flex-col justify-between group hover:border-gold-400 transition-all duration-300">
                <div class="relative overflow-hidden rounded-2xl cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-2.png') }}', title: 'State Portrait at Adwa Victory Memorial Hall, Emperor Menelik II Palace, Addis Ababa, Ethiopia (November 21, 2026)' })">
                    <img src="{{ asset('images/gallery/gallery-new-2.png') }}" 
                         alt="Adwa Victory Memorial Hall State Portrait" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-primary-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2.5 rounded-full bg-white/90 text-primary-950 shadow-lg">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="pt-4 text-left">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-gold-400 text-slate-950 mb-1.5">
                        Palace Convocation
                    </span>
                    <h4 class="font-serif font-bold text-sm text-white leading-snug group-hover:text-gold-300 transition">
                        Adwa Victory Memorial Hall State Portrait
                    </h4>
                    <p class="text-xs text-slate-300 mt-1 line-clamp-2">
                        Official state portrait inside Emperor Menelik II Palace in Addis Ababa, Ethiopia overlooking the royal blue assembly rug.
                    </p>
                    <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between">
                        <button type="button" 
                                @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-2.png') }}', title: 'Adwa Victory Memorial Hall State Portrait (Emperor Menelik II Palace)' })"
                                class="text-[11px] font-bold text-gold-400 hover:text-white transition">
                            View HD Portrait &rarr;
                        </button>
                        <a href="{{ asset('images/gallery/gallery-new-2.png') }}" download="Empress-Nyajesus-Adwa-Victory-Palace.png" class="text-slate-400 hover:text-gold-300" title="Download HD Portrait">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Portrait 3 --}}
            <div class="bg-primary-900/60 rounded-3xl p-4 border border-gold-500/30 backdrop-blur-sm shadow-xl flex flex-col justify-between group hover:border-gold-400 transition-all duration-300">
                <div class="relative overflow-hidden rounded-2xl cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-3.png') }}', title: 'Imperial Coronation of Empress Nyajesus Nyayecu with Scepter and Royal Mantle before Emperor Menelik II Monument' })">
                    <img src="{{ asset('images/gallery/gallery-new-3.png') }}" 
                         alt="Coronation Ceremony at Royal Adwa Victory Palace" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-primary-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2.5 rounded-full bg-white/90 text-primary-950 shadow-lg">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="pt-4 text-left">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-gold-400 text-slate-950 mb-1.5">
                        Royal Dynastic Heritage
                    </span>
                    <h4 class="font-serif font-bold text-sm text-white leading-snug group-hover:text-gold-300 transition">
                        Coronation at Royal Adwa Victory Palace
                    </h4>
                    <p class="text-xs text-slate-300 mt-1 line-clamp-2">
                        Holding the golden sovereign scepter and wisdom scriptures before the equestrian monuments of Emperor Menelik II.
                    </p>
                    <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between">
                        <button type="button" 
                                @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-3.png') }}', title: 'Imperial Coronation at Royal Adwa Victory Palace' })"
                                class="text-[11px] font-bold text-gold-400 hover:text-white transition">
                            View HD Portrait &rarr;
                        </button>
                        <a href="{{ asset('images/gallery/gallery-new-3.png') }}" download="Empress-Nyajesus-Coronation-Monuments.png" class="text-slate-400 hover:text-gold-300" title="Download HD Portrait">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Portrait 4 --}}
            <div class="bg-primary-900/60 rounded-3xl p-4 border border-gold-500/30 backdrop-blur-sm shadow-xl flex flex-col justify-between group hover:border-gold-400 transition-all duration-300">
                <div class="relative overflow-hidden rounded-2xl cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-4.png') }}', title: 'Imperial State Pavilion Portrait - Kingdom of Canaan United Afro States' })">
                    <img src="{{ asset('images/gallery/gallery-new-4.png') }}" 
                         alt="Imperial State Pavilion Portrait" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-primary-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2.5 rounded-full bg-white/90 text-primary-950 shadow-lg">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="pt-4 text-left">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-gold-400 text-slate-950 mb-1.5">
                        State Pavilion
                    </span>
                    <h4 class="font-serif font-bold text-sm text-white leading-snug group-hover:text-gold-300 transition">
                        Imperial State Pavilion Standing Portrait
                    </h4>
                    <p class="text-xs text-slate-300 mt-1 line-clamp-2">
                        Her Majesty in golden silk gown beside the National Flag bearing the sacred Nile paddle and Star of Hope.
                    </p>
                    <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between">
                        <button type="button" 
                                @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-4.png') }}', title: 'Imperial State Pavilion Standing Portrait' })"
                                class="text-[11px] font-bold text-gold-400 hover:text-white transition">
                            View HD Portrait &rarr;
                        </button>
                        <a href="{{ asset('images/gallery/gallery-new-4.png') }}" download="Empress-Nyajesus-State-Pavilion.png" class="text-slate-400 hover:text-gold-300" title="Download HD Portrait">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Portrait 5 --}}
            <div class="bg-primary-900/60 rounded-3xl p-4 border border-gold-500/30 backdrop-blur-sm shadow-xl flex flex-col justify-between group hover:border-gold-400 transition-all duration-300">
                <div class="relative overflow-hidden rounded-2xl cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-5.png') }}', title: 'State Assembly Ceremonial Vestment at Kingdom of Canaan Palace Gates' })">
                    <img src="{{ asset('images/gallery/gallery-new-5.png') }}" 
                         alt="State Assembly Ceremonial Vestment" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-primary-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2.5 rounded-full bg-white/90 text-primary-950 shadow-lg">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="pt-4 text-left">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-gold-400 text-slate-950 mb-1.5">
                        Assembly Vestment
                    </span>
                    <h4 class="font-serif font-bold text-sm text-white leading-snug group-hover:text-gold-300 transition">
                        State Assembly Ceremonial Vestment
                    </h4>
                    <p class="text-xs text-slate-300 mt-1 line-clamp-2">
                        Her Majesty in royal purple and rose ceremonial lace vestments at the grand palace convocation entrance.
                    </p>
                    <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between">
                        <button type="button" 
                                @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-5.png') }}', title: 'State Assembly Ceremonial Vestment' })"
                                class="text-[11px] font-bold text-gold-400 hover:text-white transition">
                            View HD Portrait &rarr;
                        </button>
                        <a href="{{ asset('images/gallery/gallery-new-5.png') }}" download="Empress-Nyajesus-Ceremonial-Vestment.png" class="text-slate-400 hover:text-gold-300" title="Download HD Portrait">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Portrait 6 --}}
            <div class="bg-primary-900/60 rounded-3xl p-4 border border-gold-500/30 backdrop-blur-sm shadow-xl flex flex-col justify-between group hover:border-gold-400 transition-all duration-300">
                <div class="relative overflow-hidden rounded-2xl cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-6.png') }}', title: 'Her Divineness Majesty Queen of Kings Empress Nyajesus Nyayecu Enthroned on the Golden Gilded Throne' })">
                    <img src="{{ asset('images/gallery/gallery-new-6.png') }}" 
                         alt="Enthroned on the Golden Gilded Throne" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-primary-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2.5 rounded-full bg-white/90 text-primary-950 shadow-lg">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="pt-4 text-left">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-gold-400 text-slate-950 mb-1.5">
                        Throne of Majesty
                    </span>
                    <h4 class="font-serif font-bold text-sm text-white leading-snug group-hover:text-gold-300 transition">
                        Enthroned on the Golden Gilded Throne
                    </h4>
                    <p class="text-xs text-slate-300 mt-1 line-clamp-2">
                        Sovereign enthronement in full imperial regalia on the carved gold and velvet throne beneath the royal standard.
                    </p>
                    <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between">
                        <button type="button" 
                                @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-6.png') }}', title: 'Enthroned on the Golden Gilded Throne' })"
                                class="text-[11px] font-bold text-gold-400 hover:text-white transition">
                            View HD Portrait &rarr;
                        </button>
                        <a href="{{ asset('images/gallery/gallery-new-6.png') }}" download="Empress-Nyajesus-Enthroned-Throne.png" class="text-slate-400 hover:text-gold-300" title="Download HD Portrait">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Portrait 7 --}}
            <div class="bg-primary-900/60 rounded-3xl p-4 border border-gold-500/30 backdrop-blur-sm shadow-xl flex flex-col justify-between group hover:border-gold-400 transition-all duration-300">
                <div class="relative overflow-hidden rounded-2xl cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-7.png') }}', title: 'Sovereign Portrait in the Grand Reception Hall - Kingdom of Canaan United Afro States' })">
                    <img src="{{ asset('images/gallery/gallery-new-7.png') }}" 
                         alt="Sovereign Portrait in the Grand Reception Hall" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-primary-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2.5 rounded-full bg-white/90 text-primary-950 shadow-lg">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="pt-4 text-left">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-gold-400 text-slate-950 mb-1.5">
                        Grand Reception Hall
                    </span>
                    <h4 class="font-serif font-bold text-sm text-white leading-snug group-hover:text-gold-300 transition">
                        Standing Portrait in the Grand Hall
                    </h4>
                    <p class="text-xs text-slate-300 mt-1 line-clamp-2">
                        Her Majesty in golden silk robe and floral embroidered cape in the sovereign reception hall.
                    </p>
                    <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between">
                        <button type="button" 
                                @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-7.png') }}', title: 'Standing Portrait in the Grand Hall' })"
                                class="text-[11px] font-bold text-gold-400 hover:text-white transition">
                            View HD Portrait &rarr;
                        </button>
                        <a href="{{ asset('images/gallery/gallery-new-7.png') }}" download="Empress-Nyajesus-Grand-Hall.png" class="text-slate-400 hover:text-gold-300" title="Download HD Portrait">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Portrait 8 --}}
            <div class="bg-primary-900/60 rounded-3xl p-4 border border-gold-500/30 backdrop-blur-sm shadow-xl flex flex-col justify-between group hover:border-gold-400 transition-all duration-300">
                <div class="relative overflow-hidden rounded-2xl cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-8.png') }}', title: 'Royal Adwa Victory Palace Monument Courtyard - Emperor Menelik II Monument' })">
                    <img src="{{ asset('images/gallery/gallery-new-8.png') }}" 
                         alt="Royal Adwa Victory Palace Monument Courtyard" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-primary-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2.5 rounded-full bg-white/90 text-primary-950 shadow-lg">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="pt-4 text-left">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-gold-400 text-slate-950 mb-1.5">
                        Palace Courtyard
                    </span>
                    <h4 class="font-serif font-bold text-sm text-white leading-snug group-hover:text-gold-300 transition">
                        Royal Adwa Palace Monument Courtyard
                    </h4>
                    <p class="text-xs text-slate-300 mt-1 line-clamp-2">
                        Majestic courtyard portrait framed by the equestrian bronze monuments and fountains of Emperor Menelik II.
                    </p>
                    <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between">
                        <button type="button" 
                                @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-8.png') }}', title: 'Royal Adwa Palace Monument Courtyard' })"
                                class="text-[11px] font-bold text-gold-400 hover:text-white transition">
                            View HD Portrait &rarr;
                        </button>
                        <a href="{{ asset('images/gallery/gallery-new-8.png') }}" download="Empress-Nyajesus-Courtyard-Monuments.png" class="text-slate-400 hover:text-gold-300" title="Download HD Portrait">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

{{-- SECTION 2: INTERACTIVE PHOTOGRAPHIC ARCHIVE WITH TABS & LIGHTBOX --}}
<section class="py-16 sm:py-24 bg-surface-card" x-data="{ activeTab: 'all' }">
    <div class="container-institutional">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <span class="text-xs font-bold text-gold-600 uppercase tracking-widest block">Authentic Photographic Record</span>
                <h2 class="font-serif font-extrabold text-2xl sm:text-3xl lg:text-4xl text-primary-950 mt-1">
                    Visual Archive & Leadership Summits
                </h2>
                <p class="text-sm text-slate-600 mt-2 max-w-2xl">
                    Explore high-resolution photographs documenting royal assemblies, community consultations, sovereign leadership, and the General Conference 2026.
                </p>
            </div>

            {{-- Category Filter Tabs --}}
            <div class="flex flex-wrap items-center gap-2 bg-slate-200/70 p-1.5 rounded-2xl shrink-0">
                <button type="button" 
                        @click="activeTab = 'all'" 
                        :class="activeTab === 'all' ? 'bg-primary-900 text-white shadow-sm' : 'text-slate-700 hover:text-primary-900'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    All Photographs
                </button>
                <button type="button" 
                        @click="activeTab = 'royal'" 
                        :class="activeTab === 'royal' ? 'bg-primary-900 text-white shadow-sm' : 'text-slate-700 hover:text-primary-900'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Sovereign Portraits
                </button>
                <button type="button" 
                        @click="activeTab = 'seals'" 
                        :class="activeTab === 'seals' ? 'bg-primary-900 text-white shadow-sm' : 'text-slate-700 hover:text-primary-900'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Official Seals
                </button>
                <button type="button" 
                        @click="activeTab = 'conference'" 
                        :class="activeTab === 'conference' ? 'bg-primary-900 text-white shadow-sm' : 'text-slate-700 hover:text-primary-900'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    General Conference
                </button>
                <button type="button" 
                        @click="activeTab = 'leadership'" 
                        :class="activeTab === 'leadership' ? 'bg-primary-900 text-white shadow-sm' : 'text-slate-700 hover:text-primary-900'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Leadership & Royal Dignitaries
                </button>
                <button type="button" 
                        @click="activeTab = 'heritage'" 
                        :class="activeTab === 'heritage' ? 'bg-primary-900 text-white shadow-sm' : 'text-slate-700 hover:text-primary-900'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Community & Assemblies
                </button>
            </div>
        </div>

        {{-- Photos Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            {{-- 0.1 Sovereign State Portrait 1 --}}
            <div x-show="activeTab === 'all' || activeTab === 'royal' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-1.png') }}', title: 'Empress Nyajesus Nyayecu - Imperial Sovereign Coronation Regalia' })">
                    <img src="{{ asset('images/gallery/gallery-new-1.png') }}" 
                         alt="Imperial Sovereign Coronation Portrait" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 mb-1">State Portrait</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Imperial Sovereign Coronation</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Crown, embroidered mantle, and National Flag at the Kingdom of Canaan dais.</p>
                </div>
            </div>

            {{-- 0.2 Sovereign State Portrait 2 --}}
            <div x-show="activeTab === 'all' || activeTab === 'royal' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-2.png') }}', title: 'Empress Nyajesus Nyayecu - Adwa Victory Memorial Hall State Portrait' })">
                    <img src="{{ asset('images/gallery/gallery-new-2.png') }}" 
                         alt="Adwa Victory Memorial Hall State Portrait" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 mb-1">State Portrait</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Adwa Victory Memorial Hall Portrait</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Inside Emperor Menelik II Palace in Addis Ababa, Ethiopia.</p>
                </div>
            </div>

            {{-- 0.3 Sovereign State Portrait 3 --}}
            <div x-show="activeTab === 'all' || activeTab === 'royal' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-3.png') }}', title: 'Coronation Ceremony at Royal Adwa Victory Palace with Scepter and Royal Mantle' })">
                    <img src="{{ asset('images/gallery/gallery-new-3.png') }}" 
                         alt="Coronation Ceremony at Royal Adwa Victory Palace" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 mb-1">State Portrait</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Coronation with Sovereign Scepter</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Before the golden equestrian statues of Emperor Menelik II with sovereign proclamation.</p>
                </div>
            </div>

            {{-- 0.4 Sovereign State Portrait 4 --}}
            <div x-show="activeTab === 'all' || activeTab === 'royal' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-4.png') }}', title: 'Empress Nyajesus Nyayecu - Imperial State Pavilion Portrait' })">
                    <img src="{{ asset('images/gallery/gallery-new-4.png') }}" 
                         alt="Imperial State Pavilion Portrait" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 mb-1">State Portrait</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Imperial State Pavilion Portrait</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Full-length sovereign portrait on the blue runner with the National Flag.</p>
                </div>
            </div>

            {{-- 0.5 Sovereign State Portrait 5 --}}
            <div x-show="activeTab === 'all' || activeTab === 'royal' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-5.png') }}', title: 'Empress Nyajesus Nyayecu - State Assembly Ceremonial Vestment' })">
                    <img src="{{ asset('images/gallery/gallery-new-5.png') }}" 
                         alt="State Assembly Ceremonial Vestment" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 mb-1">State Portrait</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Ceremonial Assembly Vestment</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Royal ceremonial lace vestment at the Kingdom of Canaan grand entrance.</p>
                </div>
            </div>

            {{-- 0.6 Sovereign State Portrait 6 --}}
            <div x-show="activeTab === 'all' || activeTab === 'royal' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-6.png') }}', title: 'Empress Nyajesus Nyayecu - Enthroned on the Golden Gilded Throne' })">
                    <img src="{{ asset('images/gallery/gallery-new-6.png') }}" 
                         alt="Enthroned on the Golden Gilded Throne" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 mb-1">State Portrait</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Enthroned on Golden Throne</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Full imperial coronation regalia on the carved gold velvet throne.</p>
                </div>
            </div>

            {{-- 0.7 Sovereign State Portrait 7 --}}
            <div x-show="activeTab === 'all' || activeTab === 'royal' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-7.png') }}', title: 'Empress Nyajesus Nyayecu - Standing in Grand Reception Hall' })">
                    <img src="{{ asset('images/gallery/gallery-new-7.png') }}" 
                         alt="Standing in Grand Reception Hall" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 mb-1">State Portrait</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Grand Reception Hall Portrait</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Golden silk gown in the royal reception hall of the Kingdom of Canaan.</p>
                </div>
            </div>

            {{-- 0.8 Sovereign State Portrait 8 --}}
            <div x-show="activeTab === 'all' || activeTab === 'royal' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-[3/4] bg-slate-950"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/gallery/gallery-new-8.png') }}', title: 'Empress Nyajesus Nyayecu - Royal Adwa Victory Palace Courtyard' })">
                    <img src="{{ asset('images/gallery/gallery-new-8.png') }}" 
                         alt="Royal Adwa Victory Palace Courtyard" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 mb-1">State Portrait</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Adwa Palace Courtyard Portrait</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Before the equestrian monument of Emperor Menelik II in Addis Ababa.</p>
                </div>
            </div>

            {{-- 1. Official Poster 2026 --}}
            <div x-show="activeTab === 'all' || activeTab === 'conference'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/conference-official-poster-2026.jpg') }}', title: 'Official General Conference 2026 Grand Banner with Accreditation Tiers' })">
                    <img src="{{ asset('images/conference-official-poster-2026.jpg') }}" 
                         alt="General Conference 2026 Grand Banner" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 mb-1">General Conference</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Official Conference 2026 Banner & Ticket Tiers</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Complete official convening poster featuring the Sovereign Patronage, plenary schedule, and dual USD/ETB accreditation tiers.</p>
                </div>
            </div>

            {{-- 2. Assembly Council Seal --}}
            <div x-show="activeTab === 'all' || activeTab === 'seals'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-square bg-primary-950/5 p-4 flex items-center justify-center"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-assembly-council.jpg') }}', title: 'Official Seal of the General Conference & Council' })">
                    <img src="{{ asset('images/seals/seal-assembly-council.jpg') }}" 
                         alt="General Conference & Council Seal" 
                         class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 mb-1">Official Seal</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Council General Conference Seal</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">The sovereign institutional crest with crowned lions, African globe, wisdom scriptures, and defensive shields.</p>
                </div>
            </div>

            {{-- 3. Supreme Court Seal --}}
            <div x-show="activeTab === 'all' || activeTab === 'seals'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-square bg-primary-950/5 p-4 flex items-center justify-center"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-supreme-court.jpg') }}', title: 'Official Seal of the Council Supreme Court' })">
                    <img src="{{ asset('images/seals/seal-supreme-court.jpg') }}" 
                         alt="Council Supreme Court Seal" 
                         class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-primary-900 mb-1">Judiciary Seal</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Council Supreme Court Seal</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Scales of Justice, gavel, legal pillars, and royal lions guarding truth and justice for the people.</p>
                </div>
            </div>

            {{-- 4. National Flag Paddle Seal --}}
            <div x-show="activeTab === 'all' || activeTab === 'seals' || activeTab === 'heritage'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-square bg-primary-950/5 p-4 flex items-center justify-center"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-flag-paddle.jpg') }}', title: 'National Flag & Sacred Nile Paddle Emblem' })">
                    <img src="{{ asset('images/seals/seal-flag-paddle.jpg') }}" 
                         alt="National Flag & Sacred Nile Paddle Emblem" 
                         class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 mb-1">Sacred Emblem</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">National Flag & Paddle Emblem</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">The sacred tricolor with the Golden Star of Hope and the sacred ceremonial wooden river paddle.</p>
                </div>
            </div>

            {{-- 5. Plenary Stage & Historic Address --}}
            <div x-show="activeTab === 'all' || activeTab === 'conference' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/conference-stage-real.jpg') }}', title: 'Presidential Address at the Global Assembly Plenary Hall' })">
                    <img src="{{ asset('images/conference-stage-real.jpg') }}" 
                         alt="Presidential Address at Assembly" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-primary-100 text-primary-900 mb-1">Plenary Session</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Presidential Keynote Address</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Dr. Rebecca Nyajesus Nyayecu Duen addressing international delegates and elders on unity and governance.</p>
                </div>
            </div>

            {{-- 6. Assembly Delegates Crowd --}}
            <div x-show="activeTab === 'all' || activeTab === 'conference' || activeTab === 'heritage'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/conference-crowd.jpg') }}', title: 'Assembly Delegates & Elders in Plenary Convocation' })">
                    <img src="{{ asset('images/conference-crowd.jpg') }}" 
                         alt="Assembly Delegates & Elders" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-sky-100 text-sky-900 mb-1">Delegation</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Global Delegates in Session</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Over 2,500 delegates from across the global diaspora and South Sudan convening in unified dialogue.</p>
                </div>
            </div>

            {{-- 7. Client Archive Photo 1 --}}
            <div x-show="activeTab === 'all' || activeTab === 'heritage'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/client/image1.jpeg') }}', title: 'Historic Cultural Assembly & Traditional Leadership Gathering' })">
                    <img src="{{ asset('images/client/image1.jpeg') }}" 
                         alt="Historic Cultural Gathering" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 mb-1">Heritage</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Traditional Leaders Council</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Paramount chiefs and elders gathering for ancestral peace ceremonies and cultural consultations.</p>
                </div>
            </div>

            {{-- 8. Client Archive Photo 2 --}}
            <div x-show="activeTab === 'all' || activeTab === 'heritage'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/client/image2.jpeg') }}', title: 'Community Solidarity & Cultural Preservation Council' })">
                    <img src="{{ asset('images/client/image2.jpeg') }}" 
                         alt="Community Solidarity Council" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-teal-100 text-teal-900 mb-1">Community Assembly</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Nile Basin Elder Dialogue</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Regional leaders convening to preserve customary law, cultural heritage, and youth mentorship.</p>
                </div>
            </div>

            {{-- 9. Client Archive Photo 3 --}}
            <div x-show="activeTab === 'all' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/client/image3.jpeg') }}', title: 'Executive Council Consultations & Strategic Planning' })">
                    <img src="{{ asset('images/client/image3.jpeg') }}" 
                         alt="Executive Council Consultations" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-purple-100 text-purple-900 mb-1">Leadership Summit</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Executive Council Dialogue</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Senior officeholders reviewing the international roadmap for good governance and global recognition.</p>
                </div>
            </div>

            {{-- 10. Client Archive Photo 7 --}}
            <div x-show="activeTab === 'all' || activeTab === 'heritage'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/client/image7.jpeg') }}', title: 'Historical Community Assembly & Traditional Regalia' })">
                    <img src="{{ asset('images/client/image7.jpeg') }}" 
                         alt="Historical Community Assembly" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-900 mb-1">Traditional Regalia</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Ancestral Ceremonial Assembly</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Honoring traditional spiritual leaders, chiefs, and community representatives in ceremonial dress.</p>
                </div>
            </div>

            {{-- 11. Client Archive Photo 8 --}}
            <div x-show="activeTab === 'all' || activeTab === 'conference' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/client/image8.jpeg') }}', title: 'Diplomatic Delegation & Sovereign Consultation' })">
                    <img src="{{ asset('images/client/image8.jpeg') }}" 
                         alt="Diplomatic Delegation" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-primary-900 mb-1">Diplomacy</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Diplomatic Mission Consultations</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Assembly ambassadors and regional liaisons coordinating peace initiatives across Eastern Africa.</p>
                </div>
            </div>

            {{-- 12. Client Archive Photo 10 --}}
            <div x-show="activeTab === 'all' || activeTab === 'heritage'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/client/image10.jpeg') }}', title: 'Community Elders Dialogue & Heritage Council' })">
                    <img src="{{ asset('images/client/image10.jpeg') }}" 
                         alt="Elders Heritage Council" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 mb-1">Community Heritage</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Nile Heritage Consultative Session</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Passing down the sacred oral histories, peace agreements, and traditional dispute resolutions.</p>
                </div>
            </div>

            {{-- 13. Client Archive Photo 15 --}}
            <div x-show="activeTab === 'all' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/client/image15.jpeg') }}', title: 'Assembly Leadership Session & Plenary Dialogue' })">
                    <img src="{{ asset('images/client/image15.jpeg') }}" 
                         alt="Assembly Leadership Session" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-purple-100 text-purple-900 mb-1">Governance</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Executive Secretariat Convening</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Ministers and directors drafting the operational guidelines for Diaspora affairs and education initiatives.</p>
                </div>
            </div>

            {{-- 14. Client Archive Photo 18 --}}
            <div x-show="activeTab === 'all' || activeTab === 'heritage'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/client/image18.jpeg') }}', title: 'Community Leaders Council & Reconciliation Assembly' })">
                    <img src="{{ asset('images/client/image18.jpeg') }}" 
                         alt="Community Leaders Council" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-teal-100 text-teal-900 mb-1">Peacebuilding</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Inter-Communal Reconciliation</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Grassroots peacebuilding summits fostering unity between Nilotic clans and regional partners.</p>
                </div>
            </div>

            {{-- 15. Client Archive Photo 21 --}}
            <div x-show="activeTab === 'all' || activeTab === 'leadership'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/client/image21.jpeg') }}', title: 'Leadership Advisory Council in Plenary Session' })">
                    <img src="{{ asset('images/client/image21.jpeg') }}" 
                         alt="Leadership Advisory Council" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-primary-100 text-primary-900 mb-1">Advisory</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Advisory Council Plenary</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Council advisors and scholarly fellows deliberating on economic self-reliance and community welfare.</p>
                </div>
            </div>

            {{-- 16. Client Archive Photo 26 --}}
            <div x-show="activeTab === 'all' || activeTab === 'heritage'"
                 class="group bg-white rounded-2xl overflow-hidden border border-surface-border shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative overflow-hidden cursor-pointer aspect-video bg-slate-900"
                     @click="$dispatch('open-lightbox', { img: '{{ asset('images/client/image26.jpeg') }}', title: 'Youth Empowerment & Cultural Heritage Summit' })">
                    <img src="{{ asset('images/client/image26.jpeg') }}" 
                         alt="Youth Empowerment Summit" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-primary-950/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="p-2 rounded-full bg-white/90 text-primary-950 shadow">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-rose-100 text-rose-900 mb-1">Youth & Women</span>
                    <h4 class="font-serif font-bold text-sm text-primary-950 leading-snug">Youth & Women Leadership Forum</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">Empowering the rising generation of scholars, entrepreneurs, and cultural stewards in the diaspora.</p>
                </div>
            </div>

        </div>

        {{-- Lightbox Instructions Notice --}}
        <div class="mt-12 text-center text-xs text-slate-500">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-200/60 font-medium">
                <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Tip: Click any image or seal to inspect in full resolution with the interactive lightbox viewer.
            </span>
        </div>

    </div>
</section>

{{-- SECTION 3: CALL TO ACTION --}}
<section class="py-16 bg-gradient-to-r from-primary-950 via-primary-900 to-primary-950 text-white text-center border-t border-gold-500/30">
    <div class="container-institutional max-w-3xl mx-auto">
        <span class="text-xs font-extrabold uppercase tracking-widest text-gold-400 bg-gold-500/10 px-3 py-1 rounded-full border border-gold-500/30">
            December 12, 2026 &bull; Addis Ababa, Ethiopia
        </span>
        <h3 class="font-serif font-extrabold text-2xl sm:text-3xl lg:text-4xl text-white mt-4">
            Be Part of History at the General Conference
        </h3>
        <p class="text-sm text-slate-300 mt-3 leading-relaxed">
            Secure your official delegate accreditation or join as a registered member to take your place in the global assembly.
        </p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('conference.register') }}" class="btn-gold !py-3.5 !px-8 text-xs uppercase tracking-wider font-bold shadow-lg">
                Register as Delegate &rarr;
            </a>
            <a href="{{ route('membership.apply') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl border-2 border-white/40 hover:border-white text-white text-xs uppercase tracking-wider font-bold hover:bg-white/10 transition">
                Apply for Membership
            </a>
        </div>
    </div>
</section>

@endsection


@extends('layouts.public')

@section('title', 'Assembly Leadership & Presidium | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Official verified profiles of Founder & President Dr. Rebecca Nyajesus Nyayecu Duen, Deputy President David Khoat Chuol Kuoth, and General Secretary James GokGok Pelpel.')

@section('content')

{{-- Header Banner --}}
<div class="relative bg-gradient-to-r from-primary-800 via-primary-700 to-primary-800 text-white py-16 sm:py-20 border-b-2 border-gold-400/40 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(#d4af37_1px,transparent_1px)] [background-size:24px_24px] opacity-15"></div>
    <div class="container-institutional relative z-10">
        <div class="max-w-3xl space-y-4">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-gold-400/40 text-gold-300 text-xs font-bold uppercase tracking-widest backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                Official Executive Registry
            </div>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight">
                Assembly Leadership & Presidium
            </h1>
            <p class="text-sm sm:text-base text-blue-100 leading-relaxed max-w-2xl">
                The verified officeholders guiding institutional governance, diplomatic engagement, cultural preservation, and global community unity.
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-[#FAFBFD]">
    <div class="container-institutional max-w-6xl space-y-16">
        
        {{-- High Council & Presidium Collective Showcase --}}
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-sm space-y-6">
            <div class="space-y-2 border-b border-slate-100 pb-4">
                <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Sovereign Plenary</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-slate-900">
                    The High Council & Royal Assembly
                </h2>
                <p class="text-xs sm:text-sm text-slate-600">
                    The sovereign leadership convocation convening under divine stewardship for the unity, dignity, and collective prosperity of the Naath Nuer people worldwide.
                </p>
            </div>

            <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-md group">
                <img src="{{ asset('images/client/image1.jpeg') }}" alt="The High Council in Royal Blue and Gold" class="w-full h-[420px] object-cover object-top group-hover:scale-105 transition-transform duration-700">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs pt-2">
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200">
                    <strong class="text-slate-900 block font-bold text-sm">Divine Stewardship</strong>
                    <p class="text-slate-500 mt-1">Guided by sovereign faith, ancestral continuity, and ethical responsibility to the community.</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200">
                    <strong class="text-slate-900 block font-bold text-sm">Council of Elders</strong>
                    <p class="text-slate-500 mt-1">Traditional guardians of peace, customary jurisprudence, and inter-clan harmony.</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200">
                    <strong class="text-slate-900 block font-bold text-sm">Global Secretariats</strong>
                    <p class="text-slate-500 mt-1">Professional administration executing international partnerships, youth programs, and humanitarian relief.</p>
                </div>
            </div>
        </div>

        {{-- Executive Dossiers --}}
        <div class="space-y-10">
            @foreach($leaders as $leader)
            @php
                $photo = $leader->photo_path;
                $photoUrl = null;
                if ($photo) {
                    $photoUrl = str_starts_with($photo, 'images/') ? asset($photo) : asset('storage/' . $photo);
                }
                // For Founder & President, use high-resolution royal portrait if available
                if (str_contains(strtolower($leader->position), 'president') && !str_contains(strtolower($leader->position), 'deputy')) {
                    $photoUrl = asset('images/client/image30.jpeg');
                } elseif (str_contains(strtolower($leader->name), 'khoat') || str_contains(strtolower($leader->position), 'deputy')) {
                    $photoUrl = asset('images/leaders/david-khoat-hd.jpg');
                } elseif (str_contains(strtolower($leader->name), 'gokgok') || str_contains(strtolower($leader->position), 'secretary')) {
                    $photoUrl = asset('images/leaders/gokgok-pelpel-hd.jpg');
                }
            @endphp
            <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 shadow-sm hover:border-gold-400 transition-all duration-300">
                <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 items-start">
                    
                    {{-- Portrait Box --}}
                    <div class="flex flex-col items-center shrink-0 mx-auto lg:mx-0 text-center space-y-4">
                        <div class="w-48 h-48 sm:w-56 sm:h-56 rounded-full p-1.5 bg-gradient-to-tr from-gold-500 via-amber-300 to-gold-500 shadow-xl overflow-hidden relative group">
                            <div class="w-full h-full rounded-full overflow-hidden bg-slate-950">
                                @if($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="{{ $leader->name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center font-serif text-5xl font-bold text-gold-300 bg-primary-900">
                                        {{ substr($leader->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Verified Badge --}}
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-primary-900 border border-blue-200 text-[11px] font-bold">
                            <svg class="w-3.5 h-3.5 text-gold-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Verified Officeholder</span>
                        </div>
                    </div>

                    {{-- Dossier Content --}}
                    <div class="flex-1 space-y-5 text-center lg:text-left">
                        
                        <div class="space-y-2 border-b border-slate-100 pb-5">
                            <span class="inline-block px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-widest bg-gold-400 text-slate-950 shadow-sm">
                                {{ $leader->position }}
                            </span>
                            <h2 class="text-2xl sm:text-4xl font-serif font-bold text-slate-900 tracking-tight">
                                {{ $leader->name }}
                            </h2>
                            <p class="text-xs text-gold-700 font-bold uppercase tracking-wider">
                                Naath Nuer Leadership Global Assembly
                            </p>
                        </div>

                        {{-- Biography Narrative --}}
                        <div class="text-xs sm:text-sm text-slate-600 leading-relaxed space-y-3 font-normal">
                            <p>{{ $leader->biography }}</p>
                        </div>

                        {{-- Academic Doctorates (Specifically for Dr. Rebecca) --}}
                        @if(str_contains(strtolower($leader->position), 'president') && !str_contains(strtolower($leader->position), 'deputy'))
                        <div class="p-5 bg-[#FFFDF9] rounded-2xl border border-amber-200/90 space-y-3 text-xs">
                            <div class="flex items-center gap-2 text-gold-800 font-bold uppercase tracking-wider text-[11px]">
                                <span>🎓</span> Verified Academic Credentials & Honours:
                            </div>
                            <p class="text-slate-700 leading-relaxed">
                                <strong>Doctor of Philosophy (Ph.D.) in Leadership and Global Development</strong>, and <strong>Doctor of Philosophy (Ph.D.) in History and Theology</strong>. Conferred by Kingdom UAS University in formal recognition of outstanding research, dedication to cultural history, and international community development.
                            </p>
                            <div class="pt-2 flex items-center gap-3">
                                <a href="{{ asset('images/client/image28.jpeg') }}" target="_blank" class="text-primary-700 hover:text-gold-700 font-bold underline">
                                    View Doctoral Certificate &rarr;
                                </a>
                            </div>
                        </div>
                        @endif

                        {{-- Executive Responsibilities --}}
                        @if($leader->responsibilities)
                        <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-2 text-xs">
                            <strong class="text-slate-900 font-bold uppercase tracking-wider text-[11px] flex items-center gap-2 justify-center lg:justify-start">
                                <span class="text-gold-600">✦</span> Executive Mandate & Responsibilities:
                            </strong>
                            <p class="text-slate-600 leading-relaxed">
                                {{ $leader->responsibilities }}
                            </p>
                        </div>
                        @endif

                        {{-- Direct Official Liaison / Contact --}}
                        <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-4 text-xs font-semibold">
                            @if($leader->public_email)
                            <a href="mailto:{{ $leader->public_email }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 text-slate-800 hover:bg-slate-200 transition">
                                <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>{{ $leader->public_email }}</span>
                            </a>
                            @endif

                            @if($leader->phone_number)
                            <a href="tel:{{ $leader->phone_number }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 text-slate-800 hover:bg-slate-200 transition">
                                <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>{{ $leader->phone_number }}</span>
                            </a>
                            @endif
                        </div>

                    </div>

                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>

@endsection

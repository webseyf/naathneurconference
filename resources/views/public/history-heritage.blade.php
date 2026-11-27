@extends('layouts.public')

@section('title', 'History & Cultural Heritage | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Academic research and documented cultural heritage of the Naath (Nuer) community, Thok Nath language, ancestral migration from Canaan to Gambella Ethiopia, and historical preservation.')

@section('content')

{{-- Header Banner --}}
<div class="bg-gradient-to-r from-primary-800 via-primary-700 to-primary-800 text-white py-16 sm:py-20 border-b-2 border-gold-400/40 relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(#d4af37_1px,transparent_1px)] [background-size:24px_24px] opacity-15"></div>
    <div class="container-institutional relative z-10">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-300">Cultural Legacy & Ancestral Documentation</span>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white">
                Naath History & Heritage
            </h1>
            <p class="text-sm sm:text-base text-blue-100">
                A factual, respectful exploration of Naath cultural identity, ancestral origins, spiritual leadership, and Thok Nath linguistic preservation.
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-[#FAFBFD]">
    <div class="container-institutional">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            {{-- Main Column --}}
            <div class="lg:col-span-8 space-y-10">
                
                {{-- Ancestral Journey Visual Showcase --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="space-y-2 border-b border-slate-100 pb-4">
                        <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Ancestral Timeline</span>
                        <h2 class="text-2xl font-serif font-bold text-slate-900">
                            From Ancient Canaan to Egypt, Sudan & Gambella, Ethiopia
                        </h2>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            The historic chronicles preserved by the Naath Nuer community recording ancient origins, generational migrations, and sovereign identity.
                        </p>
                    </div>

                    <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-md">
                        <img src="{{ asset('images/client/image11.jpeg') }}" alt="From Canaan to Ethiopia and Sudan - Our Ancestral Journey" class="w-full h-auto object-contain">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                            <strong class="text-slate-900 block font-bold">12th Century Roots</strong>
                            <p class="text-slate-500 mt-0.5">Origins documented from the ancient lands of Canaan and the Nile corridor.</p>
                        </div>
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                            <strong class="text-slate-900 block font-bold">Egyptian Corridor</strong>
                            <p class="text-slate-500 mt-0.5">Generational movement southward along the Nile into Sudan and western Ethiopia.</p>
                        </div>
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                            <strong class="text-slate-900 block font-bold">Gambella Settlement</strong>
                            <p class="text-slate-500 mt-0.5">Establishing fertile homelands, living traditions, and pastoral governance.</p>
                        </div>
                    </div>
                </div>

                {{-- Prophet Nyeguech & Lajor Heritage Section --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="space-y-2 border-b border-slate-100 pb-4">
                        <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">Spiritual & Traditional Pioneers</span>
                        <h2 class="text-2xl font-serif font-bold text-slate-900">
                            Prophet Nyeguech & Lajor: The Journey to Gambella, Ethiopia
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm group">
                            <img src="{{ asset('images/client/image14.jpeg') }}" alt="Prophet Nyeguech and Lajor" class="w-full h-64 object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <div class="p-3 bg-slate-50 text-slate-800 text-xs">
                                <strong class="block font-bold">Prophet Nyeguech & Lajor</strong>
                                <span class="text-slate-500 text-[11px]">Holy women leader, seer, and holy warrior leader.</span>
                            </div>
                        </div>

                        <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm group">
                            <img src="{{ asset('images/client/image17.jpeg') }}" alt="Arrival in Gambella Ethiopia" class="w-full h-64 object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <div class="p-3 bg-slate-50 text-slate-800 text-xs">
                                <strong class="block font-bold">Arrival in Gambella</strong>
                                <span class="text-slate-500 text-[11px]">A new home and a new chapter in Naath Nuer history.</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Academic Research Foundation --}}
                <div class="p-6 bg-white rounded-3xl border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-primary-800 text-white">
                            Scholarly References
                        </span>
                        <span class="text-xs font-bold text-slate-900">Peer-Reviewed Academic Literature</span>
                    </div>

                    <div class="space-y-4 text-xs text-slate-700">
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <h4 class="font-bold text-slate-900 font-serif text-sm">Tatiana Reid (2023/2024) — Linguistic Research on Thok Nath</h4>
                            <p class="text-slate-600 mt-1 italic">Nuer, Journal of the International Phonetic Association, Cambridge University Press.</p>
                            <p class="text-slate-600 mt-1">This rigorous linguistic analysis documents the phonetic, phonological, and tonal structures of Thok Nath, confirming its unique grammatical richness within the Nilo-Saharan language family.</p>
                            <a href="https://doi.org/10.1017/S0025100323000191" target="_blank" class="text-primary-700 font-bold hover:underline inline-flex items-center gap-1 mt-2">
                                <span>DOI: 10.1017/S0025100323000191</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>

                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                            <h4 class="font-bold text-slate-900 font-serif text-sm">Shimels Ayele Yalew (2022) — Regional History & Integration</h4>
                            <p class="text-slate-600 mt-1 italic">Efforts and Challenges of Integrating Peripheral Ethnic Groups into Ethiopia 1902–1974: The Case of Nuer/Naath, Ethiopian Journal of Social Sciences, Bahir Dar University.</p>
                            <p class="text-slate-600 mt-1">Examines the historical, demographic, and administrative integration of Naath communities in the Gambella region of western Ethiopia from early modern to contemporary periods.</p>
                            <a href="https://journals.bdu.edu.et/index.php/ejss/article/view/1036" target="_blank" class="text-primary-700 font-bold hover:underline inline-flex items-center gap-1 mt-2">
                                <span>Bahir Dar University Repository</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Sidebar Column --}}
            <div class="lg:col-span-4 space-y-6">
                
                {{-- Sacred Seer Heritage Visual --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-4 shadow-sm space-y-3 text-xs">
                    <img src="{{ asset('images/client/image27.jpeg') }}" alt="Spiritual Priestess Heritage" class="w-full h-72 object-cover rounded-2xl">
                    <div class="p-2 space-y-1">
                        <strong class="text-slate-900 block font-bold text-sm">Spiritual Traditions & Faith</strong>
                        <p class="text-slate-500 leading-relaxed">Preserving spiritual vestments, sacred rites, and traditional community ethics passed down across generations.</p>
                    </div>
                </div>

                <div class="p-6 bg-white rounded-3xl border border-slate-200 space-y-3 text-xs shadow-sm">
                    <h4 class="font-serif font-bold text-base text-slate-900 pb-2 border-b border-slate-100">
                        Geographical Presence
                    </h4>
                    <p class="text-slate-600 leading-relaxed">
                        Naath communities have long inhabited contiguous lands spanning <strong>South Sudan</strong> (including Unity, Upper Nile, and Jonglei regions) and the <strong>Gambella region of western Ethiopia</strong>, as well as an active global diaspora across Africa, North America, Australia, and Europe.
                    </p>
                </div>

                <div class="p-6 bg-gradient-to-br from-primary-900 to-primary-950 text-white rounded-3xl border border-gold-400/30 space-y-3 text-xs shadow-md">
                    <h4 class="font-serif font-bold text-sm text-gold-300 pb-2 border-b border-white/10">
                        Thok Nath Language Preservation
                    </h4>
                    <p class="text-slate-300 leading-relaxed">
                        The preservation and intergenerational transmission of <em>Thok Nath</em> represents one of the Assembly’s core cultural priorities, supporting educational materials and youth linguistic learning.
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection

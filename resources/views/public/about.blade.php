@extends('layouts.public')

@section('title', 'About the Assembly | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Learn about the mission, vision, stated objectives and leadership of the Naath Nuer Leadership Global Assembly General Conference.')

@section('content')

{{-- Header Banner --}}
<div class="bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-16 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-400">Institutional Profile</span>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white">
                About the Assembly
            </h1>
            <p class="text-sm sm:text-base text-gray-200">
                A global institutional platform dedicated to leadership development, community unity, cultural heritage preservation, and international cooperation.
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-white">
    <div class="container-institutional">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            {{-- Main Content Column --}}
            <div class="lg:col-span-8 space-y-10">
                
                {{-- Dynamic Page Content from Database --}}
                @if($page)
                <div class="prose max-w-none text-gray-800 leading-relaxed text-sm space-y-4">
                    {!! $page->content !!}
                </div>
                @else
                <div class="space-y-4 text-sm text-gray-700 leading-relaxed">
                    <p>The <strong>Naath Nuer Leadership Global Assembly General Conference</strong> serves as an international convening body for community leadership, dialogue, and collaborative governance.</p>
                </div>
                @endif

                {{-- Stated Objectives Grid --}}
                <div class="pt-8 border-t border-surface-border">
                    <h3 class="text-2xl font-serif font-bold text-primary-950 mb-6">
                        Stated Institutional Objectives
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-surface rounded-xl border border-surface-border text-xs space-y-1">
                            <strong class="text-primary-900 block font-serif text-sm">1. Connecting Communities</strong>
                            <p class="text-gray-600">Linking Naath Nuer communities and supporters internationally to foster mutual understanding and solidarity.</p>
                        </div>
                        <div class="p-4 bg-surface rounded-xl border border-surface-border text-xs space-y-1">
                            <strong class="text-primary-900 block font-serif text-sm">2. Leadership & Good Governance</strong>
                            <p class="text-gray-600">Promoting integrity, accountability, and ethical governance across community leadership structures.</p>
                        </div>
                        <div class="p-4 bg-surface rounded-xl border border-surface-border text-xs space-y-1">
                            <strong class="text-primary-900 block font-serif text-sm">3. Unity & Community Cooperation</strong>
                            <p class="text-gray-600">Encouraging harmony, collective welfare, and constructive engagement among community bodies.</p>
                        </div>
                        <div class="p-4 bg-surface rounded-xl border border-surface-border text-xs space-y-1">
                            <strong class="text-primary-900 block font-serif text-sm">4. Cultural Heritage Preservation</strong>
                            <p class="text-gray-600">Supporting the documentation, preservation, and education of Thok Nath language and traditions.</p>
                        </div>
                        <div class="p-4 bg-surface rounded-xl border border-surface-border text-xs space-y-1">
                            <strong class="text-primary-900 block font-serif text-sm">5. Community Development</strong>
                            <p class="text-gray-600">Promoting socio-economic initiatives, education, capacity building, and community well-being.</p>
                        </div>
                        <div class="p-4 bg-surface rounded-xl border border-surface-border text-xs space-y-1">
                            <strong class="text-primary-900 block font-serif text-sm">6. Women’s & Youth Inclusion</strong>
                            <p class="text-gray-600">Ensuring full, equitable participation of women and emerging youth in community decision-making.</p>
                        </div>
                        <div class="p-4 bg-surface rounded-xl border border-surface-border text-xs space-y-1">
                            <strong class="text-primary-900 block font-serif text-sm">7. Peacebuilding Cooperation</strong>
                            <p class="text-gray-600">Supporting peaceful dispute resolution, dialogue, and humanitarian cooperation.</p>
                        </div>
                        <div class="p-4 bg-surface rounded-xl border border-surface-border text-xs space-y-1">
                            <strong class="text-primary-900 block font-serif text-sm">8. International Engagement</strong>
                            <p class="text-gray-600">Facilitating partnerships and institutional engagement with multilateral and non-governmental bodies.</p>
                        </div>
                    </div>
                </div>

                {{-- Official Seals of the Assembly --}}
                <div class="mt-12 pt-8 border-t border-surface-border">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-gold-600 block">Constitutional Insignia</span>
                            <h3 class="font-serif font-bold text-2xl text-primary-950">Official Seals of the Assembly</h3>
                        </div>
                        <a href="{{ route('gallery') }}" class="text-xs font-bold text-primary-700 hover:text-gold-600 inline-flex items-center gap-1 transition">
                            <span>View Full Gallery &rarr;</span>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-white rounded-xl p-4 border border-surface-border shadow-sm text-center flex flex-col items-center justify-between cursor-pointer hover:shadow-md transition"
                             @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-assembly-council.jpg') }}', title: 'Official Seal of the Assembly Council & General Conference' })">
                            <img src="{{ asset('images/seals/seal-assembly-council.jpg') }}" alt="Assembly Council Seal" class="w-24 h-24 object-contain">
                            <span class="font-serif font-bold text-xs text-primary-950 mt-3 block">Assembly Council Seal</span>
                            <span class="text-[10px] text-gold-700 font-semibold mt-0.5">General Conference</span>
                        </div>
                        <div class="bg-white rounded-xl p-4 border border-surface-border shadow-sm text-center flex flex-col items-center justify-between cursor-pointer hover:shadow-md transition"
                             @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-supreme-court.jpg') }}', title: 'Official Seal of the Council Supreme Court' })">
                            <img src="{{ asset('images/seals/seal-supreme-court.jpg') }}" alt="Supreme Court Seal" class="w-24 h-24 object-contain">
                            <span class="font-serif font-bold text-xs text-primary-950 mt-3 block">Supreme Court Seal</span>
                            <span class="text-[10px] text-primary-700 font-semibold mt-0.5">Judicial Integrity</span>
                        </div>
                        <div class="bg-white rounded-xl p-4 border border-surface-border shadow-sm text-center flex flex-col items-center justify-between cursor-pointer hover:shadow-md transition"
                             @click="$dispatch('open-lightbox', { img: '{{ asset('images/seals/seal-flag-paddle.jpg') }}', title: 'National Flag & Sacred Nile Paddle Emblem' })">
                            <img src="{{ asset('images/seals/seal-flag-paddle.jpg') }}" alt="National Flag & Paddle Emblem" class="w-24 h-24 object-contain">
                            <span class="font-serif font-bold text-xs text-primary-950 mt-3 block">National Flag & Paddle</span>
                            <span class="text-[10px] text-emerald-700 font-semibold mt-0.5">Sacred Nile Emblem</span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Sidebar Column --}}
            <div class="lg:col-span-4 space-y-6">
                
                {{-- Quick Institutional Facts --}}
                <div class="p-6 bg-surface rounded-2xl border border-surface-border space-y-4 text-xs">
                    <h4 class="font-serif font-bold text-base text-primary-950 pb-2 border-b border-surface-border">
                        Assembly Summary
                    </h4>
                    <div class="space-y-3 text-gray-700">
                        <div>
                            <span class="text-gray-400 block text-[10px] uppercase font-bold tracking-wider">Official Organization Name</span>
                            <span class="font-bold text-primary-900">Naath Nuer Leadership Global Assembly General Conference</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-[10px] uppercase font-bold tracking-wider">Official Headquarters</span>
                            <span class="font-semibold text-gray-800">Addis Ababa, Ethiopia</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-[10px] uppercase font-bold tracking-wider">Official Domain</span>
                            <span class="font-semibold text-primary-700">https://www.naathnuerassembly.com</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-[10px] uppercase font-bold tracking-wider">Upcoming General Conference</span>
                            <span class="font-bold text-gold-700">December 12, 2026 (Addis Ababa)</span>
                        </div>
                    </div>
                </div>

                {{-- Executive Officeholders --}}
                <div class="p-6 bg-white rounded-2xl border border-surface-border shadow-sm space-y-4 text-xs">
                    <h4 class="font-serif font-bold text-base text-primary-950 pb-2 border-b border-surface-border">
                        Executive Officers
                    </h4>
                    <div class="space-y-3">
                        @foreach($leaders as $l)
                        <div class="pb-2 border-b border-gray-100 last:border-0">
                            <strong class="text-primary-950 block">{{ $l->name }}</strong>
                            <span class="text-gold-600 text-[11px] font-semibold">{{ $l->position }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('leadership') }}" class="text-primary-700 font-bold hover:underline">
                            View Detailed Profiles &rarr;
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection

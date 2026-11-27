@extends('layouts.public')

@section('title', $programme->title . ' | Programmes | Naath Nuer Leadership Global Assembly')
@section('meta_description', $programme->summary)

@section('content')

{{-- Header Banner --}}
<div class="relative bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-14 sm:py-16 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('programmes') }}" class="text-xs text-gold-300 hover:text-white uppercase tracking-wider font-semibold transition flex items-center gap-1">
                    <span>&larr;</span> All Programmes
                </a>
                <span class="text-gray-500">/</span>
                <span class="text-xs uppercase tracking-wider text-gray-300 font-medium">{{ $programme->focus_area }}</span>
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-serif font-bold text-white tracking-tight leading-tight">
                {{ $programme->title }}
            </h1>
            <p class="text-sm sm:text-base text-gray-200 leading-relaxed max-w-2xl">
                {{ $programme->summary }}
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-surface">
    <div class="container-institutional">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            {{-- Main Column --}}
            <div class="lg:col-span-8 space-y-8">
                
                {{-- Programme Overview Card --}}
                <div class="bg-white rounded-2xl border border-surface-border p-8 sm:p-10 shadow-sm space-y-6">
                    <div class="border-b border-surface-border pb-4 flex items-center justify-between">
                        <span class="text-xs font-bold text-gold-700 uppercase tracking-widest">
                            Programme Architecture & Scope
                        </span>
                        <span class="badge-institutional bg-primary-50 text-primary-800 border border-primary-200 text-xs">
                            {{ $programme->focus_area }}
                        </span>
                    </div>

                    <div class="prose max-w-none text-gray-800 leading-relaxed text-sm space-y-4">
                        <p class="text-base text-gray-700 leading-relaxed font-medium">
                            {{ $programme->description }}
                        </p>
                    </div>

                    @if($programme->strategic_objectives)
                    <div class="mt-8 p-6 sm:p-8 bg-surface rounded-2xl border-2 border-gold-400/30 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-gold-500/20 text-gold-600 flex items-center justify-center font-bold">
                                ✓
                            </div>
                            <h3 class="font-serif font-bold text-lg text-primary-950">
                                Strategic Objectives & Target Deliverables
                            </h3>
                        </div>
                        <div class="text-xs sm:text-sm text-gray-700 leading-relaxed whitespace-pre-line pl-11">
                            {{ $programme->strategic_objectives }}
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Implementation Note --}}
                <div class="p-6 bg-ivory rounded-2xl border border-gold-300 text-xs text-gray-700 space-y-2">
                    <strong class="font-bold text-primary-950 flex items-center gap-2">
                        <span class="text-gold-600">ℹ</span> Programme Implementation Framework:
                    </strong>
                    <p class="leading-relaxed">
                        This initiative operates under the Assembly's governance framework. Individual activities, regional committees, and capacity workshops are coordinated in consultation with community stakeholders and partner organizations.
                    </p>
                </div>

                {{-- Action Navigation --}}
                <div class="pt-6 flex flex-wrap items-center justify-between gap-4">
                    <a href="{{ route('programmes') }}" class="btn-secondary !text-xs font-semibold">
                        &larr; Back to Programmes Overview
                    </a>
                    <a href="{{ route('contact') }}" class="btn-gold !text-xs font-bold uppercase tracking-wider">
                        Inquire About This Programme &rarr;
                    </a>
                </div>

            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-4 space-y-6">
                
                {{-- Quick Institutional Info --}}
                <div class="bg-white rounded-2xl border border-surface-border p-6 space-y-4 shadow-sm text-xs">
                    <h4 class="font-serif font-bold text-base text-primary-950 pb-3 border-b border-surface-border">
                        Assembly Thematic Areas
                    </h4>
                    <div class="space-y-3">
                        @foreach($relatedProgrammes as $rel)
                        <div class="pb-2.5 border-b border-gray-100 last:border-0">
                            <a href="{{ route('programmes.detail', $rel->slug) }}" class="font-bold text-primary-950 hover:text-gold-600 transition block text-xs">
                                {{ $rel->title }}
                            </a>
                            <span class="text-[10px] text-gray-400 uppercase font-semibold">{{ $rel->focus_area }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Get Involved Card --}}
                <div class="p-6 bg-gradient-to-br from-primary-950 to-primary-900 text-white rounded-2xl border border-gold-400/30 space-y-4 text-xs shadow-institutional">
                    <div class="flex items-center gap-2 text-gold-400 font-bold uppercase text-[11px] tracking-wider">
                        <span>✦</span> Collaborate With Us
                    </div>
                    <h4 class="font-serif font-bold text-base text-white">
                        Propose a Partnership
                    </h4>
                    <p class="text-gray-300 leading-relaxed">
                        Are you an educator, community elder, researcher, or youth organizer seeking to collaborate with this Assembly initiative?
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('partnerships') }}" class="btn-gold !py-2.5 w-full text-center text-xs font-bold uppercase tracking-wider block">
                            Submit Proposal &rarr;
                        </a>
                    </div>
                </div>

                {{-- Official Publications Link --}}
                <div class="p-6 bg-white rounded-2xl border border-surface-border space-y-3 text-xs">
                    <h4 class="font-serif font-bold text-sm text-primary-950">
                        Related Documentation
                    </h4>
                    <p class="text-gray-600 leading-relaxed">
                        Access published Assembly policy documents, strategic declarations, and cultural research briefs.
                    </p>
                    <a href="{{ route('documents') }}" class="text-xs font-bold text-gold-600 hover:text-gold-700 block">
                        Browse Document Library &rarr;
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection

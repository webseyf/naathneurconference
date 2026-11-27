@extends('layouts.public')

@section('title', 'Privacy Policy & Data Notice | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Official privacy policy and delegate data protection notice of the Naath Nuer Leadership Global Assembly General Conference.')

@section('content')

{{-- Header Banner --}}
<div class="bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-16 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-400">Institutional Notice</span>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white">
                Privacy Policy & Data Notice
            </h1>
            <p class="text-sm sm:text-base text-gray-200">
                Our institutional commitments to confidentiality, responsible data management, and delegate privacy.
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-white">
    <div class="container-institutional max-w-4xl">
        
        <div class="space-y-8 text-xs sm:text-sm text-gray-800 leading-relaxed">
            
            @if($page)
            <div class="prose max-w-none space-y-4">
                {!! $page->content !!}
            </div>
            @endif

            <div class="p-6 bg-surface rounded-2xl border border-surface-border space-y-3">
                <h4 class="font-serif font-bold text-base text-primary-950">Data Access Inquiries & Contact</h4>
                <p>
                    For questions regarding your delegate information, correction requests, or privacy inquiries, contact the Secretariat Data Officer:
                </p>
                <div class="pt-1 text-xs">
                    <p><strong>Email:</strong> <a href="mailto:Nyajesusnyayecu@gmail.com" class="text-primary-700 underline font-semibold">Nyajesusnyayecu@gmail.com</a></p>
                    <p><strong>Phone:</strong> <a href="tel:+251956364099" class="text-primary-700 font-semibold">+251 956 364 099</a></p>
                    <p><strong>Headquarters:</strong> Addis Ababa, Ethiopia</p>
                </div>
            </div>

            <div class="pt-6 border-t border-surface-border flex items-center justify-between text-xs text-gray-500">
                <span>Last updated: November 2026</span>
                <a href="{{ route('home') }}" class="text-primary-700 font-semibold hover:underline">&larr; Return to Homepage</a>
            </div>

        </div>

    </div>
</div>

@endsection


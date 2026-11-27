@extends('layouts.public')

@section('title', $article->title . ' | Official Notice')
@section('meta_description', $article->excerpt ?? Str::limit(strip_tags($article->content), 150))
@section('og_title', $article->title)
@section('og_type', 'article')

@section('content')

{{-- Header Banner --}}
<div class="bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-14 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-4xl space-y-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('news') }}" class="text-xs text-gold-300 hover:underline uppercase tracking-wider font-semibold">&larr; All News</a>
                <span class="text-gray-400">/</span>
                <span class="text-xs uppercase tracking-wider text-gray-300">{{ $article->category ? $article->category->name : 'Communiqué' }}</span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-serif font-bold text-white leading-tight">
                {{ $article->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-4 text-xs text-gray-300 pt-1">
                <span>Published: <strong>{{ $article->published_at ? $article->published_at->format('F d, Y') : '' }}</strong></span>
                <span>&bull;</span>
                <span>Department: <strong>{{ $article->department }}</strong></span>
                <span>&bull;</span>
                <span>Issuer: <strong>{{ $article->author_name }}</strong></span>
            </div>
        </div>
    </div>
</div>

<div class="py-16 bg-white">
    <div class="container-institutional">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <div class="lg:col-span-8 space-y-8">
                
                @if($article->featured_image)
                <div class="rounded-2xl overflow-hidden border border-surface-border shadow-sm max-h-96">
                    <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                </div>
                @endif

                {{-- Excerpt Highlight --}}
                @if($article->excerpt)
                <div class="p-6 bg-surface rounded-2xl border-l-4 border-gold-500 text-sm font-medium text-gray-800 leading-relaxed italic">
                    {{ $article->excerpt }}
                </div>
                @endif

                {{-- Full Content --}}
                <div class="prose max-w-none text-gray-800 leading-relaxed text-sm sm:text-base space-y-4">
                    {!! nl2br(e($article->content)) !!}
                </div>

                {{-- Official Attestation Box --}}
                <div class="pt-8 border-t border-surface-border text-xs text-gray-600 flex items-center justify-between">
                    <div>
                        <span class="block font-bold text-primary-950 uppercase text-[10px] tracking-wider">Official Document Verification</span>
                        <span>Issued by the Secretariat Information Bureau</span>
                    </div>
                    <a href="{{ route('news') }}" class="btn-secondary !text-xs font-semibold">
                        &larr; Back to Notices
                    </a>
                </div>

            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-4 space-y-6">
                
                @if($relatedArticles->count() > 0)
                <div class="p-6 bg-surface rounded-2xl border border-surface-border space-y-4 text-xs">
                    <h4 class="font-serif font-bold text-base text-primary-950 pb-2 border-b border-surface-border">
                        Related Communiqués
                    </h4>
                    <div class="space-y-3">
                        @foreach($relatedArticles as $rel)
                        <div class="pb-2 border-b border-gray-100 last:border-0">
                            <a href="{{ route('news.show', $rel->slug) }}" class="font-bold text-primary-900 hover:text-gold-600 block text-xs">
                                {{ $rel->title }}
                            </a>
                            <span class="text-[10px] text-gray-400">{{ $rel->published_at ? $rel->published_at->format('M d, Y') : '' }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="p-6 bg-primary-950 text-white rounded-2xl border border-gold-400/30 space-y-3 text-xs">
                    <h4 class="font-serif font-bold text-sm text-gold-400 pb-2 border-b border-primary-800">
                        Media & Press Inquiries
                    </h4>
                    <p class="text-gray-300 leading-relaxed">
                        For press credentials, interviews, and official statements, please address inquiries to the General Secretariat.
                    </p>
                    <p class="pt-1">
                        <a href="mailto:Nyajesusnyayecu@gmail.com" class="text-gold-300 underline font-semibold">Nyajesusnyayecu@gmail.com</a>
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection


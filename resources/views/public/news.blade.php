@extends('layouts.public')

@section('title', 'News & Communiqués | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Official press statements, conference announcements and institutional communiqués from the General Secretariat.')

@section('content')

{{-- Header Banner --}}
<div class="bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-16 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-400">Secretariat Information</span>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white">
                News & Official Notices
            </h1>
            <p class="text-sm sm:text-base text-gray-200">
                Official communiqués, General Conference updates, and statements approved by the Assembly leadership.
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-white">
    <div class="container-institutional">
        
        {{-- Filters & Search Bar --}}
        <div class="flex flex-col lg:flex-row items-center justify-between gap-4 mb-12 pb-6 border-b border-surface-border">
            
            {{-- Category Filter Pills --}}
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('news') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ empty($selectedCategory) ? 'bg-primary-900 text-gold-300 font-bold' : 'bg-surface text-gray-700 hover:bg-gray-200' }}">
                    All Announcements
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('news', ['category' => $cat->slug]) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $selectedCategory == $cat->slug ? 'bg-primary-900 text-gold-300 font-bold' : 'bg-surface text-gray-700 hover:bg-gray-200' }}">
                    {{ $cat->name }}
                </a>
                @endforeach
            </div>

            {{-- Search Input --}}
            <form action="{{ route('news') }}" method="GET" class="w-full lg:w-72">
                @if($selectedCategory)
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <div class="relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Search notices..."
                           class="w-full pl-9 pr-4 py-2 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </form>

        </div>

        {{-- Featured Article (if present) --}}
        @if($featured && $articles->currentPage() == 1)
        <div class="mb-14">
            <div class="card-institutional overflow-hidden p-6 sm:p-10 bg-gradient-to-br from-surface to-white border-2 border-gold-400/40">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-8 space-y-3">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-100 text-gold-900 border border-gold-300">
                                Featured Notice
                            </span>
                            <span class="text-xs text-gray-500">{{ $featured->published_at ? $featured->published_at->format('F d, Y') : '' }}</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-primary-950">
                            <a href="{{ route('news.show', $featured->slug) }}" class="hover:text-primary-700 transition">
                                {{ $featured->title }}
                            </a>
                        </h2>
                        <p class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                            {{ $featured->excerpt }}
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('news.show', $featured->slug) }}" class="text-xs font-bold text-primary-700 hover:text-gold-600 inline-flex items-center gap-1">
                                <span>Read Full Statement</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Articles Grid --}}
        @if($articles->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $article)
            <div class="card-institutional p-6 flex flex-col justify-between space-y-4 hover:border-gold-400 transition-colors">
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-[11px] text-gray-500">
                        <span class="font-bold text-gold-700 uppercase tracking-wider">
                            {{ $article->category ? $article->category->name : 'General Notice' }}
                        </span>
                        <span>{{ $article->published_at ? $article->published_at->format('M d, Y') : '' }}</span>
                    </div>

                    <h3 class="font-serif font-bold text-lg text-primary-950 line-clamp-2">
                        <a href="{{ route('news.show', $article->slug) }}" class="hover:text-primary-700 transition">
                            {{ $article->title }}
                        </a>
                    </h3>

                    <p class="text-xs text-gray-600 leading-relaxed line-clamp-3">
                        {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 120) }}
                    </p>
                </div>

                <div class="pt-4 border-t border-surface-border flex items-center justify-between text-xs">
                    <span class="text-gray-400 text-[11px]">{{ $article->department }}</span>
                    <a href="{{ route('news.show', $article->slug) }}" class="text-primary-700 font-bold hover:underline">
                        Read Notice &rarr;
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $articles->links() }}
        </div>

        @else
        <div class="p-12 text-center bg-surface rounded-2xl border border-surface-border space-y-3">
            <h3 class="font-serif font-bold text-lg text-primary-950">No Published Communiqués Found</h3>
            <p class="text-xs text-gray-600 max-w-md mx-auto">
                No notices currently match your search criteria. Official statements and conference communiqués will appear here upon formal approval by the General Secretariat.
            </p>
            <div class="pt-2">
                <a href="{{ route('news') }}" class="btn-secondary !text-xs">Reset Filters</a>
            </div>
        </div>
        @endif

    </div>
</div>

@endsection


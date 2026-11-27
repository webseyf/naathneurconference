@extends('layouts.public')

@section('title', 'Official Document Library | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Access public documents, institutional policies, conference resolutions and official forms.')

@section('content')

{{-- Header Banner --}}
<div class="bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-16 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-400">Institutional Archives</span>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white">
                Official Document Library
            </h1>
            <p class="text-sm sm:text-base text-gray-200">
                Official communiqués, assembly policies, reports, resolutions, and delegate documents.
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-white">
    <div class="container-institutional">
        
        {{-- Filters & Search --}}
        <div class="flex flex-col lg:flex-row items-center justify-between gap-4 mb-12 pb-6 border-b border-surface-border">
            
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('documents') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ empty($selectedCategory) ? 'bg-primary-900 text-gold-300 font-bold' : 'bg-surface text-gray-700 hover:bg-gray-200' }}">
                    All Categories
                </a>
                @foreach($categories as $key => $label)
                <a href="{{ route('documents', ['category' => $key]) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $selectedCategory == $key ? 'bg-primary-900 text-gold-300 font-bold' : 'bg-surface text-gray-700 hover:bg-gray-200' }}">
                    {{ $key }}
                </a>
                @endforeach
            </div>

            <form action="{{ route('documents') }}" method="GET" class="w-full lg:w-72">
                @if($selectedCategory)
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <div class="relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Search documents..."
                           class="w-full pl-9 pr-4 py-2 rounded-lg border border-gray-300 text-xs focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </form>

        </div>

        {{-- Documents Table / Card List --}}
        @if($documents->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($documents as $doc)
            <div class="card-institutional p-6 flex flex-col justify-between space-y-4 hover:border-gold-400 transition-colors">
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="font-bold text-gold-700 uppercase tracking-wider bg-gold-50 px-2 py-0.5 rounded border border-gold-200">
                            {{ $doc->category }}
                        </span>
                        <span class="text-gray-400">{{ $doc->created_at->format('M Y') }}</span>
                    </div>

                    <h3 class="font-serif font-bold text-base text-primary-950">
                        {{ $doc->title }}
                    </h3>

                    <p class="text-xs text-gray-600 leading-relaxed">
                        {{ $doc->description ?? 'Official institutional publication issued by the Secretariat.' }}
                    </p>
                </div>

                <div class="pt-4 border-t border-surface-border flex items-center justify-between text-xs">
                    <span class="text-gray-500 font-medium text-[11px]">{{ $doc->formatted_size }}</span>
                    <a href="{{ route('documents.download', $doc->slug) }}" class="btn-primary-blue !text-xs !py-1.5 !px-3 inline-flex items-center gap-1.5 font-semibold">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Download</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $documents->links() }}
        </div>

        @else
        <div class="p-12 text-center bg-surface rounded-2xl border border-surface-border space-y-3">
            <h3 class="font-serif font-bold text-lg text-primary-950">No Public Documents in This Category</h3>
            <p class="text-xs text-gray-600 max-w-md mx-auto">
                Official records, resolutions, and publications are published following administrative formalization.
            </p>
            <div class="pt-2">
                <a href="{{ route('documents') }}" class="btn-secondary !text-xs">Reset Filters</a>
            </div>
        </div>
        @endif

        {{-- Access Restriction Notice --}}
        <div class="mt-16 p-6 bg-surface rounded-2xl border border-surface-border text-xs text-gray-600 max-w-3xl mx-auto space-y-2">
            <strong class="font-bold text-primary-950 block">Document Security & Public Access Policy:</strong>
            <p>
                Internal working drafts, executive committee deliberations, and private member records are strictly protected from public access. Only approved public resolutions, communiqués, and authorized delegate guidelines are published here.
            </p>
        </div>

    </div>
</div>

@endsection


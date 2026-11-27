@extends('layouts.public')

@section('title', 'Governance & Organizational Structure | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Assembly organizational structure, executive offices, governance procedures and institutional accountability.')

@section('content')

{{-- Header Banner --}}
<div class="bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-16 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-400">Institutional Framework</span>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white">
                Governance & Structure
            </h1>
            <p class="text-sm sm:text-base text-gray-200">
                Ethical leadership, consultative governance, administrative accountability, and institutional coordination.
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-white">
    <div class="container-institutional">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            {{-- Main Column --}}
            <div class="lg:col-span-8 space-y-10">
                
                @if($page)
                <div class="prose max-w-none text-gray-800 leading-relaxed text-sm space-y-4">
                    {!! $page->content !!}
                </div>
                @endif

                {{-- Organizational Structure Diagram / Representation --}}
                <div class="pt-6">
                    <h3 class="text-2xl font-serif font-bold text-primary-950 mb-6">
                        Assembly Leadership Offices
                    </h3>

                    <div class="space-y-4">
                        {{-- Office 1: President --}}
                        <div class="p-6 bg-surface rounded-2xl border-l-4 border-gold-500 shadow-sm space-y-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-gold-700 bg-gold-100 px-2 py-0.5 rounded">Executive Office</span>
                            <h4 class="font-serif font-bold text-lg text-primary-950">Office of the Founder and President</h4>
                            <p class="text-xs text-primary-800 font-semibold">Officeholder: Dr. Rebecca Nyajesus Nyayecu Duen</p>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Provides executive leadership, institutional vision, external institutional relations, and presides over General Assembly proceedings.
                            </p>
                        </div>

                        {{-- Office 2: Deputy President --}}
                        <div class="p-6 bg-surface rounded-2xl border-l-4 border-primary-600 shadow-sm space-y-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-primary-700 bg-primary-100 px-2 py-0.5 rounded">Executive Office</span>
                            <h4 class="font-serif font-bold text-lg text-primary-950">Office of the Deputy President</h4>
                            <p class="text-xs text-primary-800 font-semibold">Officeholder: Khoat Chuol Kuoth</p>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Supports the President in executive duties, coordinates delegation affairs, and oversees assigned institutional departments.
                            </p>
                        </div>

                        {{-- Office 3: General Secretariat --}}
                        <div class="p-6 bg-surface rounded-2xl border-l-4 border-primary-800 shadow-sm space-y-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-gray-700 bg-gray-200 px-2 py-0.5 rounded">Secretariat Operations</span>
                            <h4 class="font-serif font-bold text-lg text-primary-950">Office of the General Secretary</h4>
                            <p class="text-xs text-primary-800 font-semibold">Officeholder: James GokGok Pelpel</p>
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Manages official institutional records, General Conference archives, administrative communiqués, and inter-departmental communications.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Administrative Transparency Statement --}}
                <div class="p-6 bg-ivory rounded-2xl border border-gold-300 text-xs text-gray-800 space-y-2">
                    <h4 class="font-serif font-bold text-sm text-primary-950">Institutional Governance Notice</h4>
                    <p class="leading-relaxed">
                        The Assembly’s full constitutional document, committee terms of reference, and election procedures remain subject to official formalization and ratification by the General Assembly. We publish only verified administrative offices and approved records.
                    </p>
                </div>

            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-4 space-y-6">
                
                <div class="p-6 bg-primary-950 text-white rounded-2xl border border-gold-400/30 space-y-3 text-xs">
                    <h4 class="font-serif font-bold text-sm text-gold-400 pb-2 border-b border-primary-800">
                        Institutional Headquarters
                    </h4>
                    <p class="text-gray-300 leading-relaxed">
                        Addis Ababa, Ethiopia serves as the official administrative headquarters of the General Assembly.
                    </p>
                    <div class="pt-2 text-gray-300 space-y-1">
                        <p><strong>Email:</strong> <a href="mailto:Nyajesusnyayecu@gmail.com" class="text-gold-300 underline">Nyajesusnyayecu@gmail.com</a></p>
                        <p><strong>Phone:</strong> <a href="tel:+251956364099" class="text-gold-300">+251 956 364 099</a></p>
                    </div>
                </div>

                <div class="p-6 bg-surface rounded-2xl border border-surface-border space-y-3 text-xs">
                    <h4 class="font-serif font-bold text-base text-primary-950 pb-2 border-b border-surface-border">
                        Assembly Departments
                    </h4>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-gold-600"></span>
                            <span>Executive Office of the President</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-gold-600"></span>
                            <span>General Secretariat</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-gold-600"></span>
                            <span>Conference Organization Department</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-gold-600"></span>
                            <span>Membership & Affiliations Bureau</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-gold-600"></span>
                            <span>Media & Communications Bureau</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-gold-600"></span>
                            <span>Finance & Audit Desk</span>
                        </li>
                    </ul>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection


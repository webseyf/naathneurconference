<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    {{-- SEO & Canonical Metadata --}}
    <title>@yield('title', 'Naath Nuer Leadership Global Assembly | Official Portal & General Conference 2026')</title>
    <meta name="description" content="@yield('meta_description', \App\Models\WebsiteSetting::get('meta_description_default', 'The official sovereign portal of the Naath Nuer Leadership Global Assembly (NNLGA). Convening the General Conference 2026 in Addis Ababa under royal patronage, uniting leaders, cultural heritage, and diaspora governance.'))">
    <meta name="keywords" content="@yield('meta_keywords', 'Naath Nuer, Naath Nuer Leadership Global Assembly, NNLGA, General Conference 2026, Addis Ababa Ethiopia, Adwa Victory Memorial Hall, Dr Rebecca Nyajesus Nyayecu Duen, Khoat Chuol Kuoth, Thok Nath, Nuer cultural heritage, South Sudan diaspora, Canaan UAS')">
    <meta name="author" content="Naath Nuer Leadership Global Assembly">
    <meta name="publisher" content="Naath Nuer Leadership Global Assembly">
    <meta name="rating" content="General">
    <meta name="revisit-after" content="3 days">
    <meta name="geo.region" content="ET-AA">
    <meta name="geo.placename" content="Addis Ababa, Ethiopia">
    
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="alternate" hreflang="en" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">

    {{-- Simplified & Unrestricted Search Engine Directives --}}
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="bingbot" content="index, follow, max-snippet:-1, max-image-preview:large">

    {{-- Search Console Verification Directives --}}
    @php
        try {
            $googleVerification = \App\Models\WebsiteSetting::get('google_site_verification', '');
            $bingVerification = \App\Models\WebsiteSetting::get('bing_site_verification', '');
        } catch (\Throwable $e) {
            $googleVerification = '';
            $bingVerification = '';
        }
    @endphp
    @if(!empty($googleVerification))
        <meta name="google-site-verification" content="{{ $googleVerification }}">
    @endif
    @if(!empty($bingVerification))
        <meta name="msvalidate.01" content="{{ $bingVerification }}">
    @endif

    {{-- Open Graph / Facebook / LinkedIn / WhatsApp Rich Previews --}}
    <meta property="og:site_name" content="Naath Nuer Leadership Global Assembly">
    <meta property="og:title" content="@yield('og_title', View::yieldContent('title', 'Naath Nuer Leadership Global Assembly | Official Portal'))">
    <meta property="og:description" content="@yield('meta_description', 'The official sovereign portal of the Naath Nuer Leadership Global Assembly (NNLGA). Convening the General Conference 2026 in Addis Ababa under royal patronage.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/conference-official-poster-2026.jpg'))">
    <meta property="og:image:secure_url" content="@yield('og_image', asset('images/conference-official-poster-2026.jpg'))">
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="682">
    <meta property="og:image:alt" content="Naath Nuer Leadership Global Assembly Official General Conference">
    <meta property="og:locale" content="en_US">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', View::yieldContent('title', 'Naath Nuer Leadership Global Assembly | Official Portal'))">
    <meta name="twitter:description" content="@yield('meta_description', 'The official sovereign portal of the Naath Nuer Leadership Global Assembly (NNLGA). Convening the General Conference 2026 in Addis Ababa under royal patronage.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/conference-official-poster-2026.jpg'))">

    {{-- Google Fonts: Plus Jakarta Sans (Modern Body) & Playfair Display / Cinzel (Institutional Headings) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Compiled Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Structured Data (JSON-LD) --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@graph": [
            {
                "@@type": "Organization",
                "@@id": "https://www.naathnuerassembly.com/#organization",
                "name": "Naath Nuer Leadership Global Assembly General Conference",
                "alternateName": ["NNLGA", "Naath Nuer Global Assembly"],
                "url": "https://www.naathnuerassembly.com",
                "logo": {
                    "@@type": "ImageObject",
                    "url": "https://www.naathnuerassembly.com/images/logo.png"
                },
                "email": "Nyajesusnyayecu@gmail.com",
                "telephone": "+251956364099",
                "address": {
                    "@@type": "PostalAddress",
                    "addressLocality": "Addis Ababa",
                    "addressCountry": "ET"
                },
                "founder": {
                    "@@type": "Person",
                    "name": "Dr. Rebecca Nyajesus Nyayecu Duen",
                    "jobTitle": "Founder and President"
                },
                "description": "An authoritative international institutional platform dedicated to leadership, good governance, community unity, Thok Nath cultural heritage preservation, and global cooperation."
            },
            {
                "@@type": "Event",
                "@@id": "https://www.naathnuerassembly.com/#conference2026",
                "name": "Naath Nuer Leadership Global Assembly General Conference 2026",
                "description": "First Annual Global Convening of community leaders, elders, delegates, scholars, and youth representatives under the theme: One People, One Purpose, A Stronger Naath Nuer Community.",
                "startDate": "2026-12-12T09:00:00+03:00",
                "endDate": "2026-12-14T18:00:00+03:00",
                "eventStatus": "https://schema.org/EventScheduled",
                "eventAttendanceMode": "https://schema.org/OfflineEventAttendanceMode",
                "location": {
                    "@type": "Place",
                    "name": "Adwa Victory Memorial Hall",
                    "address": {
                        "@type": "PostalAddress",
                        "streetAddress": "Adwa Victory Memorial Complex",
                        "addressLocality": "Addis Ababa",
                        "addressCountry": "ET"
                    }
                },
                "organizer": {
                    "@@id": "https://www.naathnuerassembly.com/#organization"
                }
            },
            {
                "@@type": "WebSite",
                "@@id": "https://www.naathnuerassembly.com/#website",
                "url": "https://www.naathnuerassembly.com",
                "name": "Naath Nuer Leadership Global Assembly",
                "publisher": {
                    "@@id": "https://www.naathnuerassembly.com/#organization"
                }
            }
        ]
    }
    </script>

    @stack('styles')
</head>
<body class="min-h-screen flex flex-col font-sans text-surface-text bg-white antialiased" 
      x-data="{ 
          mobileMenuOpen: false,
          lightboxOpen: false,
          lightboxImg: '',
          lightboxTitle: '',
          openLightbox(img, title) {
              this.lightboxImg = img;
              this.lightboxTitle = title || '';
              this.lightboxOpen = true;
          },
          closeLightbox() {
              this.lightboxOpen = false;
          }
      }"
      @open-lightbox.window="openLightbox($event.detail.img, $event.detail.title)"
      @keydown.escape.window="lightboxOpen = false">

    {{-- Unified Sticky Top Header Container (Keeps Conference Announcement + Header Docked Together at Top on Scroll) --}}
    <div class="sticky top-0 z-50 w-full shadow-md">
        
        {{-- Conference Announcement / Top Ribbon --}}
        @php
            $announcementEnabled = \App\Models\WebsiteSetting::get('announcement_enabled', '1');
            $conferenceCity = \App\Models\WebsiteSetting::get('conference_city', 'Addis Ababa, Ethiopia');
            $conferenceVenue = \App\Models\WebsiteSetting::get('conference_venue', '');
            $conferenceDate = \App\Models\WebsiteSetting::get('conference_date', 'December 12, 2026');
            $conferenceTitle = \App\Models\WebsiteSetting::get('conference_title', 'General Conference 2026');
            $isVenueSet = !empty($conferenceVenue) && !in_array(strtolower(trim($conferenceVenue)), ['to be announced', 'tba', 'venue announcement pending', 'pending']);
        @endphp

        @if($announcementEnabled === '1' || $announcementEnabled === true || $announcementEnabled === 'true')
            <div class="bg-gradient-to-r from-primary-800 via-primary-700 to-primary-800 text-white border-b border-gold-400/40 py-2 px-4 text-xs font-medium">
                <div class="container-institutional flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2 sm:gap-3 overflow-hidden text-ellipsis whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-gold-500 text-primary-950 shrink-0 shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary-950 animate-pulse"></span>
                            {{ $conferenceTitle }}
                        </span>
                        <span class="text-gold-400 font-semibold shrink-0 hidden md:inline">{{ $conferenceDate }}</span>
                        <span class="text-gray-500 hidden md:inline">&bull;</span>
                        <span class="truncate text-gray-200">
                            @if($isVenueSet)
                                <strong class="text-white">{{ $conferenceVenue }}</strong>, {{ $conferenceCity }}
                            @else
                                {{ $conferenceCity }}
                            @endif
                        </span>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ request()->routeIs('conference') ? route('conference.register') : route('conference') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-gold-300 hover:text-white transition">
                            <span>Register as Delegate</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        @endif

        {{-- Main Institutional Header --}}
        <header class="bg-white/95 backdrop-blur-md border-b border-surface-border">
            <div class="container-institutional">
                <div class="flex items-center justify-between h-20">
                    
                    {{-- Logo / Brand Title (Single-line, perfectly balanced with emblem) --}}
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group text-left shrink-0">
                        <img src="{{ asset('images/logo.png') }}" alt="Naath Nuer Global Assembly Emblem"
                             class="w-10 h-10 sm:w-11 sm:h-11 md:w-12 md:h-12 object-contain rounded-full shadow-sm border border-gold-400/50 group-hover:scale-105 transition-transform duration-200">
                        <div class="flex flex-col justify-center">
                            <span class="font-serif font-bold text-sm sm:text-base lg:text-[15px] xl:text-[17px] text-primary-950 tracking-tight whitespace-nowrap leading-tight group-hover:text-primary-700 transition">
                                Naath Nuer Global Assembly
                            </span>
                        </div>
                    </a>

                    {{-- Desktop Main Navigation --}}
                    <nav class="hidden lg:flex items-center space-x-1 xl:space-x-1.5 text-xs font-semibold uppercase tracking-wider text-primary-900">
                        <a href="{{ route('home') }}" class="px-2.5 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'text-primary-600 bg-primary-50 font-bold' : 'hover:text-primary-600 hover:bg-gray-50' }}">
                            Home
                        </a>

                        {{-- About Dropdown (Robust Hover Bridge + Click Toggle + Debounce) --}}
                        <div class="relative" 
                             x-data="{ 
                                 open: false,
                                 timer: null,
                                 enter() { clearTimeout(this.timer); this.open = true; },
                                 leave() { this.timer = setTimeout(() => { this.open = false; }, 260); },
                                 toggle() { clearTimeout(this.timer); this.open = !this.open; }
                             }" 
                             @mouseenter="enter()" 
                             @mouseleave="leave()"
                             @click.outside="open = false">
                            <button @click="toggle()" type="button" class="px-2.5 py-2 rounded-lg inline-flex items-center gap-1 transition {{ request()->routeIs('about', 'history-heritage', 'governance', 'leadership') ? 'text-primary-600 bg-primary-50 font-bold' : 'hover:text-primary-600 hover:bg-gray-50' }}">
                                <span>The Assembly</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            {{-- Dropdown Container: Starts exactly at bottom of button (top-full), padding creates an unbroken mouse bridge --}}
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 translate-y-1"
                                 class="absolute left-0 top-full pt-1.5 w-60 z-50 normal-case" 
                                 style="display: none;">
                                <div class="bg-white rounded-xl shadow-institutional-lg border border-surface-border py-2">
                                    <a href="{{ route('about') }}" class="block px-4 py-2.5 text-xs text-gray-700 hover:bg-primary-50 hover:text-primary-700 font-medium">About the Assembly</a>
                                    <a href="{{ route('history-heritage') }}" class="block px-4 py-2.5 text-xs text-gray-700 hover:bg-primary-50 hover:text-primary-700 font-medium">History & Cultural Heritage</a>
                                    <a href="{{ route('leadership') }}" class="block px-4 py-2.5 text-xs text-gray-700 hover:bg-primary-50 hover:text-primary-700 font-medium">Leadership Profiles</a>
                                    <a href="{{ route('governance') }}" class="block px-4 py-2.5 text-xs text-gray-700 hover:bg-primary-50 hover:text-primary-700 font-medium">Governance & Structure</a>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('conference') }}" class="px-2.5 py-2 rounded-lg transition {{ request()->routeIs('conference*') ? 'text-primary-600 bg-primary-50 font-bold' : 'hover:text-primary-600 hover:bg-gray-50' }}">
                            General Conference
                        </a>

                        <a href="{{ route('books') }}" class="px-2.5 py-2 rounded-lg transition {{ request()->routeIs('books*') ? 'text-primary-600 bg-primary-50 font-bold' : 'hover:text-primary-600 hover:bg-gray-50' }}">
                            Books Library
                        </a>

                        <a href="{{ route('gallery') }}" class="px-2.5 py-2 rounded-lg transition {{ request()->routeIs('gallery*') ? 'text-primary-600 bg-primary-50 font-bold' : 'hover:text-primary-600 hover:bg-gray-50' }}">
                            Gallery
                        </a>

                        <a href="{{ route('programmes') }}" class="px-2.5 py-2 rounded-lg transition {{ request()->routeIs('programmes*') ? 'text-primary-600 bg-primary-50 font-bold' : 'hover:text-primary-600 hover:bg-gray-50' }}">
                            Programmes
                        </a>

                        <a href="{{ route('membership') }}" class="px-2.5 py-2 rounded-lg transition {{ request()->routeIs('membership*') ? 'text-primary-600 bg-primary-50 font-bold' : 'hover:text-primary-600 hover:bg-gray-50' }}">
                            Membership
                        </a>

                        {{-- Resources Dropdown (Robust Hover Bridge + Click Toggle + Debounce) --}}
                        <div class="relative" 
                             x-data="{ 
                                 open: false,
                                 timer: null,
                                 enter() { clearTimeout(this.timer); this.open = true; },
                                 leave() { this.timer = setTimeout(() => { this.open = false; }, 260); },
                                 toggle() { clearTimeout(this.timer); this.open = !this.open; }
                             }" 
                             @mouseenter="enter()" 
                             @mouseleave="leave()"
                             @click.outside="open = false">
                            <button @click="toggle()" type="button" class="px-2.5 py-2 rounded-lg inline-flex items-center gap-1 transition {{ request()->routeIs('news*', 'documents*') ? 'text-primary-600 bg-primary-50 font-bold' : 'hover:text-primary-600 hover:bg-gray-50' }}">
                                <span>Resources</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 translate-y-1"
                                 class="absolute left-0 top-full pt-1.5 w-56 z-50 normal-case" 
                                 style="display: none;">
                                <div class="bg-white rounded-xl shadow-institutional-lg border border-surface-border py-2">
                                    <a href="{{ route('books') }}" class="block px-4 py-2.5 text-xs text-gold-700 hover:bg-primary-50 font-bold flex items-center justify-between">
                                        <span>Official Books Library</span>
                                        <span class="text-[9px] bg-amber-100 text-amber-800 px-1.5 py-0.5 rounded font-extrabold uppercase">Featured</span>
                                    </a>
                                    <a href="{{ route('news') }}" class="block px-4 py-2.5 text-xs text-gray-700 hover:bg-primary-50 hover:text-primary-700 font-medium">News & Communiqués</a>
                                    <a href="{{ route('documents') }}" class="block px-4 py-2.5 text-xs text-gray-700 hover:bg-primary-50 hover:text-primary-700 font-medium">Official Document Library</a>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('contact') }}" class="px-2.5 py-2 rounded-lg transition {{ request()->routeIs('contact*') ? 'text-primary-600 bg-primary-50 font-bold' : 'hover:text-primary-600 hover:bg-gray-50' }}">
                            Contact
                        </a>
                    </nav>

                    {{-- Action CTA (Single line, strictly no wrapping) --}}
                    <div class="hidden md:flex items-center gap-3 shrink-0">
                        <a href="{{ request()->routeIs('conference') ? route('conference.register') : route('conference') }}" class="btn-gold !py-2.5 !px-5 !text-xs !uppercase !tracking-wider whitespace-nowrap shrink-0 shadow-sm">
                            Register for Conference
                        </a>
                    </div>

                    {{-- Mobile Hamburger Button --}}
                    <div class="flex items-center xl:hidden">
                        <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg text-primary-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-500" aria-label="Toggle navigation">
                            <svg class="w-6 h-6" x-show="!mobileMenuOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            <svg class="w-6 h-6" x-show="mobileMenuOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Mobile Drawer Navigation --}}
            <div x-show="mobileMenuOpen" x-transition class="xl:hidden bg-white border-b border-surface-border py-4 px-6 space-y-3 shadow-lg" style="display: none;">
                <a href="{{ route('home') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100">Home</a>
                <a href="{{ route('about') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100">About the Assembly</a>
                <a href="{{ route('history-heritage') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100">History & Heritage</a>
                <a href="{{ route('leadership') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100">Leadership Profiles</a>
                <a href="{{ route('governance') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100">Governance & Structure</a>
                <a href="{{ route('conference') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100">General Conference (2026)</a>
                <a href="{{ route('books') }}" class="block py-2 text-sm font-bold text-gold-700 border-b border-gray-100 flex items-center justify-between">
                    <span>Official Books Library</span>
                    <span class="text-[10px] bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full font-extrabold uppercase">Featured</span>
                </a>
                <a href="{{ route('gallery') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100 text-gold-600 font-bold">Official Gallery & Seals</a>
                <a href="{{ route('programmes') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100">Programmes & Initiatives</a>
                <a href="{{ route('membership') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100">Membership</a>
                <a href="{{ route('news') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100">News & Communiqués</a>
                <a href="{{ route('documents') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100">Documents Library</a>
                <a href="{{ route('contact') }}" class="block py-2 text-sm font-semibold text-primary-900 border-b border-gray-100">Contact Us</a>
                
                <div class="pt-2 flex flex-col gap-2">
                    <a href="{{ request()->routeIs('conference') ? route('conference.register') : route('conference') }}" class="btn-gold text-center !py-2.5 text-xs">Register for Conference</a>
                    <a href="{{ route('membership.apply') }}" class="btn-primary-blue text-center !py-2.5 text-xs">Apply for Membership</a>
                </div>
            </div>
        </header>
    </div>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-600 p-4 text-sm text-green-800" role="alert">
            <div class="container-institutional flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-600 p-4 text-sm text-red-800" role="alert">
            <div class="container-institutional flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        </div>
    @endif

    @if(session('info'))
        <div class="bg-blue-50 border-l-4 border-primary-600 p-4 text-sm text-primary-800" role="alert">
            <div class="container-institutional flex items-center gap-2">
                <svg class="w-5 h-5 text-primary-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                <span>{{ session('info') }}</span>
            </div>
        </div>
    @endif

    {{-- Main Content Canvas --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Institutional Footer --}}
    <footer class="bg-[#0C1E3D] text-white pt-16 pb-12 border-t-2 border-gold-500/40">
        <div class="container-institutional">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-white/10">
                
                {{-- Column 1: Identity & Stated Objectives --}}
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" alt="Naath Nuer Global Assembly Emblem" 
                             class="w-12 h-12 rounded-full border border-gold-400/50 object-contain shadow-md">
                        <div>
                            <h4 class="font-serif font-bold text-base text-white">Naath Nuer Global Assembly</h4>
                            <p class="text-[10px] text-gold-400 uppercase tracking-wider font-semibold">General Conference Secretariat</p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-300 leading-relaxed">
                        United in Leadership. Connected Through Heritage. Working for a Stronger Future. A global institutional platform for leadership dialogue, community solidarity, and heritage preservation.
                    </p>
                </div>

                {{-- Column 2: Verified Headquarters & Contact --}}
                <div class="space-y-3 text-xs">
                    <h5 class="text-xs font-bold uppercase tracking-widest text-gold-400 border-b border-gold-500/20 pb-2">
                        Official Headquarters
                    </h5>
                    <div class="space-y-2 text-gray-300">
                        <p class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Addis Ababa, Ethiopia</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:Nyajesusnyayecu@gmail.com" class="hover:text-gold-300 underline">Nyajesusnyayecu@gmail.com</a>
                        </p>
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:+251956364099" class="hover:text-gold-300">+251 956 364 099</a>
                        </p>
                    </div>

                    <div class="pt-3">
                        <span class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider">Upcoming General Conference:</span>
                        <span class="text-xs text-gold-300 font-semibold">December 12, 2026 — Addis Ababa</span>
                    </div>
                </div>

                {{-- Column 3: Quick Navigation --}}
                <div class="space-y-3 text-xs">
                    <h5 class="text-xs font-bold uppercase tracking-widest text-gold-400 border-b border-gold-500/20 pb-2">
                        Institutional Navigation
                    </h5>
                    <ul class="space-y-1.5 text-gray-300">
                        <li><a href="{{ route('about') }}" class="hover:text-gold-300 transition">About the Assembly</a></li>
                        <li><a href="{{ route('history-heritage') }}" class="hover:text-gold-300 transition">History & Cultural Heritage</a></li>
                        <li><a href="{{ route('leadership') }}" class="hover:text-gold-300 transition">Leadership Officeholders</a></li>
                        <li><a href="{{ route('governance') }}" class="hover:text-gold-300 transition">Governance & Departments</a></li>
                        <li><a href="{{ route('conference') }}" class="hover:text-gold-300 transition">General Conference (2026)</a></li>
                        <li><a href="{{ route('books') }}" class="hover:text-gold-300 transition font-semibold text-gold-400">Official Books Library</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-gold-300 transition font-semibold text-gold-400">Official Gallery & Seals</a></li>
                        <li><a href="{{ route('programmes') }}" class="hover:text-gold-300 transition">Programmes & Initiatives</a></li>
                        <li><a href="{{ route('membership') }}" class="hover:text-gold-300 transition">Membership Information</a></li>
                        <li><a href="{{ route('documents') }}" class="hover:text-gold-300 transition">Official Document Library</a></li>
                    </ul>
                </div>

                {{-- Column 4: Leadership & Institutional Governance --}}
                <div class="space-y-3 text-xs">
                    <h5 class="text-xs font-bold uppercase tracking-widest text-gold-400 border-b border-gold-500/20 pb-2">
                        Executive Leadership
                    </h5>
                    <ul class="space-y-2 text-gray-300">
                        <li>
                            <strong class="text-white block">Dr. Rebecca Nyajesus Nyayecu Duen</strong>
                            <span class="text-gold-300 text-[11px]">Founder and President</span>
                        </li>
                        <li>
                            <strong class="text-white block">Khoat Chuol Kuoth</strong>
                            <span class="text-gold-300 text-[11px]">Deputy President</span>
                        </li>
                        <li>
                            <strong class="text-white block">James GokGok Pelpel</strong>
                            <span class="text-gold-300 text-[11px]">General Secretary</span>
                        </li>
                    </ul>

                    <div class="pt-3">
                        <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-[11px] text-gray-400 hover:text-gold-300 border border-gray-700 rounded px-2.5 py-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>Administrative Portal</span>
                        </a>
                    </div>
                </div>

            </div>

            {{-- Sub-footer / Developer Attribution / Legal --}}
            <div class="pt-8 border-t border-primary-900/60 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-gray-400">
                <p>
                    &copy; {{ date('Y') }} Naath Nuer Leadership Global Assembly. All rights reserved.
                </p>
                <div class="text-xs text-center text-gray-400">
                    Website designed & developed by <a href="https://linktr.ee/seyfadinA" target="_blank" rel="noopener noreferrer" class="text-gold-400 hover:text-white font-semibold underline underline-offset-2 transition">SeyfadinA</a>
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('privacy') }}" class="hover:text-gold-300 transition">Privacy Notice</a>
                    <a href="{{ route('contact') }}" class="hover:text-gold-300 transition">Contact Secretariat</a>
                    <a href="{{ route('robots') }}" class="hover:text-gold-300 transition">Robots.txt</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Persistent Floating Action Buttons (WhatsApp, Telegram, Email, Phone) --}}
    <div class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-3 pointer-events-auto">
        
        {{-- WhatsApp Quick Action --}}
        <a href="https://wa.me/251956364099?text=Hello%20Naath%20Nuer%20Leadership%20Global%20Assembly" 
           target="_blank" rel="noopener noreferrer" 
           class="w-12 h-12 rounded-full bg-[#25D366] hover:bg-[#20ba59] text-white shadow-2xl flex items-center justify-center transform hover:scale-110 active:scale-95 transition-all duration-200 group relative border-2 border-white/60"
           title="Chat with Secretariat on WhatsApp">
            {{-- Official WhatsApp Brand Vector Icon --}}
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
            <span class="absolute right-14 bg-gray-900 text-white text-[11px] font-bold py-1.5 px-3 rounded-lg shadow-xl opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                WhatsApp Secretariat
            </span>
        </a>

        {{-- Telegram Channel Quick Action --}}
        <a href="https://t.me/+251956364099" 
           target="_blank" rel="noopener noreferrer" 
           class="w-12 h-12 rounded-full bg-[#229ED9] hover:bg-[#1c8ec4] text-white shadow-2xl flex items-center justify-center transform hover:scale-110 active:scale-95 transition-all duration-200 group relative border-2 border-white/60"
           title="Telegram: +251 956 364 099">
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
            </svg>
            <span class="absolute right-14 bg-gray-900 text-white text-[11px] font-bold py-1.5 px-3 rounded-lg shadow-xl opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Telegram Chat
            </span>
        </a>

        {{-- Email Secretariat Quick Action --}}
        <a href="mailto:Nyajesusnyayecu@gmail.com?subject=Inquiry%20to%20Naath%20Nuer%20Leadership%20Global%20Assembly" 
           class="w-12 h-12 rounded-full bg-primary-950 hover:bg-primary-900 text-gold-300 shadow-2xl flex items-center justify-center transform hover:scale-110 active:scale-95 transition-all duration-200 group relative border-2 border-gold-400/80"
           title="Send Official Email">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span class="absolute right-14 bg-gray-900 text-white text-[11px] font-bold py-1.5 px-3 rounded-lg shadow-xl opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Email Secretariat
            </span>
        </a>

        {{-- Direct Phone Call --}}
        <a href="tel:+251956364099" 
           class="w-12 h-12 rounded-full bg-gold-500 hover:bg-gold-400 text-primary-950 shadow-2xl flex items-center justify-center transform hover:scale-110 active:scale-95 transition-all duration-200 group relative border-2 border-white/60"
           title="Call Secretariat (+251 956 364 099)">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
            <span class="absolute right-14 bg-gray-900 text-white text-[11px] font-bold py-1.5 px-3 rounded-lg shadow-xl opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Call +251 956 364 099
            </span>
        </a>

    </div>

    {{-- Global Interactive Image Lightbox Modal --}}
    <div x-show="lightboxOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/90 backdrop-blur-md p-4 sm:p-6"
         style="display: none;"
         @click.self="lightboxOpen = false">
        
        <div class="relative max-w-5xl w-full bg-white rounded-3xl p-3 sm:p-5 shadow-2xl border-2 border-amber-300 overflow-hidden text-center space-y-3">
            <button type="button" 
                    @click="lightboxOpen = false" 
                    class="absolute top-4 right-4 bg-slate-900/80 text-white rounded-full p-2.5 hover:bg-slate-900 z-10 transition shadow-lg"
                    title="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="max-h-[78vh] overflow-auto flex items-center justify-center bg-slate-950 rounded-2xl p-1">
                <img :src="lightboxImg" :alt="lightboxTitle" class="max-h-[75vh] w-auto rounded-xl object-contain shadow">
            </div>
            <div class="flex flex-col sm:flex-row items-center justify-between px-2 pt-1 text-left gap-3">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-gold-700 block">Official Visual Archive &bull; Naath Nuer Leadership Global Assembly</span>
                    <strong class="text-slate-950 font-serif text-sm sm:text-base block" x-text="lightboxTitle"></strong>
                </div>
                <a :href="lightboxImg" download class="btn-gold !text-xs !py-1.5 !px-3 shrink-0 flex items-center gap-1.5 shadow">
                    <span>💾</span> Download Image
                </a>
            </div>
        </div>
    </div>

    <script>
        window.openLightbox = function(img, title) {
            window.dispatchEvent(new CustomEvent('open-lightbox', { detail: { img: img, title: title || '' } }));
        };
    </script>

    @stack('scripts')
</body>
</html>

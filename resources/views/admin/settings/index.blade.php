@extends('layouts.admin')

@section('title', 'Global Website Settings')
@section('header_title', 'Assembly Website Configuration & Identity')

@section('content')

<div class="max-w-4xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-gray-900">Website Global Settings</h2>
            <p class="text-xs text-gray-500">Configure public identity, conference logistics, official contact details, announcement bar, and staging index controls.</p>
        </div>
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.settings.clear-cache') }}" method="POST" onsubmit="return confirm('Purge application cache and compiled views?');">
                @csrf
                <button type="submit" class="btn-secondary !text-xs font-semibold inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Purge System Cache</span>
                </button>
            </form>
            <a href="{{ route('home') }}" target="_blank" class="btn-secondary !text-xs font-semibold inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>View Public Site</span>
            </a>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
        @csrf

        {{-- General Identity Settings --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="font-serif font-bold text-base text-primary-950 pb-3 border-b border-gray-100">
                1. Institutional Identity & Canonical Domain
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Official Name</label>
                    <input type="text" name="site_name" value="{{ \App\Models\WebsiteSetting::get('site_name') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Canonical Domain</label>
                    <input type="text" name="official_domain" value="{{ \App\Models\WebsiteSetting::get('official_domain', 'https://www.naathnuerassembly.com') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 font-mono text-xs">
                    <span class="text-[11px] text-gray-400 mt-1 block">Must strictly be .com, using https:// and www.</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Institutional Tagline</label>
                <input type="text" name="tagline" value="{{ \App\Models\WebsiteSetting::get('tagline') }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Hero Introduction</label>
                <textarea name="hero_intro" rows="2"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">{{ \App\Models\WebsiteSetting::get('hero_intro') }}</textarea>
            </div>
        </div>

        {{-- Contact & Headquarters Details --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="font-serif font-bold text-base text-primary-950 pb-3 border-b border-gray-100">
                2. Official Contact & Headquarters
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Headquarters</label>
                    <input type="text" name="headquarters" value="{{ \App\Models\WebsiteSetting::get('headquarters', 'Addis Ababa, Ethiopia') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Contact Email</label>
                    <input type="email" name="official_email" value="{{ \App\Models\WebsiteSetting::get('official_email', 'Nyajesusnyayecu@gmail.com') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Telephone</label>
                    <input type="text" name="official_phone" value="{{ \App\Models\WebsiteSetting::get('official_phone', '+251 956 364 099') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
            </div>
        </div>

        {{-- Conference Location & Venue Settings --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm space-y-5">
            <div class="pb-3 border-b border-gray-100">
                <h3 class="font-serif font-bold text-base text-primary-950">
                    3. General Conference 2026 Logistics & Location
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Control how the conference title, theme, date, and venue appear across the website in real-time. (After Dec 25, 2026, the system seamlessly transitions to new convenings you configure here or in Conference Management).</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Conference Title</label>
                    <input type="text" name="conference_title" value="{{ \App\Models\WebsiteSetting::get('conference_title', 'General Conference 2026') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Conference Theme</label>
                    <input type="text" name="conference_theme" value="{{ \App\Models\WebsiteSetting::get('conference_theme', 'One People, One Purpose, A Stronger Naath Nuer Community') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Convening Date</label>
                    <input type="text" name="conference_date" value="{{ \App\Models\WebsiteSetting::get('conference_date', 'December 12, 2026') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                    <span class="text-[11px] text-gray-400 mt-1 block">Visible across header, hero, and countdown.</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Host City / Country</label>
                    <input type="text" name="conference_city" value="{{ \App\Models\WebsiteSetting::get('conference_city', 'Addis Ababa, Ethiopia') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Specific Venue Name (Optional)</label>
                    <input type="text" name="conference_venue" value="{{ \App\Models\WebsiteSetting::get('conference_venue', '') }}"
                           placeholder="e.g. Jubilee Palace, Addis Ababa"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                    <span class="text-[11px] text-gray-500 mt-1 block">Live across the front page as soon as you enter it.</span>
                </div>
            </div>
        </div>

        {{-- Announcement Bar Configuration --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="font-serif font-bold text-base text-primary-950">
                    3. Institutional Announcement Bar
                </h3>
                <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-gray-700">
                    <input type="checkbox" name="announcement_enabled" value="1"
                           {{ \App\Models\WebsiteSetting::get('announcement_enabled', '1') == '1' ? 'checked' : '' }}
                           class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <span>Enable Announcement Bar</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Announcement Message Text</label>
                    <input type="text" name="announcement_text" value="{{ \App\Models\WebsiteSetting::get('announcement_text') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Target Link URL</label>
                    <input type="text" name="announcement_link" value="{{ \App\Models\WebsiteSetting::get('announcement_link', '/conference') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                </div>
            </div>
        </div>

        {{-- SEO & Search Engine Indexing & Verification --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div>
                    <h3 class="font-serif font-bold text-base text-primary-950">
                        4. Search Engine Optimization (SEO) & Google Indexing
                    </h3>
                    <p class="text-xs text-gray-500">Live search engine crawling status, robots.txt, sitemap, and Google Search Console verification.</p>
                </div>
                <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-gray-700">
                    <input type="checkbox" name="indexing_enabled" value="1"
                           {{ \App\Models\WebsiteSetting::get('indexing_enabled', '1') == '1' ? 'checked' : '' }}
                           class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                    <span class="text-xs font-bold text-green-700">Allow Live Google & Bing Indexing</span>
                </label>
            </div>

            <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-200 text-xs text-emerald-900 space-y-1">
                <strong class="font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Live Production Indexing Status: Active
                </strong>
                <p>
                    Search engines (Google, Bing, Yahoo, DuckDuckGo) are permitted to index all public institutional pages, images, and documents. Sitemaps are automatically broadcasted at <a href="{{ url('/sitemap.xml') }}" target="_blank" class="underline font-bold hover:text-emerald-700">/sitemap.xml</a> and crawler rules at <a href="{{ url('/robots.txt') }}" target="_blank" class="underline font-bold hover:text-emerald-700">/robots.txt</a>. Administrative paths (<code class="bg-emerald-100 px-1 py-0.5 rounded">/admin/*</code>) remain strictly protected by <code>noindex</code> headers.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Google Search Console Verification Code</label>
                    <input type="text" name="google_site_verification" value="{{ \App\Models\WebsiteSetting::get('google_site_verification') }}"
                           placeholder="e.g. abc123XYZ456..."
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                    <span class="text-[11px] text-gray-400 mt-1 block">Paste the HTML tag code from Google Search Console to verify ownership.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Bing Webmaster Tools Verification Code</label>
                    <input type="text" name="bing_site_verification" value="{{ \App\Models\WebsiteSetting::get('bing_site_verification') }}"
                           placeholder="e.g. 1234567890ABCDEF..."
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">
                    <span class="text-[11px] text-gray-400 mt-1 block">Paste the Bing verification code to appear on Bing and Yahoo search.</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Default Meta Description</label>
                <textarea name="meta_description_default" rows="2"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500">{{ \App\Models\WebsiteSetting::get('meta_description_default') }}</textarea>
                <span class="text-[11px] text-gray-400 mt-1 block">Optimal length: 150-160 characters. Appears below the title in Google search results.</span>
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="btn-primary-blue !py-3 !px-8 text-xs font-bold uppercase tracking-wider">
                Save Global Website Settings
            </button>
        </div>

    </form>
</div>

@endsection


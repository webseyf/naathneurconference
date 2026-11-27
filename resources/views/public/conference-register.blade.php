@extends('layouts.public')

@section('title', 'Delegate Registration | General Conference 2026 | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Register as an official delegate for the Naath Nuer Leadership Global Assembly General Conference.')

@section('content')

@php
    $confCity = \App\Models\WebsiteSetting::get('conference_city', 'Addis Ababa, Ethiopia');
    $confVenue = \App\Models\WebsiteSetting::get('conference_venue', 'Adwa Victory Memorial Hall');
    $confDate = \App\Models\WebsiteSetting::get('conference_date', 'December 12, 2026');
    $venueText = !empty($confVenue) ? "{$confVenue}, {$confCity}" : "Adwa Victory Memorial Hall, {$confCity}";
@endphp

{{-- Header Banner --}}
<div class="relative bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-14 sm:py-16 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-3">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold-500/20 border border-gold-400/40 text-gold-300 text-xs font-bold uppercase tracking-widest">
                <span>🏛</span> General Conference Accreditation
            </div>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight">
                Conference Delegate Registration
            </h1>
            <p class="text-xs sm:text-sm text-gray-200">
                General Conference &bull; {{ $confDate }} &bull; {{ $venueText }}
            </p>
        </div>
    </div>
</div>

<div class="py-14 sm:py-20 bg-surface">
    <div class="container-institutional max-w-3xl">
        
        <div class="bg-white rounded-3xl border border-surface-border p-8 sm:p-12 shadow-institutional space-y-8">
            
            <div class="border-b border-surface-border pb-6 space-y-2">
                <span class="text-xs font-bold text-gold-600 uppercase tracking-widest">Delegate Application</span>
                <h2 class="text-2xl font-serif font-bold text-primary-950">
                    Official Accreditation Form
                </h2>
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                    Submit your registration details for review by the Conference Secretariat. Upon submission, an official delegate reference number will be issued.
                </p>
            </div>

            {{-- Official Convocation & Ticket Categories Reference Banner --}}
            <div class="p-4 bg-gradient-to-r from-amber-50 via-white to-blue-50 rounded-2xl border border-amber-300/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/conference-official-poster-2026.jpg') }}" alt="Official Ticket Categories" class="w-16 h-12 object-cover rounded-lg border border-amber-300 shrink-0 shadow">
                    <div class="text-xs">
                        <strong class="text-slate-900 block font-serif">Official Ticket Categories & Pricing Active</strong>
                        <span class="text-slate-500 text-[11px]">8 Tiers from VVIP ($5,000) to Staff ($100). Accepted in UAS Gooy, ETB, USD.</span>
                    </div>
                </div>
                <a href="{{ asset('images/conference-official-poster-2026.jpg') }}" target="_blank" class="shrink-0 text-xs font-bold text-primary-700 hover:text-gold-700 underline">
                    View Poster 🔍
                </a>
            </div>

            {{-- Error Summary --}}
            @if ($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800">
                    <strong class="font-bold block mb-1">Please correct the following fields:</strong>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('conference.register.submit') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Hidden conference id --}}
                <input type="hidden" name="conference_id" value="{{ $conference ? $conference->id : 1 }}">

                {{-- Spam Prevention: Honeypot & Timestamp --}}
                <div style="display:none !important;" aria-hidden="true">
                    <input type="text" name="assembly_hp_field" tabindex="-1" autocomplete="off">
                    <input type="hidden" name="_form_time" value="{{ time() }}">
                </div>

                {{-- Full Name --}}
                <div>
                    <label for="full_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Full Legal Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('full_name') border-red-500 @enderror"
                           placeholder="e.g. Gatwech Koang Bol">
                    @error('full_name')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email & Telephone --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                            Official / Personal Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('email') border-red-500 @enderror"
                               placeholder="delegate@example.com">
                        @error('email')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="telephone" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                            Telephone / WhatsApp <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="telephone" id="telephone" value="{{ old('telephone') }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('telephone') border-red-500 @enderror"
                               placeholder="+251 9... or +211 9...">
                        @error('telephone')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Country & Organization --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="country" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                            Country of Residence <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="country" id="country" value="{{ old('country') }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('country') border-red-500 @enderror"
                               placeholder="e.g. Ethiopia, South Sudan, USA, Canada">
                        @error('country')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="organization" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                            Community / Institutional Body (Optional)
                        </label>
                        <input type="text" name="organization" id="organization" value="{{ old('organization') }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                               placeholder="e.g. Addis Ababa Chapter, Gambella Youth, Diaspora Council">
                    </div>
                </div>

                {{-- Delegate Category --}}
                @php
                    $selectedCategory = old('delegate_category', request('category', ''));
                @endphp
                <div>
                    <label for="delegate_category" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Official Accreditation Category & Ticket Tier <span class="text-red-500">*</span>
                    </label>
                    <select name="delegate_category" id="delegate_category" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition bg-white font-medium">
                        <option value="">-- Select Your Accreditation Category --</option>
                        <option value="VVIP (Sovereign Leaders)" {{ str_starts_with(strtoupper($selectedCategory), 'VVIP') ? 'selected' : '' }}>👑 VVIP — Sovereign Leaders (USD 5,000 / ETB 925,000)</option>
                        <option value="VIP (Government & Diplomatic Leaders)" {{ str_starts_with(strtoupper($selectedCategory), 'VIP') && !str_starts_with(strtoupper($selectedCategory), 'VVIP') ? 'selected' : '' }}>🏛️ VIP — Government & Diplomatic Leaders (USD 2,000 / ETB 370,000)</option>
                        <option value="GOLD (Traditional & Community Leaders)" {{ stripos($selectedCategory, 'Gold') !== false ? 'selected' : '' }}>⭐ GOLD — Traditional & Community Leaders (USD 1,000 / ETB 185,000)</option>
                        <option value="WHITE (Special Guests)" {{ stripos($selectedCategory, 'White') !== false ? 'selected' : '' }}>🎓 WHITE — Special Guests & Academics (USD 500 / ETB 92,500)</option>
                        <option value="BLUE (Official Delegation)" {{ stripos($selectedCategory, 'Blue') !== false ? 'selected' : '' }}>🌍 BLUE — Official Delegation (USD 300 / ETB 55,500)</option>
                        <option value="GREEN (Religious & Spiritual Leaders)" {{ stripos($selectedCategory, 'Green') !== false ? 'selected' : '' }}>🕊️ GREEN — Religious & Spiritual Leaders (USD 300 / ETB 55,500)</option>
                        <option value="MEDIA (Press & Broadcasting)" {{ stripos($selectedCategory, 'Media') !== false ? 'selected' : '' }}>🎙️ MEDIA — Press & Broadcasting (USD 200 / ETB 37,000)</option>
                        <option value="STAFF (Organizing Committee)" {{ stripos($selectedCategory, 'Staff') !== false ? 'selected' : '' }}>📋 STAFF — Organizing Committee (USD 100 / ETB 18,500)</option>
                        <option value="General Delegate" {{ $selectedCategory == 'General Delegate' ? 'selected' : '' }}>👥 General Community Delegate</option>
                    </select>
                </div>

                {{-- Additional Notes --}}
                <div>
                    <label for="message" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Special Inquiries / Travel Information (Optional)
                    </label>
                    <textarea name="message" id="message" rows="3"
                              class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                              placeholder="Any specific delegation details, accessibility requirements, or arrival notes">{{ old('message') }}</textarea>
                </div>

                {{-- Privacy Notice Consent --}}
                <div class="pt-2 p-4 bg-surface rounded-xl border border-surface-border">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="privacy_consent" value="1" required
                               class="w-4 h-4 mt-0.5 rounded border-gray-300 text-primary-600 focus:ring-primary-500" {{ old('privacy_consent') ? 'checked' : '' }}>
                        <span class="text-xs text-gray-700 leading-relaxed">
                            I confirm that the details provided are accurate and consent to administrative processing by the Secretariat under the Assembly <a href="{{ route('privacy') }}" target="_blank" class="text-primary-700 underline font-semibold">Privacy Policy</a>.
                        </span>
                    </label>
                    @error('privacy_consent')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4">
                    <button type="submit" class="btn-gold !py-3.5 w-full text-sm font-bold uppercase tracking-wider shadow-lg hover:shadow-gold-500/30">
                        Submit Delegate Registration &rarr;
                    </button>
                </div>

            </form>

        </div>

    </div>
</div>

@endsection

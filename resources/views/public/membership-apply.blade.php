@extends('layouts.public')

@section('title', 'Apply for Membership | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Submit an application for formal membership in the Naath Nuer Leadership Global Assembly.')

@section('content')

{{-- Header Banner --}}
<div class="relative bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-14 sm:py-16 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-3">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold-500/20 border border-gold-400/40 text-gold-300 text-xs font-bold uppercase tracking-widest">
                <span>✦</span> Assembly Membership Registry
            </div>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight">
                Membership Application Form
            </h1>
            <p class="text-xs sm:text-sm text-gray-200">
                Submit your credentials for review by the Assembly Membership Department.
            </p>
        </div>
    </div>
</div>

<div class="py-14 sm:py-20 bg-surface">
    <div class="container-institutional max-w-3xl">
        
        <div class="bg-white rounded-3xl border border-surface-border p-8 sm:p-12 shadow-institutional space-y-8">
            
            <div class="border-b border-surface-border pb-6 space-y-2">
                <span class="text-xs font-bold text-gold-600 uppercase tracking-widest">Institutional Enrollment</span>
                <h2 class="text-2xl font-serif font-bold text-primary-950">
                    Applicant Information
                </h2>
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                    Please provide the minimum necessary personal and professional details. All applications are reviewed by authorized administrative personnel.
                </p>
            </div>

            {{-- Error Summary --}}
            @if ($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800">
                    <strong class="font-bold block mb-1">Please correct the following errors:</strong>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('membership.apply.submit') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Spam Prevention: Honeypot & Timestamp --}}
                <div style="display:none !important;" aria-hidden="true">
                    <input type="text" name="assembly_hp_field" tabindex="-1" autocomplete="off">
                    <input type="hidden" name="_form_time" value="{{ time() }}">
                </div>

                {{-- Membership Category --}}
                <div>
                    <label for="category_id" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Membership Category <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id" id="category_id" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition bg-white">
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ (old('category_id', $selectedCategory) == $c->id) ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Full Name --}}
                <div>
                    <label for="full_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Full Legal Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('full_name') border-red-500 @enderror"
                           placeholder="Enter your full legal name">
                    @error('full_name')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email & Telephone --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('email') border-red-500 @enderror"
                               placeholder="applicant@example.com">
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

                {{-- Country & City --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="country" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                            Country of Residence <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="country" id="country" value="{{ old('country') }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('country') border-red-500 @enderror"
                               placeholder="e.g. Ethiopia, South Sudan, Kenya, USA">
                        @error('country')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="city" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                            City / Town (Optional)
                        </label>
                        <input type="text" name="city" id="city" value="{{ old('city') }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                               placeholder="e.g. Addis Ababa, Gambella, Juba">
                    </div>
                </div>

                {{-- Occupation / Background --}}
                <div>
                    <label for="occupation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Professional Background / Occupation (Optional)
                    </label>
                    <input type="text" name="occupation" id="occupation" value="{{ old('occupation') }}"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                           placeholder="e.g. Educator, Legal Professional, Civil Engineer, Student">
                </div>

                {{-- Statement of Intent --}}
                <div>
                    <label for="statement_of_intent" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Brief Statement of Interest (Optional)
                    </label>
                    <textarea name="statement_of_intent" id="statement_of_intent" rows="3"
                              class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                              placeholder="Describe your interest in participating in Assembly initiatives and community leadership">{{ old('statement_of_intent') }}</textarea>
                </div>

                {{-- Privacy Notice Consent --}}
                <div class="pt-2 p-4 bg-surface rounded-xl border border-surface-border">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="privacy_consent" value="1" required
                               class="w-4 h-4 mt-0.5 rounded border-gray-300 text-primary-600 focus:ring-primary-500" {{ old('privacy_consent') ? 'checked' : '' }}>
                        <span class="text-xs text-gray-700 leading-relaxed">
                            I confirm that the submitted details are correct and consent to the Assembly processing my application pursuant to the <a href="{{ route('privacy') }}" target="_blank" class="text-primary-700 underline font-semibold">Privacy Policy</a>.
                        </span>
                    </label>
                    @error('privacy_consent')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4">
                    <button type="submit" class="btn-gold !py-3.5 w-full text-sm font-bold uppercase tracking-wider shadow-lg hover:shadow-gold-500/30">
                        Submit Membership Application &rarr;
                    </button>
                </div>

            </form>

        </div>

    </div>
</div>

@endsection

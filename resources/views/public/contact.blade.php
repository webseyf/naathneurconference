@extends('layouts.public')

@section('title', 'Contact Us | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Contact the General Secretariat of the Naath Nuer Leadership Global Assembly in Addis Ababa, Ethiopia.')

@section('content')

{{-- Header Banner --}}
<div class="bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-16 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-400">Institutional Secretariat</span>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white">
                Contact the Secretariat
            </h1>
            <p class="text-sm sm:text-base text-gray-200">
                Official contact channels for general inquiries, conference coordination, and institutional correspondence.
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-white">
    <div class="container-institutional">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            {{-- Contact Information Column --}}
            <div class="lg:col-span-5 space-y-8">
                
                <div class="space-y-3">
                    <span class="text-xs font-bold text-gold-600 uppercase tracking-widest">Official Channels</span>
                    <h2 class="text-2xl sm:text-3xl font-serif font-bold text-primary-950">
                        Assembly Headquarters
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Communications are handled directly through the General Secretariat in Addis Ababa.
                    </p>
                </div>

                <div class="space-y-4 text-xs sm:text-sm">
                    
                    {{-- 1. Telephone (Direct Click-to-Call) --}}
                    <a href="tel:+251956364099" class="flex items-start gap-4 p-5 bg-surface hover:bg-gold-50/50 rounded-2xl border border-surface-border hover:border-gold-400 transition group block">
                        <div class="w-11 h-11 rounded-xl bg-gold-500 text-primary-950 flex items-center justify-center shrink-0 mt-0.5 group-hover:scale-105 transition-transform shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest block">Direct Telephone Line</span>
                            <strong class="font-serif font-bold text-base text-primary-950 group-hover:text-primary-700 block mt-0.5">+251 956 364 099</strong>
                            <span class="text-[11px] text-gold-700 font-semibold block mt-0.5">Click to Call Secretariat &rarr;</span>
                        </div>
                    </a>

                    {{-- 2. Email (Direct Click-to-Email) --}}
                    <a href="mailto:Nyajesusnyayecu@gmail.com" class="flex items-start gap-4 p-5 bg-surface hover:bg-primary-50/60 rounded-2xl border border-surface-border hover:border-primary-400 transition group block">
                        <div class="w-11 h-11 rounded-xl bg-primary-900 text-gold-300 flex items-center justify-center shrink-0 mt-0.5 group-hover:scale-105 transition-transform shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest block">Official Contact Email</span>
                            <strong class="font-serif font-bold text-sm text-primary-950 group-hover:text-primary-700 block mt-0.5">Nyajesusnyayecu@gmail.com</strong>
                            <span class="text-[11px] text-primary-700 font-semibold block mt-0.5">Click to Send Email &rarr;</span>
                        </div>
                    </a>

                    {{-- 3. Location --}}
                    <div class="flex items-start gap-4 p-5 bg-surface rounded-2xl border border-surface-border">
                        <div class="w-11 h-11 rounded-xl bg-primary-100 text-primary-800 flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest block">Headquarters & Secretariat</span>
                            <strong class="font-serif font-bold text-base text-primary-950 block mt-0.5">Addis Ababa, Ethiopia</strong>
                            <span class="text-[11px] text-gray-500 block mt-0.5">Diplomatic & Administrative Headquarters</span>
                        </div>
                    </div>

                    {{-- Quick Messaging Channels (WhatsApp & Telegram) --}}
                    <div class="pt-2 grid grid-cols-2 gap-3">
                        <a href="https://wa.me/251956364099?text=Hello%20Naath%20Nuer%20Leadership%20Global%20Assembly" target="_blank" rel="noopener noreferrer" 
                           class="flex items-center justify-center gap-2 p-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider shadow-md transition transform hover:-translate-y-0.5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.392-10.416c-4.28 0-7.76 3.479-7.76 7.76 0 1.365.356 2.647.978 3.763l-1.042 3.805 3.916-1.026c1.07.585 2.298.918 3.608.918 4.28 0 7.76-3.48 7.76-7.76s-3.48-7.76-7.76-7.76z"/></svg>
                            <span>WhatsApp</span>
                        </a>
                        <a href="https://t.me/+251956364099" target="_blank" rel="noopener noreferrer" 
                           class="flex items-center justify-center gap-2 p-3.5 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-bold text-xs uppercase tracking-wider shadow-md transition transform hover:-translate-y-0.5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                            <span>Telegram</span>
                        </a>
                    </div>

                </div>

            </div>

            {{-- Inquiry Submission Form --}}
            <div class="lg:col-span-7">
                <div class="bg-surface rounded-2xl border border-surface-border p-8 sm:p-10 shadow-sm space-y-6">
                    
                    <div class="border-b border-surface-border pb-4">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gold-700 bg-gold-100 px-2.5 py-1 rounded">Transmission Desk</span>
                        <h3 class="text-2xl font-serif font-bold text-primary-950 mt-1">Institutional Inquiry Form</h3>
                        <p class="text-xs text-gray-500 mt-1">Your message will be routed directly to the appropriate Secretariat desk.</p>
                    </div>

                    {{-- Error Summary --}}
                    @if ($errors->any())
                        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800">
                            <strong class="font-bold block mb-1">Please correct the following:</strong>
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.inquiry.submit') }}" method="POST" class="space-y-5">
                        @csrf

                        {{-- Spam Prevention --}}
                        <div style="display:none !important;" aria-hidden="true">
                            <input type="text" name="assembly_hp_field" tabindex="-1" autocomplete="off">
                            <input type="hidden" name="_form_time" value="{{ time() }}">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Your Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" required value="{{ old('name') }}"
                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                   placeholder="Full Name">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email" required value="{{ old('email') }}"
                                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                       placeholder="email@example.com">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                    Telephone (Optional)
                                </label>
                                <input type="text" name="telephone" value="{{ old('telephone') }}"
                                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                       placeholder="+251 ...">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Inquiry Category <span class="text-red-500">*</span>
                            </label>
                            <select name="inquiry_category" required
                                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                @foreach($inquiryCategories as $key => $label)
                                    <option value="{{ $key }}" {{ old('inquiry_category') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Subject <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="subject" required value="{{ old('subject') }}"
                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                   placeholder="Brief summary of inquiry">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Message <span class="text-red-500">*</span>
                            </label>
                            <textarea name="message" rows="5" required
                                      class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                      placeholder="Please enter your message or inquiry...">{{ old('message') }}</textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn-primary-blue !py-3 w-full text-xs font-bold uppercase tracking-wider">
                                Send Message to Secretariat
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection


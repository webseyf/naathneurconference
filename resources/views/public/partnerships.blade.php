@extends('layouts.public')

@section('title', 'Partnerships & Cooperation | Naath Nuer Leadership Global Assembly')
@section('meta_description', 'Explore partnership and institutional cooperation opportunities with the Naath Nuer Leadership Global Assembly General Conference.')

@section('content')

{{-- Header Banner --}}
<div class="relative bg-gradient-to-r from-primary-800 via-primary-700 to-primary-800 text-white py-16 sm:py-20 border-b-2 border-gold-400/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-gold-400/40 text-gold-300 text-xs font-bold uppercase tracking-widest backdrop-blur-sm">
                <span>✦</span> Institutional Cooperation
            </div>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight">
                Partnerships & Global Cooperation
            </h1>
            <p class="text-sm sm:text-base text-blue-100 leading-relaxed max-w-2xl">
                Collaborating with academic bodies, non-governmental organizations, diaspora councils, corporate sponsors, and development partners for community advancement.
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-[#FAFBFD]">
    <div class="container-institutional">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            {{-- Left Column: Cooperation Framework --}}
            <div class="lg:col-span-6 space-y-8">
                
                <div class="space-y-3">
                    <span class="text-xs font-bold text-gold-600 uppercase tracking-widest">Strategic Alliances</span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-primary-950">
                        Institutional Engagement Areas
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                        The Assembly is committed to transparent, principled institutional partnerships that enhance community governance, cultural preservation, and humanitarian support.
                    </p>
                </div>

                <div class="space-y-4">
                    <div class="p-6 bg-white rounded-2xl border border-surface-border text-xs space-y-2 shadow-sm">
                        <div class="flex items-center gap-2 text-gold-600 font-bold text-sm">
                            <span>01.</span>
                            <h4 class="font-bold text-primary-950 font-serif">Academic & Linguistic Research</h4>
                        </div>
                        <p class="text-gray-600 leading-relaxed pl-6">
                            Joint research with universities, linguistic institutes, and cultural repositories documenting Thok Nath, oral traditions, and anthropological records.
                        </p>
                    </div>

                    <div class="p-6 bg-white rounded-2xl border border-surface-border text-xs space-y-2 shadow-sm">
                        <div class="flex items-center gap-2 text-gold-600 font-bold text-sm">
                            <span>02.</span>
                            <h4 class="font-bold text-primary-950 font-serif">Peacebuilding & Community Dialogue</h4>
                        </div>
                        <p class="text-gray-600 leading-relaxed pl-6">
                            Coordination with regional peace networks, humanitarian bodies, and traditional reconciliatory mechanisms.
                        </p>
                    </div>

                    <div class="p-6 bg-white rounded-2xl border border-surface-border text-xs space-y-2 shadow-sm">
                        <div class="flex items-center gap-2 text-gold-600 font-bold text-sm">
                            <span>03.</span>
                            <h4 class="font-bold text-primary-950 font-serif">General Conference Host & Sponsorship</h4>
                        </div>
                        <p class="text-gray-600 leading-relaxed pl-6">
                            Partnering with institutional donors and community foundations to support conference hosting logistics in Addis Ababa, travel facilitation for delegates, and publication of resolutions.
                        </p>
                    </div>

                    <div class="p-6 bg-white rounded-2xl border border-surface-border text-xs space-y-2 shadow-sm">
                        <div class="flex items-center gap-2 text-gold-600 font-bold text-sm">
                            <span>04.</span>
                            <h4 class="font-bold text-primary-950 font-serif">Community Development & Youth Support</h4>
                        </div>
                        <p class="text-gray-600 leading-relaxed pl-6">
                            Supporting healthcare awareness, educational resources, and leadership capacity building across regional homelands and diaspora hubs.
                        </p>
                    </div>
                </div>

                {{-- Official Sponsorship Packages Graphic --}}
                <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-md">
                    <img src="{{ asset('images/client/image8.jpeg') }}" alt="General Conference Sponsorship Packages" class="w-full h-auto object-contain">
                </div>

                <div class="p-6 bg-ivory rounded-2xl border border-gold-300 text-xs text-gray-700 space-y-1">
                    <strong class="font-bold text-primary-950 flex items-center gap-2 text-sm">
                        <span class="text-gold-600">ℹ</span> Integrity & Governance Protocol:
                    </strong>
                    <p class="leading-relaxed">
                        The Assembly does not display unofficial partner logos or unconfirmed agreements. All institutional memorandums of understanding (MoU) are published through the document library upon formal executive ratification.
                    </p>
                </div>

            </div>

            {{-- Right Column: Partnership Inquiry Form --}}
            <div class="lg:col-span-6">
                <div class="bg-white rounded-3xl border border-surface-border p-8 sm:p-10 shadow-institutional space-y-6">
                    <div class="border-b border-surface-border pb-4 space-y-1">
                        <span class="text-xs font-bold text-gold-600 uppercase tracking-widest">Executive Desk</span>
                        <h3 class="text-2xl font-serif font-bold text-primary-950">Submit Cooperation Proposal</h3>
                        <p class="text-xs text-gray-500">Your inquiry will be reviewed by the Executive Office of International Engagement.</p>
                    </div>

                    <form action="{{ route('contact.partnership.submit') }}" method="POST" class="space-y-5">
                        @csrf

                        {{-- Spam Prevention --}}
                        <div style="display:none !important;" aria-hidden="true">
                            <input type="text" name="assembly_hp_field" tabindex="-1" autocomplete="off">
                            <input type="hidden" name="_form_time" value="{{ time() }}">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                Organization / Entity Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="organization_name" required value="{{ old('organization_name') }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                                   placeholder="e.g. Foundation, Academic Institute, or Development NGO">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                    Contact Person <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="contact_person" required value="{{ old('contact_person') }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                                       placeholder="Name & Title">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                    Official Email Address <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email" required value="{{ old('email') }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                                       placeholder="contact@entity.org">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                    Country of Headquarters <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="country" required value="{{ old('country') }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                                       placeholder="e.g. Ethiopia, Kenya, USA">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                    Telephone / WhatsApp
                                </label>
                                <input type="text" name="telephone" value="{{ old('telephone') }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                                       placeholder="+251 ... or +1 ...">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                Cooperation Focus Track <span class="text-red-500">*</span>
                            </label>
                            <select name="partnership_type" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition bg-white">
                                @foreach(\App\Models\PartnershipInquiry::TYPES as $key => $label)
                                    <option value="{{ $key }}" {{ old('partnership_type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                Proposal Summary & Scope <span class="text-red-500">*</span>
                            </label>
                            <textarea name="proposal_summary" rows="4" required
                                      class="w-full px-4 py-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                                      placeholder="Briefly describe the proposed cooperation, target constituency, and intended objectives.">{{ old('proposal_summary') }}</textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn-gold !py-3.5 w-full text-sm font-bold uppercase tracking-wider shadow-lg hover:shadow-gold-500/30">
                                Transmit Partnership Proposal &rarr;
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

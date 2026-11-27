@extends('layouts.public')

@section('title', "Women's & Youth Participation | Naath Nuer Leadership Global Assembly")
@section('meta_description', "Explore the Assembly's commitment to women's leadership, youth empowerment, mentorship and educational inclusion.")

@section('content')

{{-- Header Banner --}}
<div class="bg-gradient-to-r from-primary-950 via-primary-900 to-primary-850 text-white py-16 border-b-2 border-gold-500/40">
    <div class="container-institutional">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-gold-400">Inclusive Governance</span>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white">
                Women & Youth Leadership
            </h1>
            <p class="text-sm sm:text-base text-gray-200">
                Centering women officeholders and emerging youth in decision-making, educational capacity building, and community development.
            </p>
        </div>
    </div>
</div>

<div class="py-16 bg-white">
    <div class="container-institutional">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <div class="lg:col-span-8 space-y-10">
                
                <div class="space-y-4 text-xs sm:text-sm text-gray-700 leading-relaxed">
                    <p class="text-base text-primary-950 font-serif font-semibold">
                        The Naath Nuer Leadership Global Assembly affirms that no sustainable progress, peacebuilding, or cultural preservation is possible without the direct and equal participation of women and youth.
                    </p>
                    <p>
                        With the Assembly founded and presided over by <strong>Dr. Rebecca Nyajesus Nyayecu Duen</strong>, women's executive leadership is an active operational reality of the institution. We work to ensure women’s perspectives are deeply woven into every resolution, conference delegation, and committee appointment.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4">
                    <div class="p-6 bg-surface rounded-2xl border border-surface-border space-y-3">
                        <span class="w-8 h-8 rounded-lg bg-gold-100 text-gold-800 font-serif font-bold text-base flex items-center justify-center">W</span>
                        <h3 class="font-serif font-bold text-lg text-primary-950">Women’s Executive Participation</h3>
                        <ul class="text-xs text-gray-600 space-y-2 list-disc pl-4 leading-relaxed">
                            <li>Dedicated representation across General Conference committees.</li>
                            <li>Support for women community organizers and peacebuilding networks.</li>
                            <li>Forums on family welfare, maternal healthcare awareness, and social resilience.</li>
                        </ul>
                    </div>

                    <div class="p-6 bg-surface rounded-2xl border border-surface-border space-y-3">
                        <span class="w-8 h-8 rounded-lg bg-primary-100 text-primary-800 font-serif font-bold text-base flex items-center justify-center">Y</span>
                        <h3 class="font-serif font-bold text-lg text-primary-950">Youth Mentorship & Education</h3>
                        <ul class="text-xs text-gray-600 space-y-2 list-disc pl-4 leading-relaxed">
                            <li>Engaging youth across diaspora cities and regional homelands.</li>
                            <li>Academic mentorship, higher education encouragement, and scholarship connections.</li>
                            <li>Thok Nath intergenerational language circles and digital cultural learning.</li>
                        </ul>
                    </div>
                </div>

                <div class="p-6 bg-ivory rounded-2xl border border-gold-300 text-xs text-gray-700 space-y-2">
                    <strong class="font-bold text-primary-950 block">Youth & Scholar Membership Tier:</strong>
                    <p>
                        To encourage active participation, the Assembly maintains a specialized <strong>Youth and Academic Scholar</strong> membership tier with facilitated registration.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('membership.apply') }}" class="btn-primary-blue !py-2 !px-4 text-xs font-semibold inline-block">
                            Apply as Youth / Scholar Delegate &rarr;
                        </a>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-4 space-y-6">
                
                <div class="p-6 bg-primary-950 text-white rounded-2xl border border-gold-400/30 space-y-3 text-xs">
                    <h4 class="font-serif font-bold text-sm text-gold-400 pb-2 border-b border-primary-800">
                        General Conference 2026 Youth & Women Sessions
                    </h4>
                    <p class="text-gray-300 leading-relaxed">
                        The upcoming conference in Addis Ababa on December 12, 2026 includes dedicated plenary segments for women and youth leaders.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('conference') }}" class="btn-gold !py-2.5 w-full text-center text-xs font-bold uppercase tracking-wider block">
                            Register for Conference
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection


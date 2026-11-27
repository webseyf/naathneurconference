import re

with open('resources/views/public/home.blade.php', 'r', encoding='utf-8') as f:
    text = f.read()

# Remove all 5.5 sections
clean_text = re.sub(
    r'\s*\{\{-- ========================================================================= --\}\}\s*\{\{-- 5\.5 OFFICIAL BOOKS LIBRARY FEATURED COLLECTION --\}\}.*?<\/section>',
    '',
    text,
    flags=re.DOTALL
)

# Remove any Amazon link references from the entire home page
clean_text = clean_text.replace('https://a.co/d/0aFDncbs', '/books')
clean_text = clean_text.replace('Buy on Amazon ($100)', 'Order Book ($100 / ETB 18,500)')
clean_text = clean_text.replace('Order on Amazon', 'Order Book ($100 / ETB 18,500)')

new_section = """
    {{-- ========================================================================= --}}
    {{-- 5.5 OFFICIAL BOOKS LIBRARY FEATURED COLLECTION --}}
    {{-- ========================================================================= --}}
    <section class="py-16 sm:py-20 bg-gradient-to-b from-slate-900 via-primary-950 to-slate-950 text-white relative overflow-hidden border-y-2 border-gold-400/30">
        {{-- Subtle Gold Ambient Glow --}}
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[800px] h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="container-institutional relative z-10">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-8 mb-12 border-b border-gold-400/20 pb-8">
                <div class="space-y-2 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold-400/10 border border-gold-400/30 text-gold-300 text-xs font-bold tracking-wider uppercase">
                        <span>📚 Author &amp; Literary Collection</span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white tracking-tight">
                        Official Books Library
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                        Dedicated to preserving, presenting and sharing the literary works, historical writings, royal heritage and publications of <strong class="text-gold-300">Dr. Rebecca Nyajesus Nyayecu Duen Elect of God</strong>.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('books') }}" class="btn-gold !py-3 !px-6 text-xs uppercase tracking-wider font-bold shadow-xl inline-flex items-center gap-2">
                        <span>Explore Full Library (2 Books)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('books.detail', 'queen-of-kings-edition-2') }}#order-section" class="btn-outline-gold !py-3 !px-5 text-xs uppercase tracking-wider font-bold inline-flex items-center gap-2">
                        <span>Order Book ($100 / ETB 18,500)</span>
                    </a>
                </div>
            </div>

            {{-- Exactly Two Featured Publications --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                {{-- Book 1 --}}
                <div class="bg-slate-900/80 border border-gold-400/40 rounded-3xl p-6 sm:p-8 backdrop-blur-md hover:border-gold-400 hover:shadow-2xl transition flex flex-col sm:flex-row gap-6 items-center sm:items-start group">
                    <div class="w-40 sm:w-44 shrink-0 rounded-xl overflow-hidden shadow-2xl border-2 border-gold-400/60 cursor-pointer group-hover:scale-105 transition-transform"
                         onclick="openLightbox('{{ asset('images/books/queen-of-kings-edition-2.jpg') }}', 'QUEEN OF KINGS: Empress Nyajesus Nyayecu Elect of God – Edition 2')">
                        <img src="{{ asset('images/books/queen-of-kings-edition-2.jpg') }}" alt="Queen of Kings Edition 2" class="w-full h-auto object-cover">
                    </div>
                    <div class="space-y-3 flex-1 text-center sm:text-left">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-gold-400 text-slate-950">Book 01 &bull; Edition 2</span>
                        <h3 class="font-serif font-bold text-lg text-white group-hover:text-gold-300 transition">
                            QUEEN OF KINGS
                        </h3>
                        <p class="text-xs text-gold-300 font-medium">
                            Empress Nyajesus Nyayecu Elect of God – Edition 2
                        </p>
                        <p class="text-[11px] text-slate-300 leading-relaxed">
                            Davidic Solomonic Dynasty. Documenting royal heritage, divine sovereign lineage, and sacred African leadership.
                        </p>
                        <div class="pt-2 flex items-center justify-between border-t border-slate-800">
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase font-bold">Official Rate</span>
                                <strong class="text-gold-300 text-sm font-extrabold">$100 USD / 18,500 ETB</strong>
                            </div>
                            <a href="{{ route('books.detail', 'queen-of-kings-edition-2') }}" class="btn-primary-blue !py-1.5 !px-3 !text-xs font-bold">Details &amp; Order &rarr;</a>
                        </div>
                    </div>
                </div>

                {{-- Book 2 --}}
                <div class="bg-slate-900/80 border border-gold-400/40 rounded-3xl p-6 sm:p-8 backdrop-blur-md hover:border-gold-400 hover:shadow-2xl transition flex flex-col sm:flex-row gap-6 items-center sm:items-start group">
                    <div class="w-40 sm:w-44 shrink-0 rounded-xl overflow-hidden shadow-2xl border-2 border-gold-400/60 cursor-pointer group-hover:scale-105 transition-transform"
                         onclick="openLightbox('{{ asset('images/books/queen-of-kings-canaan-wakanda.png') }}', 'QUEEN OF KINGS: Empress Nyajesus Nyayecu Elect of God of the Kingdom of Canaan United Afro States')">
                        <img src="{{ asset('images/books/queen-of-kings-canaan-wakanda.png') }}" alt="Queen of Kings Kingdom of Canaan" class="w-full h-auto object-cover">
                    </div>
                    <div class="space-y-3 flex-1 text-center sm:text-left">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-primary-800 text-gold-300 border border-gold-400/40">Book 02 &bull; Canaan Wakanda</span>
                        <h3 class="font-serif font-bold text-lg text-white group-hover:text-gold-300 transition">
                            QUEEN OF KINGS
                        </h3>
                        <p class="text-xs text-gold-300 font-medium">
                            Kingdom of Canaan United Afro States Southern Sudan Wakanda
                        </p>
                        <p class="text-[11px] text-slate-300 leading-relaxed">
                            Hebrew Israelites True Biblical History Origin. Inscription: Nyajesus Rebecca Duen 108 Tunebunysang Menelik IV.
                        </p>
                        <div class="pt-2 flex items-center justify-between border-t border-slate-800">
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase font-bold">Official Rate</span>
                                <strong class="text-gold-300 text-sm font-extrabold">$100 USD / 18,500 ETB</strong>
                            </div>
                            <a href="{{ route('books.detail', 'queen-of-kings-canaan-wakanda') }}" class="btn-primary-blue !py-1.5 !px-3 !text-xs font-bold">Details &amp; Order &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
"""

target = '    {{-- ========================================================================= --}}\n    {{-- 6. OFFICIAL STRATEGIC PILLARS & 4-PHASE ROADMAP --}}'
if target in clean_text:
    final_text = clean_text.replace(target, new_section.strip() + '\n\n' + target, 1)
    with open('resources/views/public/home.blade.php', 'w', encoding='utf-8') as f:
        f.write(final_text)
    print("SUCCESS: Section 5.5 written once and Amazon links removed. Count:", final_text.count("5.5 OFFICIAL BOOKS LIBRARY"))
else:
    print("ERROR: Target marker not found")

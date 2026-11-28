{{-- Contenido SEO editorial y estructurado del país (config/seo_countries.php). --}}
@php
    $roleLabel = $type === 'sugar_daddy' ? 'Sugar Daddy' : 'Sugar Babies';
@endphp

<div class="px-4 sm:px-6 md:px-10 py-12 max-w-5xl mx-auto space-y-12">

    {{-- 1. INTRODUCCIÓN EDITORIAL --}}
    @if (!empty($seo['intro']))
        <section class="bg-slate-950/85 backdrop-blur-2xl rounded-[2.5rem] p-8 md:p-12 border border-white/10 shadow-2xl relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-60 h-60 bg-pink-500/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-60 h-60 bg-purple-500/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-pink-500/10 border border-pink-500/30 text-pink-300 text-xs font-black uppercase tracking-wider mb-6">
                    <span>✨</span> Comunidad Exclusiva en {{ $country->name }}
                </div>

                <h2 class="text-2xl md:text-4xl font-black text-white tracking-tight leading-tight mb-6">
                    Sugar Dating en {{ $country->name }}: Claridad, discreción y acuerdos mutuos
                </h2>

                <div class="space-y-4 text-slate-200 text-base md:text-lg leading-relaxed">
                    @foreach ($seo['intro'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                {{-- Badges de Valor --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8 pt-8 border-t border-white/10">
                    <div class="bg-white/5 rounded-2xl p-4 border border-white/5 text-center">
                        <span class="text-2xl mb-1 block">🔒</span>
                        <span class="text-xs font-bold text-white uppercase tracking-wider block">100% Discreción</span>
                        <span class="text-[11px] text-slate-400">Tú decides quién te ve</span>
                    </div>
                    <div class="bg-white/5 rounded-2xl p-4 border border-white/5 text-center">
                        <span class="text-2xl mb-1 block">💖</span>
                        <span class="text-xs font-bold text-white uppercase tracking-wider block">Match Mutuo</span>
                        <span class="text-[11px] text-slate-400">Sin mensajes molestos</span>
                    </div>
                    <div class="bg-white/5 rounded-2xl p-4 border border-white/5 text-center">
                        <span class="text-2xl mb-1 block">🛡️</span>
                        <span class="text-xs font-bold text-white uppercase tracking-wider block">Moderado 24/7</span>
                        <span class="text-[11px] text-slate-400">Perfiles verificados</span>
                    </div>
                    <div class="bg-white/5 rounded-2xl p-4 border border-white/5 text-center">
                        <span class="text-2xl mb-1 block">🔞</span>
                        <span class="text-xs font-bold text-white uppercase tracking-wider block">+18 Estricto</span>
                        <span class="text-[11px] text-slate-400">Adultos responsables</span>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 2. CÓMO FUNCIONA (PASO A PASO MODULAR) --}}
    @if (!empty($seo['how_it_works']))
        <section class="space-y-6">
            <div class="text-center md:text-left">
                <span class="text-xs font-black uppercase tracking-widest text-pink-400">Proceso transparente</span>
                <h2 class="text-2xl md:text-3xl font-black text-white tracking-tight mt-1">
                    Cómo funciona BigDad en {{ $country->name }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-950/85 backdrop-blur-xl rounded-3xl p-6 md:p-8 border border-white/10 shadow-xl relative overflow-hidden group hover:border-pink-500/40 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-3xl font-black text-pink-500/40 group-hover:text-pink-400 transition-colors">01</span>
                        <span class="w-12 h-12 rounded-2xl bg-pink-500/10 border border-pink-500/20 flex items-center justify-center text-xl">📝</span>
                    </div>
                    <h3 class="text-lg font-black text-white mb-2">Crea tu perfil gratis</h3>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        Regístrate en pocos minutos, confirma tu mayoría de edad y sube tus fotos. Nuestro equipo las revisa para garantizar autenticidad.
                    </p>
                </div>

                <div class="bg-slate-950/85 backdrop-blur-xl rounded-3xl p-6 md:p-8 border border-white/10 shadow-xl relative overflow-hidden group hover:border-pink-500/40 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-3xl font-black text-pink-500/40 group-hover:text-pink-400 transition-colors">02</span>
                        <span class="w-12 h-12 rounded-2xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center text-xl">✨</span>
                    </div>
                    <h3 class="text-lg font-black text-white mb-2">Explora con discreción</h3>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        Navega por perfiles de tu ciudad, filtra según tus intereses y dale Like únicamente a las personas con las que sientas química.
                    </p>
                </div>

                <div class="bg-slate-950/85 backdrop-blur-xl rounded-3xl p-6 md:p-8 border border-white/10 shadow-xl relative overflow-hidden group hover:border-pink-500/40 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-3xl font-black text-pink-500/40 group-hover:text-pink-400 transition-colors">03</span>
                        <span class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-xl">💬</span>
                    </div>
                    <h3 class="text-lg font-black text-white mb-2">Match y conversación</h3>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        El chat privado se abre únicamente cuando el interés es mutuo. Conversen con tranquilidad y definan juntos qué esperan de la relación.
                    </p>
                </div>
            </div>

            @if (count($seo['how_it_works']) > 1)
                <div class="bg-slate-950/70 rounded-2xl p-6 border border-white/10 text-slate-300 text-sm leading-relaxed">
                    @foreach (array_slice($seo['how_it_works'], 1) as $extraParagraph)
                        <p class="mb-2 last:mb-0">{{ $extraParagraph }}</p>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    {{-- 3. CIUDADES DESTACADAS --}}
    @if (!empty($seo['cities_text']) || !empty($seo['cities']))
        <section class="bg-slate-950/85 backdrop-blur-2xl rounded-[2.5rem] p-8 md:p-12 border border-white/10 shadow-2xl space-y-6">
            <div>
                <span class="text-xs font-black uppercase tracking-widest text-pink-400">Encuentros locales</span>
                <h2 class="text-2xl md:text-3xl font-black text-white tracking-tight mt-1">
                    Ciudades principales para {{ $roleLabel }} en {{ $country->name }}
                </h2>
            </div>

            <div class="space-y-4 text-slate-200 text-base leading-relaxed">
                @foreach ($seo['cities_text'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            @if (!empty($seo['cities']))
                <div class="pt-4 border-t border-white/10">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-4">Destinos con mayor presencia:</span>
                    <ul class="flex flex-wrap gap-2.5">
                        @foreach ($seo['cities'] as $cityName)
                            <li class="px-4 py-2 bg-slate-900/90 rounded-2xl text-slate-200 text-xs font-bold border border-white/15 hover:border-pink-500/50 hover:text-white transition-all shadow-md flex items-center gap-2">
                                <span class="text-pink-400">📍</span>
                                <span>{{ $cityName }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>
    @endif

    {{-- 4. SEGURIDAD Y PRIVACIDAD --}}
    @if (!empty($seo['safety']))
        <section class="bg-gradient-to-br from-slate-950/90 via-purple-950/30 to-slate-950/90 backdrop-blur-2xl rounded-[2.5rem] p-8 md:p-12 border border-purple-500/20 shadow-2xl relative overflow-hidden">
            <div class="flex flex-col md:flex-row items-start gap-6">
                <div class="w-16 h-16 rounded-2xl bg-purple-500/20 border border-purple-400/30 flex items-center justify-center text-3xl shrink-0 shadow-lg shadow-purple-500/20">
                    🛡️
                </div>
                <div class="space-y-4 flex-1">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/10 border border-purple-500/30 text-purple-300 text-xs font-black uppercase tracking-wider">
                        Tu tranquilidad es prioridad
                    </div>
                    <h2 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                        Seguridad y discreción garantizada
                    </h2>
                    <div class="space-y-3 text-slate-200 text-base leading-relaxed">
                        @foreach ($seo['safety'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 5. PREGUNTAS FRECUENTES (FAQS - ACCORDION MODULAR Y ALTO CONTRASTE) --}}
    @if (!empty($seo['faqs']))
        <section class="space-y-8" x-data="{ activeFaq: 0 }">
            <div class="text-center md:text-left">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-pink-500/10 border border-pink-500/30 text-pink-300 text-xs font-black uppercase tracking-wider mb-2">
                    💡 Dudas Frecuentes
                </span>
                <h2 class="text-2xl md:text-4xl font-black text-white tracking-tight">
                    Preguntas frecuentes sobre {{ $roleLabel }} en {{ $country->name }}
                </h2>
                <p class="text-slate-400 text-sm md:text-base mt-2">
                    Respuestas claras sobre registro, privacidad y funcionamiento para que comiences con total confianza.
                </p>
            </div>

            <div class="space-y-4">
                @foreach ($seo['faqs'] as $index => $faq)
                    <div class="rounded-3xl transition-all duration-300 border overflow-hidden shadow-xl"
                         :class="activeFaq === {{ $index }}
                            ? 'bg-slate-900 border-pink-500/50 shadow-pink-500/10'
                            : 'bg-slate-950/85 border-white/10 hover:border-white/20 hover:bg-slate-900/70'">

                        {{-- Botón de la Pregunta --}}
                        <button type="button"
                                @click="activeFaq = activeFaq === {{ $index }} ? null : {{ $index }}"
                                class="w-full p-6 text-left flex items-center justify-between gap-4 transition-colors cursor-pointer select-none">
                            <div class="flex items-center gap-4 min-w-0">
                                <span class="w-9 h-9 rounded-2xl flex items-center justify-center font-black text-xs transition-colors shrink-0 shadow-inner"
                                      :class="activeFaq === {{ $index }} ? 'bg-pink-500 text-white shadow-pink-500/40' : 'bg-white/10 text-pink-300'">
                                    {{ sprintf('%02d', $index + 1) }}
                                </span>
                                <h3 class="text-base md:text-lg font-bold text-white tracking-tight">
                                    {{ $faq['question'] }}
                                </h3>
                            </div>

                            <span class="w-9 h-9 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-white/70 transition-transform duration-300 shrink-0"
                                  :class="activeFaq === {{ $index }} ? 'rotate-180 bg-pink-500/20 text-pink-400 border-pink-500/40' : ''">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </button>

                        {{-- Respuesta con Alto Contraste --}}
                        <div x-show="activeFaq === {{ $index }}"
                             x-cloak
                             x-collapse
                             class="px-6 pb-6 pt-1 border-t border-white/5">
                            <div class="pl-13 md:pl-13 text-slate-200 text-sm md:text-base leading-relaxed bg-black/20 p-5 rounded-2xl border border-white/5">
                                {{ $faq['answer'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

</div>

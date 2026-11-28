@extends('layouts.app')

@section('page-title', 'Editar Perfil')

@section('content')
    <div class="mb-8">
        <h1 class="text-4xl font-black bg-gradient-to-r from-purple-600 to-indigo-800 bg-clip-text text-transparent mb-3 uppercase tracking-tighter"
           >
            Editar Perfil Profesional
        </h1>
        <p class="text-gray-600 text-lg">Destaca tu experiencia y estilo de vida ejecutivo</p>
    </div>

    <form action="{{ route('profile.update') }}" method="POST" x-data="profileForm()">
        @csrf
        @method('PUT')

        {{-- Perfil Privado (HIGHLIGHT) --}}
        <div
            class="bg-gradient-to-r from-slate-900 to-indigo-900 rounded-3xl shadow-2xl p-8 mb-8 border-2 border-indigo-400/30 overflow-hidden relative">
            <div class="absolute top-0 right-0 p-4 opacity-10">
                <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>

            <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-4">
                        <span
                            class="px-3 py-1 bg-indigo-500 text-white text-[10px] font-black uppercase tracking-widest rounded-full">Exclusivo</span>
                        <h2 class="text-3xl font-montserrat font-bold text-white">Perfil Privado</h2>
                    </div>
                    <p class="text-indigo-100 text-lg leading-relaxed mb-6">
                        @if ($hasPrivateProfilePlan)
                            Tu perfil está actualmente en modo privado. Solo tú y tus matches pueden verlo. Máxima
                            discreción activada.
                        @else
                            ¿Buscas discreción total? Con el Perfil Privado solo aparecerás para quienes tú decidas y para
                            tus matches. Evita que conocidos te encuentren.
                        @endif
                    </p>

                    @if ($hasPrivateProfilePlan)
                        <div class="flex items-center gap-4">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_private" value="1"
                                    {{ $user->profileDetail->is_private ? 'checked' : '' }} class="sr-only peer">
                                <div
                                    class="w-14 h-7 bg-white/20 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-500">
                                </div>
                                <span class="ml-3 text-sm font-bold text-white uppercase tracking-widest">
                                    {{ $user->profileDetail->is_private ? 'Activado' : 'Desactivado' }}
                                </span>
                            </label>
                            <p class="text-xs text-indigo-300">Puedes desconectar y reconectar cuando quieras.</p>
                        </div>
                    @else
                        @if ($privateProfilePlan)
                            <a href="{{ route('subscription.checkout', ['plan' => $privateProfilePlan->id]) }}"
                                class="inline-flex items-center gap-3 px-8 py-4 bg-white text-indigo-900 rounded-2xl font-black transition-all hover:scale-105 hover:bg-gray-100 shadow-xl"
                                onclick="event.preventDefault(); window.location.href = event.target.closest('a').href;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                Activar Privacidad por $5.000 CLP
                            </a>
                        @else
                            <p class="text-white text-sm">Plan no disponible actualmente.</p>
                        @endif
                    @endif
                </div>
                <div
                    class="w-32 h-32 md:w-40 md:h-40 rounded-3xl bg-white/5 border border-white/10 flex items-center justify-center text-6xl shadow-inner text-white/20">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Información Profesional --}}
        <div class="bg-white rounded-3xl shadow-lg p-8 mb-6 border border-gray-100">
            <div class="flex items-center gap-3 mb-8">
                <div
                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-500 to-purple-700 flex items-center justify-center text-white text-xl shadow-lg">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-montserrat font-bold !text-gray-900">Perfil Profesional</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Ocupación --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Ocupación *</label>
                    <input type="text" name="occupation"
                        value="{{ old('occupation', $user->profileDetail->occupation) }}"
                        placeholder="Ej: CEO, Empresario, Inversionista"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-purple-50 to-purple-100/50 border-2 border-purple-200 rounded-xl 
                                  focus:outline-none focus:ring-4 focus:ring-purple-200 focus:border-purple-400 
                                  transition-all duration-200 font-medium !text-gray-900 placeholder-gray-500">
                    @error('occupation')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Industria --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Industria</label>
                    <select name="industry"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-indigo-50 to-indigo-100/50 border-2 border-indigo-200 rounded-xl 
                                   focus:outline-none focus:ring-4 focus:ring-indigo-200 focus:border-indigo-400 
                                   transition-all duration-200 font-medium !text-gray-900">
                        <option value="">Seleccionar...</option>
                        @foreach ($industries as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('industry', $user->profileDetail->industry) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tamaño de empresa --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Tamaño de
                        Empresa</label>
                    <select name="company_size"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-blue-50 to-blue-100/50 border-2 border-blue-200 rounded-xl 
                                   focus:outline-none focus:ring-4 focus:ring-blue-200 focus:border-blue-400 
                                   transition-all duration-200 font-medium !text-gray-900">
                        <option value="">Seleccionar...</option>
                        @foreach ($companySizes as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('company_size', $user->profileDetail->company_size) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Educación --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Educación</label>
                    <select name="education"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-cyan-50 to-cyan-100/50 border-2 border-cyan-200 rounded-xl 
                                   focus:outline-none focus:ring-4 focus:ring-cyan-200 focus:border-cyan-400 
                                   transition-all duration-200 font-medium !text-gray-900">
                        <option value="">Seleccionar...</option>
                        @foreach ($educationLevels as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('education', $user->profileDetail->education) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- Estilo de Vida y Finanzas --}}
        <div class="bg-white rounded-3xl shadow-lg p-8 mb-6 border border-gray-100">
            <div class="flex items-center gap-3 mb-8">
                <div
                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-white text-xl shadow-lg">
                    💰
                </div>
                <h2 class="text-2xl font-montserrat font-bold !text-gray-900">Estilo de Vida</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Ingresos --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Rango de
                        Ingresos</label>
                    <select name="income_range"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-green-50 to-green-100/50 border-2 border-green-200 rounded-xl 
                                   focus:outline-none focus:ring-4 focus:ring-green-200 focus:border-green-400 
                                   transition-all duration-200 font-medium !text-gray-900">
                        <option value="">Seleccionar...</option>
                        @foreach ($incomeRanges as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('income_range', $user->profileDetail->income_range) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Frecuencia de viajes --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Frecuencia de
                        Viajes</label>
                    <select name="travel_frequency"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-sky-50 to-sky-100/50 border-2 border-sky-200 rounded-xl 
                                   focus:outline-none focus:ring-4 focus:ring-sky-200 focus:border-sky-400 
                                   transition-all duration-200 font-medium !text-gray-900">
                        <option value="">Seleccionar...</option>
                        @foreach ($travelFrequencies as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('travel_frequency', $user->profileDetail->travel_frequency) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Ciudad --}}
                <div x-data="{
                    selectedCountryId: '{{ $user->country_id ?? '' }}',
                    cities: [],
                    loadingCities: false,
                    selectedCityId: '{{ old('city_id', $user->city_id ? $user->city_id : ($user->city ? 'other' : '')) }}',
                    otherCity: '{{ old('city', $user->city ?? '') }}',
                    async init() {
                        if (this.selectedCountryId) await this.loadCities(this.selectedCountryId);
                    },
                    async loadCities(countryId) {
                        if (!countryId) { this.cities = []; return; }
                        this.loadingCities = true;
                        try {
                            const res = await fetch(`/api/countries/${countryId}/cities`);
                            this.cities = await res.json();
                        } catch(e) { this.cities = []; }
                        this.loadingCities = false;
                    }
                }">
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Ciudad</label>
                    <input type="hidden" name="city_id" :value="selectedCityId === 'other' ? '' : selectedCityId">
                    <select x-model="selectedCityId"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-teal-50 to-teal-100/50 border-2 border-teal-200 rounded-xl 
                                  focus:outline-none focus:ring-4 focus:ring-teal-200 focus:border-teal-400 
                                  transition-all duration-200 font-medium !text-gray-900"
                        :disabled="loadingCities">
                        <option value="" x-text="loadingCities ? 'Cargando...' : 'Selecciona tu ciudad (opcional)'"></option>
                        <template x-for="city in cities" :key="city.id">
                            <option :value="city.id" x-text="city.name" :selected="city.id == selectedCityId"></option>
                        </template>
                        <option value="other">✏️ Otra ciudad</option>
                    </select>
                    <div x-show="selectedCityId === 'other'" x-transition class="mt-2">
                        <input type="text" name="city" x-model="otherCity" maxlength="100"
                            placeholder="Escribe tu ciudad..."
                            class="w-full px-5 py-3 bg-white border-2 border-teal-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-teal-200 focus:border-teal-400 transition-all duration-200 font-medium text-gray-900 text-sm">
                    </div>
                    @error('city_id')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Disponibilidad --}}
                <div>
                    <label
                        class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Disponibilidad</label>
                    <select name="availability"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-violet-50 to-violet-100/50 border-2 border-violet-200 rounded-xl 
                                   focus:outline-none focus:ring-4 focus:ring-violet-200 focus:border-violet-400 
                                   transition-all duration-200 font-medium !text-gray-900">
                        <option value="">Seleccionar...</option>
                        @foreach ($availabilityOptions as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('availability', $user->profileDetail->availability) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- Información Personal --}}
        <div class="bg-white rounded-3xl shadow-lg p-8 mb-6 border border-gray-100">
            <div class="flex items-center gap-3 mb-8">
                <div
                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-xl shadow-lg">
                    👤
                </div>
                <h2 class="text-2xl font-montserrat font-bold !text-gray-900">Información Personal</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Fecha de Nacimiento --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">
                        Fecha de Nacimiento
                        <span class="text-xs font-normal text-gray-500 normal-case">({{ $user->age }} años)</span>
                    </label>
                    <input type="date" name="birth_date"
                        value="{{ old('birth_date', $user->birth_date ? $user->birth_date->format('Y-m-d') : '') }}"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-amber-50 to-amber-100/50 border-2 border-amber-200 rounded-xl 
                      focus:outline-none focus:ring-4 focus:ring-amber-200 focus:border-amber-400 
                      transition-all duration-200 font-medium !text-gray-900">
                </div>



                {{-- Altura --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Altura (cm)</label>
                    <input type="number" name="height" value="{{ old('height', $user->profileDetail->height) }}"
                        min="100" max="250" placeholder="Ej: 180"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-indigo-50 to-indigo-100/50 border-2 border-indigo-200 rounded-xl 
                                  focus:outline-none focus:ring-4 focus:ring-indigo-200 focus:border-indigo-400 
                                  transition-all duration-200 font-medium !text-gray-900 placeholder-gray-500">
                </div>

                {{-- Tipo de cuerpo --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Tipo de
                        cuerpo</label>
                    <select name="body_type"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-purple-50 to-purple-100/50 border-2 border-purple-200 rounded-xl 
                                   focus:outline-none focus:ring-4 focus:ring-purple-200 focus:border-purple-400 
                                   transition-all duration-200 font-medium !text-gray-900">
                        <option value="">Seleccionar...</option>
                        @foreach ($bodyTypes as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('body_type', $user->profileDetail->body_type) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Estado civil --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Estado civil</label>
                    <select name="relationship_status"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-rose-50 to-rose-100/50 border-2 border-rose-200 rounded-xl 
                                   focus:outline-none focus:ring-4 focus:ring-rose-200 focus:border-rose-400 
                                   transition-all duration-200 font-medium !text-gray-900">
                        <option value="">Seleccionar...</option>
                        @foreach ($relationshipStatuses as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('relationship_status', $user->profileDetail->relationship_status) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Hijos --}}
                <div>
                    <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">Hijos</label>
                    <select name="children"
                        class="w-full px-5 py-3.5 bg-gradient-to-r from-pink-50 to-pink-100/50 border-2 border-pink-200 rounded-xl 
                                   focus:outline-none focus:ring-4 focus:ring-pink-200 focus:border-pink-400 
                                   transition-all duration-200 font-medium !text-gray-900">
                        <option value="">Seleccionar...</option>
                        @foreach ($childrenOptions as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('children', $user->profileDetail->children) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            {{-- Bio --}}
            <div class="mt-8">
                <label class="block text-gray-700 font-bold mb-3 text-sm uppercase tracking-wide">
                    Biografía
                    <span class="text-xs font-normal text-gray-500 normal-case">(Presenta tu historia)</span>
                </label>
                <textarea name="bio" rows="5" maxlength="1000"
                    class="w-full px-5 py-4 bg-gradient-to-br from-violet-50 to-violet-100/50 border-2 border-violet-200 rounded-2xl 
                                 focus:outline-none focus:ring-4 focus:ring-violet-200 focus:border-violet-400 
                                 transition-all duration-200 font-medium !text-gray-900 placeholder-gray-500 resize-none"
                    placeholder="Cuéntale al mundo sobre tu trayectoria, logros y personalidad..." x-model="bio">{{ old('bio', $user->bio) }}</textarea>
                <div class="flex justify-between items-center mt-2">
                    <p class="text-gray-500 text-sm font-medium" x-text="`${bio.length}/1000 caracteres`"></p>
                    <div class="flex gap-1">
                        <div :class="bio.length > 0 ? 'bg-violet-500' : 'bg-gray-300'"
                            class="w-2 h-2 rounded-full transition-colors"></div>
                        <div :class="bio.length > 250 ? 'bg-violet-500' : 'bg-gray-300'"
                            class="w-2 h-2 rounded-full transition-colors"></div>
                        <div :class="bio.length > 500 ? 'bg-violet-500' : 'bg-gray-300'"
                            class="w-2 h-2 rounded-full transition-colors"></div>
                        <div :class="bio.length > 750 ? 'bg-violet-500' : 'bg-gray-300'"
                            class="w-2 h-2 rounded-full transition-colors"></div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Qué puedo ofrecer --}}
        <div
            class="bg-gradient-to-br from-amber-50 to-amber-100/50 rounded-3xl shadow-lg p-8 mb-6 border-2 border-amber-200/50">
            <div class="flex items-center gap-3 mb-6">
                <div
                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500 to-amber-700 flex items-center justify-center text-white text-xl shadow-lg">
                    🎁
                </div>
                <div>
                    <h2 class="text-2xl font-montserrat font-bold !text-gray-900">Qué Puedo Ofrecer</h2>
                    <p class="text-sm text-gray-600">Tu propuesta de valor</p>
                </div>
            </div>

            <textarea name="what_i_offer" rows="5" maxlength="1000"
                class="w-full px-5 py-4 bg-white border-2 border-amber-300 rounded-2xl 
                             focus:outline-none focus:ring-4 focus:ring-amber-200 focus:border-amber-500 
                             transition-all duration-200 font-medium !text-gray-900 placeholder-gray-500 resize-none"
                placeholder="Experiencias, mentoría, apoyo financiero, viajes, networking..." x-model="whatIOffer">{{ old('what_i_offer', $user->profileDetail->what_i_offer) }}</textarea>
            <p class="text-gray-600 text-sm mt-2 font-medium" x-text="`${whatIOffer.length}/1000 caracteres`"></p>
        </div>

        {{-- Áreas de Mentoría --}}
        <div class="bg-white rounded-3xl shadow-lg p-8 mb-6 border border-gray-100">
            <div class="flex items-center gap-3 mb-6">
                <div
                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center text-white text-xl shadow-lg">
                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14l-5-4.87 6.91-1.01L12 2z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-montserrat font-bold !text-gray-900">Áreas de Mentoría</h2>
                    <p class="text-sm text-gray-500">En qué puedes asesorar</p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @foreach ($mentorshipAreasOptions as $key => $label)
                    <label
                        class="relative flex items-center gap-3 px-4 py-3 border-2 rounded-xl cursor-pointer transition-all duration-200 hover:scale-105"
                        :class="mentorshipAreas.includes('{{ $key }}') ?
                            'bg-gradient-to-r from-indigo-100 to-indigo-200 border-indigo-400 shadow-lg' :
                            'bg-gray-50 border-gray-200 hover:border-gray-300'">
                        <input type="checkbox" name="mentorship_areas[]" value="{{ $key }}"
                            {{ in_array($key, old('mentorship_areas', $user->profileDetail->mentorship_areas ?? [])) ? 'checked' : '' }}
                            x-model="mentorshipAreas"
                            class="w-5 h-5 rounded-lg border-2 text-indigo-600 focus:ring-4 focus:ring-indigo-200">
                        <span class="text-sm font-bold !text-gray-900">{{ $label }}</span>
                        <svg x-show="mentorshipAreas.includes('{{ $key }}')"
                            class="absolute -top-2 -right-2 w-6 h-6 text-green-500 bg-white rounded-full shadow-lg"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Intereses --}}
        <div class="bg-white rounded-3xl shadow-lg p-8 mb-6 border border-gray-100">
            <div class="flex items-center gap-3 mb-6">
                <div
                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center text-white text-xl shadow-lg">
                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-montserrat font-bold !text-gray-900">Mis Intereses</h2>
                    <p class="text-sm text-gray-500">Hobbies y pasiones</p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @foreach ($interestsOptions as $key => $label)
                    <label
                        class="relative flex items-center gap-3 px-4 py-3 border-2 rounded-xl cursor-pointer transition-all duration-200 hover:scale-105"
                        :class="interests.includes('{{ $key }}') ?
                            'bg-gradient-to-r from-purple-100 to-purple-200 border-purple-400 shadow-lg' :
                            'bg-gray-50 border-gray-200 hover:border-gray-300'">
                        <input type="checkbox" name="interests[]" value="{{ $key }}"
                            {{ in_array($key, old('interests', $user->profileDetail->interests ?? [])) ? 'checked' : '' }}
                            x-model="interests"
                            class="w-5 h-5 rounded-lg border-2 text-purple-600 focus:ring-4 focus:ring-purple-200">
                        <span class="text-sm font-bold !text-gray-900">{{ $label }}</span>
                        <svg x-show="interests.includes('{{ $key }}')"
                            class="absolute -top-2 -right-2 w-6 h-6 text-green-500 bg-white rounded-full shadow-lg"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Qué busco --}}
        <div
            class="bg-gradient-to-br from-purple-50 to-purple-100/50 rounded-3xl shadow-lg p-8 mb-6 border-2 border-purple-200/50">
            <div class="flex items-center gap-3 mb-6">
                <div
                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-600 to-purple-800 flex items-center justify-center text-white text-xl shadow-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-montserrat font-bold !text-gray-900">Qué Busco</h2>
                    <p class="text-sm text-gray-600">Tu relación ideal</p>
                </div>
            </div>

            <textarea name="looking_for" rows="4" maxlength="500"
                class="w-full px-5 py-4 bg-white border-2 border-purple-300 rounded-2xl 
                             focus:outline-none focus:ring-4 focus:ring-purple-200 focus:border-purple-500 
                             transition-all duration-200 font-medium !text-gray-900 placeholder-gray-500 resize-none"
                placeholder="Describe el tipo de Sugar Baby que buscas, cualidades, expectativas..." x-model="lookingFor">{{ old('looking_for', $user->profileDetail->looking_for ?? '') }}</textarea>
            <p class="text-gray-600 text-sm mt-2 font-medium" x-text="`${lookingFor.length}/500 caracteres`"></p>
        </div>


        {{-- Botones --}}
        <div class="flex items-center justify-between gap-4 sticky bottom-4">
            <a href="{{ route('profile.show') }}"
                class="px-8 py-4 bg-gray-100 hover:bg-gray-200 border-2 border-gray-300 rounded-2xl text-gray-700 font-bold transition-all duration-300 hover:scale-105 shadow-lg">
                ← Cancelar
            </a>
            <button type="submit"
                class="px-10 py-4 bg-gradient-to-r from-purple-600 to-indigo-700 hover:from-purple-700 hover:to-indigo-800 
                           rounded-2xl text-white font-black uppercase tracking-widest text-xs transition-all duration-300 shadow-2xl hover:scale-105 border-2 border-purple-400/30 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                Guardar Cambios
            </button>
        </div>

    </form>

    {{-- Seguridad (formulario separado) --}}
    @include('profile.partials.premium-password-form')
    @include('profile.partials.delete-account')

    @push('scripts')
        <script>
            function profileForm() {
                return {
                    bio: '{{ old('bio', $user->bio ?? '') }}',
                    whatIOffer: '{{ old('what_i_offer', $user->profileDetail->what_i_offer ?? '') }}',
                    lookingFor: '{{ old('looking_for', $user->profileDetail->looking_for ?? '') }}',
                    interests: @json(old('interests', $user->profileDetail->interests ?? [])),
                    mentorshipAreas: @json(old('mentorship_areas', $user->profileDetail->mentorship_areas ?? []))
                }
            }
        </script>
    @endpush
@endsection

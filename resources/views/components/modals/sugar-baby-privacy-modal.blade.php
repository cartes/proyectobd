<div x-data="{
    open: false,
    init() {
        const dismissed = localStorage.getItem('bigdad_sb_privacy_dismissed_{{ Auth::id() }}');
        if (!dismissed) {
            setTimeout(() => { this.open = true; }, 700);
        }
    },
    dismissPermanently() {
        localStorage.setItem('bigdad_sb_privacy_dismissed_{{ Auth::id() }}', 'true');
        this.open = false;
    },
    goToPrivacy() {
        window.location.href = '{{ route('profile.edit') }}#privacidad';
    },
    close() {
        this.open = false;
    }
}"
x-show="open"
x-cloak
class="fixed inset-0 z-50 overflow-y-auto"
aria-labelledby="modal-title"
role="dialog"
aria-modal="true">

    <!-- Backdrop con desenfoque suave -->
    <div x-show="open"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/75 backdrop-blur-md transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             @click.away="close()"
             class="relative transform overflow-hidden rounded-[2.5rem] bg-gradient-to-b from-gray-900 via-gray-900 to-black p-8 text-left shadow-2xl border border-white/10 sm:my-8 sm:w-full sm:max-w-lg transition-all">

            <!-- Glow decorativo de fondo -->
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-pink-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Botón Cerrar (X) -->
            <button @click="close()" type="button" aria-label="Cerrar" class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors p-2 rounded-full hover:bg-white/10">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <!-- Ícono y Cabecera -->
            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-pink-500 to-rose-600 flex items-center justify-center text-3xl shadow-lg shadow-pink-500/30 flex-shrink-0">
                    🔒
                </div>
                <div>
                    <span class="px-3 py-1 bg-pink-500/20 text-pink-400 text-[10px] font-black uppercase tracking-widest rounded-full border border-pink-500/30">Privacidad & Discreción</span>
                    <h3 class="text-2xl font-black text-white mt-1">¿Sabías que puedes hacer tu perfil privado?</h3>
                </div>
            </div>

            <!-- Cuerpo del mensaje -->
            <div class="space-y-3 text-white/80 text-sm leading-relaxed mb-8">
                <p>
                    Actualmente tu perfil es <strong class="text-pink-400 font-bold">público</strong> y puede ser visto en los listados de Sugar Babies de tu país.
                </p>
                <p>
                    Si prefieres total reserva y que <strong>solo los Sugar Daddies con los que hagas match puedan verte</strong>, puedes activar el <strong>Modo Privado</strong> en cualquier momento desde tu configuración.
                </p>
            </div>

            <!-- Acciones -->
            <div class="flex flex-col sm:flex-row gap-3">
                <button @click="goToPrivacy()"
                        type="button"
                        class="flex-1 py-3.5 px-6 rounded-2xl text-white font-black text-xs uppercase tracking-wider text-center transition-all duration-200 transform hover:scale-[1.02] active:scale-95 shadow-lg shadow-pink-500/25 border border-white/20 flex items-center justify-center gap-2"
                        style="background: var(--theme-gradient);">
                    <span>🔒 Ir a configuración</span>
                </button>

                <button @click="dismissPermanently()"
                        type="button"
                        class="py-3.5 px-6 rounded-2xl bg-white/10 hover:bg-white/20 text-white/80 hover:text-white font-bold text-xs uppercase tracking-wider text-center transition-colors border border-white/10">
                    No mostrar más
                </button>
            </div>
        </div>
    </div>
</div>

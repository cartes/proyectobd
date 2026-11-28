<div id="eliminar-cuenta" class="bg-white rounded-3xl shadow-lg p-8 mb-24 border border-red-200">
    <h2 class="text-2xl font-montserrat font-bold text-gray-900 mb-2">Eliminar mi cuenta</h2>
    <p class="text-gray-600 text-sm mb-6">
        Se borrarán de forma permanente tu perfil, fotos, mensajes y matches, y se cancelará tu suscripción activa.
        Conservamos los registros de pagos y de moderación que debamos mantener. Esta acción no se puede deshacer.
    </p>

    <form method="post" action="{{ route('account.destroy') }}" class="flex flex-col sm:flex-row gap-4 sm:items-start">
        @csrf
        @method('delete')
        <div class="flex-1">
            <label for="delete_password" class="sr-only">Contraseña actual</label>
            <input type="password" name="delete_password" id="delete_password" required autocomplete="current-password"
                placeholder="Confirma tu contraseña"
                class="w-full px-5 py-3.5 bg-gray-50 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-red-100 focus:border-red-400 text-gray-900">
            <x-input-error :messages="$errors->accountDeletion->get('delete_password')" class="mt-2" />
        </div>
        <button type="submit"
            class="px-8 py-4 bg-red-600 hover:bg-red-700 text-white rounded-xl font-black uppercase tracking-widest text-xs">
            Eliminar cuenta
        </button>
    </form>
</div>

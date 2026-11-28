{{-- Visibilidad pública: gratuita para todas las Sugar Babies, independiente del Perfil Privado --}}
<div class="bg-white rounded-3xl shadow-lg p-8 mb-6 border border-gray-100">
    <h2 class="text-2xl font-montserrat font-bold text-gray-900 mb-2">Páginas públicas</h2>
    <input type="hidden" name="show_on_public_pages" value="0">
    <label class="flex items-start gap-3 cursor-pointer">
        <input type="checkbox" name="show_on_public_pages" value="1"
            @checked(old('show_on_public_pages', $user->show_on_public_pages))
            class="mt-1 rounded border-gray-300 text-pink-600 focus:ring-pink-500">
        <span class="text-gray-700 text-sm">
            Mostrar mi foto principal, nombre, edad, ciudad e intereses en las páginas públicas de BigDad, visibles sin
            iniciar sesión y en buscadores como Google. Puedes desactivarlo gratis cuando quieras y luego presionar
            "Guardar Cambios". Los buscadores pueden tardar en actualizar sus resultados.
        </span>
    </label>
</div>

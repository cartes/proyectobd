{{-- Identificación del responsable: se completa con las variables LEGAL_* --}}
<div class="bg-white/5 border border-white/10 rounded-2xl p-6 mt-4 text-gray-300">
    <p class="text-white font-bold mb-2">{{ config('legal.company_name') ?: 'BigDad' }}</p>
    @if (config('legal.company_tax_id'))
        <p>RUT: {{ config('legal.company_tax_id') }}</p>
    @endif
    @if (config('legal.company_address'))
        <p>Domicilio: {{ config('legal.company_address') }}</p>
    @endif
    <p>Privacidad y asuntos legales: <a href="mailto:{{ config('legal.privacy_email') }}" class="underline">{{ config('legal.privacy_email') }}</a></p>
    <p>Soporte: <a href="mailto:{{ config('legal.support_email') }}" class="underline">{{ config('legal.support_email') }}</a></p>
</div>

<?php

return [
    // Cambiar version y fecha cada vez que se modifiquen los Términos o la Política de Privacidad
    'version' => '2026-11-28',
    'updated_at' => '28/11/2026',

    // Identificación del responsable del tratamiento (definir en las variables de entorno de Railway)
    'company_name' => env('LEGAL_COMPANY_NAME'),
    'company_tax_id' => env('LEGAL_COMPANY_TAX_ID'),
    'company_address' => env('LEGAL_COMPANY_ADDRESS'),

    'privacy_email' => env('LEGAL_PRIVACY_EMAIL', 'legal@big-dad.com'),
    'support_email' => env('LEGAL_SUPPORT_EMAIL', 'soporte@big-dad.com'),
];

<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// SECURITY: /checkout deshabilitado. Aceptaba `amount` desde el cliente (manipulable) y
// ningún flujo de la app lo usa. Reactivar solo si el monto se resuelve en el servidor
// a partir de un producto/plan.
// Route::post('/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');

Route::middleware(['auth', 'admin', 'rate_limit'])->group(function () {
    Route::post('/refund', [PaymentController::class, 'refund'])
        ->name('payment.refund');
});

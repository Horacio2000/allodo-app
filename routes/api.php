<?php

use App\Http\Controllers\Webhooks\MobileMoneyWebhookController;
use App\Http\Controllers\Webhooks\WhatsAppWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes API
|--------------------------------------------------------------------------
|
| Toutes ces routes commencent par /api (ajouté automatiquement par Laravel).
| Elles ne servent PAS aux écrans d'Alodo (ceux-là sont dans routes/web.php) :
| elles reçoivent les appels de services externes (webhooks).
|
| Un webhook, c'est un service externe (FedaPay, Meta...) qui appelle notre
| serveur pour nous prévenir d'un événement, par exemple « le paiement X a réussi ».
|
*/

Route::prefix('webhooks')->name('webhooks.')->group(function () {

    // Mobile Money (V2, specs section 5) : FedaPay ou KkiaPay nous notifie
    // le résultat d'un paiement. {provider} = nom de l'agrégateur.
    Route::post('mobile-money/{provider}', MobileMoneyWebhookController::class)
        ->whereIn('provider', ['fedapay', 'kkiapay'])
        ->name('mobile-money');

    // WhatsApp Business (V3, specs section 8) : Meta vérifie l'adresse (GET)
    // puis nous envoie les événements (POST). Au MVP, on utilise des liens wa.me.
    Route::get('whatsapp', [WhatsAppWebhookController::class, 'verify'])->name('whatsapp.verify');
    Route::post('whatsapp', [WhatsAppWebhookController::class, 'handle'])->name('whatsapp.handle');

});

<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Reçoit les notifications de paiement Mobile Money (V2).
 *
 * Pas encore actif : renvoie 501 (« pas encore implémenté »).
 *
 * À faire en V2 (specs, section 5), dans cet ordre :
 * 1. vérifier la signature du webhook (sinon n'importe qui pourrait l'appeler) ;
 * 2. interroger l'API de l'agrégateur pour confirmer le statut ;
 * 3. ignorer une référence déjà traitée (idempotence) ;
 * 4. dans une seule transaction : payment_intent « reussi » + opération « cotisation ».
 *
 * Le contrôleur reste court : le travail sera fait par un service
 * qui utilise l'interface App\Services\Payments\PaymentGateway.
 */
class MobileMoneyWebhookController extends Controller
{
    public function __invoke(Request $request, string $provider): JsonResponse
    {
        return response()->json([
            'message' => "Webhook Mobile Money ($provider) pas encore disponible (prévu en V2).",
        ], 501);
    }
}

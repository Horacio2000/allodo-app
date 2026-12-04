<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Webhook de l'API WhatsApp Business (V3).
 *
 * Pas encore actif : renvoie 501 (« pas encore implémenté »).
 * Au MVP, Alodo n'appelle pas l'API WhatsApp : il prépare des liens
 * https://wa.me/229... et c'est le téléphone du trésorier qui envoie (specs, section 8).
 */
class WhatsAppWebhookController extends Controller
{
    /** Meta appelle cette adresse en GET pour vérifier qu'elle nous appartient. */
    public function verify(Request $request): JsonResponse
    {
        return $this->notYetAvailable();
    }

    /** Meta envoie ici les événements (message reçu, message lu...). */
    public function handle(Request $request): JsonResponse
    {
        return $this->notYetAvailable();
    }

    private function notYetAvailable(): JsonResponse
    {
        return response()->json([
            'message' => 'Webhook WhatsApp pas encore disponible (prévu en V3).',
        ], 501);
    }
}

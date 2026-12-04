<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Les routes de webhooks existent mais ne font encore rien (réponse 501).
 */
class WebhookRoutesTest extends TestCase
{
    public function test_webhook_mobile_money_pas_encore_disponible(): void
    {
        $this->postJson('/api/webhooks/mobile-money/fedapay')->assertStatus(501);
        $this->postJson('/api/webhooks/mobile-money/kkiapay')->assertStatus(501);
    }

    public function test_agregateur_inconnu_renvoie_404(): void
    {
        $this->postJson('/api/webhooks/mobile-money/inconnu')->assertNotFound();
    }

    public function test_webhook_whatsapp_pas_encore_disponible(): void
    {
        $this->getJson('/api/webhooks/whatsapp')->assertStatus(501);
        $this->postJson('/api/webhooks/whatsapp')->assertStatus(501);
    }
}

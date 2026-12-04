<?php

namespace Tests\Feature;

use App\Support\Fcfa;
use Tests\TestCase;

/**
 * Vérifie la configuration de base d'Alodo (langue, fuseau, monnaie).
 * Lancer les tests : php artisan test
 */
class ConfigurationTest extends TestCase
{
    public function test_application_en_francais_a_porto_novo(): void
    {
        $this->assertSame('fr', config('app.locale'));
        $this->assertSame('Africa/Porto-Novo', config('app.timezone'));
        $this->assertSame('Africa/Porto-Novo', now()->timezoneName);
    }

    public function test_formatage_des_montants_en_fcfa(): void
    {
        $this->assertSame('60 000 FCFA', Fcfa::format(60000));
        $this->assertSame('500 FCFA', Fcfa::format(500));
        $this->assertSame('1 250 000 FCFA', Fcfa::format(1250000));
    }
}

<?php

namespace Tests\Unit;

use App\Services\Commission\CommissionCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * Tests du calcul de commission (specs, section 4.4).
 * Exemple des specs : 12 mains × 5 000 FCFA = 60 000 FCFA, commission 5 %.
 */
class CommissionCalculatorTest extends TestCase
{
    private CommissionCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new CommissionCalculator;
    }

    public function test_exemple_des_specs_pourcentage_paye_par_le_beneficiaire(): void
    {
        $result = $this->calculator->calculate(5000, 12, 'percent', 500, 'beneficiary');

        $this->assertSame(60000, $result->gross);
        $this->assertSame(3000, $result->commission);
        $this->assertSame(57000, $result->net);
        $this->assertSame(0, $result->supplementPerShare);
    }

    public function test_invariant_net_plus_commission_egale_cagnotte_brute(): void
    {
        foreach ([['fixed', 2500], ['percent', 333], ['share', 1]] as [$mode, $value]) {
            $result = $this->calculator->calculate(7000, 9, $mode, $value, 'beneficiary');

            $this->assertSame($result->gross, $result->net + $result->commission, "mode $mode");
        }
    }

    public function test_pourcentage_arrondi_a_l_entier_inferieur(): void
    {
        // 7 000 × 9 = 63 000 ; 3,33 % = 2 097,9 → 2 097
        $result = $this->calculator->calculate(7000, 9, 'percent', 333, 'beneficiary');

        $this->assertSame(2097, $result->commission);
    }

    public function test_une_part_vaut_le_montant_d_une_main(): void
    {
        $result = $this->calculator->calculate(5000, 12, 'share', 1, 'beneficiary');

        $this->assertSame(5000, $result->commission);
        $this->assertSame(55000, $result->net);
    }

    public function test_paye_par_les_membres_supplement_arrondi_au_dessus(): void
    {
        // 1 000 FCFA ÷ 12 mains = 83,33 → 84 FCFA par main
        $result = $this->calculator->calculate(5000, 12, 'fixed', 1000, 'members');

        $this->assertSame(84, $result->supplementPerShare);
        $this->assertSame(60000, $result->net); // le bénéficiaire reçoit toute la cagnotte
    }

    public function test_mode_inconnu_refuse(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->calculate(5000, 12, 'bonus', 1, 'beneficiary');
    }
}

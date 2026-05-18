<?php

namespace Tests\Unit;

use App\Services\FunctionPointCalculator;
use PHPUnit\Framework\TestCase;

class FunctionPointCalculatorTest extends TestCase
{
    /**
     * Worked example from the FP lecture (function-point-lecture-ar.md):
     *   ILF: 2 low, 1 avg, 0 high   -> 2*7 + 1*10 + 0   = 24
     *   EIF: 1 low, 0 avg, 0 high   -> 1*5             = 5
     *   EI : 3 low, 2 avg, 1 high   -> 9 + 8 + 6        = 23
     *   EO : 1 low, 2 avg, 0 high   -> 4 + 10           = 14
     *   EQ : 2 low, 1 avg, 0 high   -> 6 + 4            = 10
     *   UFP = 76
     *   TDI = 35  -> VAF = 1.00  -> FP = 76
     */
    public function test_lecture_worked_example(): void
    {
        $calc = new FunctionPointCalculator();

        $result = $calc->compute([
            'components' => [
                'ilf' => ['low' => 2, 'avg' => 1, 'high' => 0],
                'eif' => ['low' => 1, 'avg' => 0, 'high' => 0],
                'ei'  => ['low' => 3, 'avg' => 2, 'high' => 1],
                'eo'  => ['low' => 1, 'avg' => 2, 'high' => 0],
                'eq'  => ['low' => 2, 'avg' => 1, 'high' => 0],
            ],
            // TDI = 35 distributed across the 14 GSC.
            'gsc'      => [5, 5, 5, 5, 5, 5, 5, 0, 0, 0, 0, 0, 0, 0],
            'language' => 'Java',
        ]);

        $this->assertSame(76, $result['ufp']);
        $this->assertSame(35, $result['tdi']);
        $this->assertSame(1.0, $result['vaf']);
        $this->assertSame(76.0, $result['fp']);
        // Backfiring: 76 FP * 63 LOC/FP (Java) = 4788
        $this->assertSame(4788, $result['loc']);
    }

    public function test_per_type_breakdown_matches_lecture(): void
    {
        $calc = new FunctionPointCalculator();

        $b = $calc->compute([
            'components' => [
                'ilf' => ['low' => 2, 'avg' => 1, 'high' => 0],
                'eif' => ['low' => 1, 'avg' => 0, 'high' => 0],
                'ei'  => ['low' => 3, 'avg' => 2, 'high' => 1],
                'eo'  => ['low' => 1, 'avg' => 2, 'high' => 0],
                'eq'  => ['low' => 2, 'avg' => 1, 'high' => 0],
            ],
        ])['perTypeBreakdown'];

        $this->assertSame(24, $b['ilf']['subtotal']);
        $this->assertSame(5,  $b['eif']['subtotal']);
        $this->assertSame(23, $b['ei']['subtotal']);
        $this->assertSame(14, $b['eo']['subtotal']);
        $this->assertSame(10, $b['eq']['subtotal']);
    }

    public function test_vaf_extremes(): void
    {
        $calc = new FunctionPointCalculator();

        $zero = $calc->compute(['gsc' => array_fill(0, 14, 0)]);
        $this->assertSame(0.65, $zero['vaf']);

        $max  = $calc->compute(['gsc' => array_fill(0, 14, 5)]);
        $this->assertSame(70, $max['tdi']);
        $this->assertSame(1.35, $max['vaf']);
    }

    public function test_empty_inputs_zero_out(): void
    {
        $r = (new FunctionPointCalculator())->compute([]);
        $this->assertSame(0, $r['ufp']);
        $this->assertSame(0, $r['tdi']);
        $this->assertSame(0.65, $r['vaf']);
        $this->assertSame(0.0, $r['fp']);
    }
}

<?php

namespace Tests\Unit;

use App\Services\UseCasePointCalculator;
use PHPUnit\Framework\TestCase;

class UseCasePointCalculatorTest extends TestCase
{
    /**
     * Worked sales-system example from the UCP lecture (use-case-points-lecture-ar.md):
     *   Actors: 2 average + 5 complex   -> UAW  = 2*2 + 5*3 = 19
     *   Use cases: 25 simple            -> UUCW = 25*5 = 125
     *   UUCP = 144
     *
     *   TCF ratings  4,3,3,1,3,4,4,2,4,4,1,0,0  -> TFactor = 35   -> TCF = 0.95
     *   ECF ratings  3,3,4,3,3,4,0,0           -> EFactor = 22.5 -> ECF = 0.725
     *
     *   UCP    = 144 * 0.95 * 0.725 = 99.18
     *   Effort = UCP * 20 PF        = 1983.6
     */
    public function test_lecture_sales_example(): void
    {
        $calc = new UseCasePointCalculator();

        $r = $calc->compute([
            'actors'             => ['simple' => 0, 'average' => 2, 'complex' => 5],
            'usecases'           => ['simple' => 25, 'average' => 0, 'complex' => 0],
            'tcf'                => [4, 3, 3, 1, 3, 4, 4, 2, 4, 4, 1, 0, 0],
            'ecf'                => [3, 3, 4, 3, 3, 4, 0, 0],
            'productivity_factor' => 20,
        ]);

        $this->assertSame(19,    $r['uaw']);
        $this->assertSame(125,   $r['uucw']);
        $this->assertSame(144,   $r['uucp']);
        $this->assertEqualsWithDelta(35.0,   $r['tFactor'], 0.0001);
        $this->assertEqualsWithDelta(0.95,   $r['tcf'],     0.0001);
        $this->assertEqualsWithDelta(22.5,   $r['eFactor'], 0.0001);
        $this->assertEqualsWithDelta(0.725,  $r['ecf'],     0.0001);
        $this->assertEqualsWithDelta(99.18,  $r['ucp'],     0.01);
        $this->assertEqualsWithDelta(1983.6, $r['effortHours'], 0.1);
    }

    public function test_empty_inputs_zero_out(): void
    {
        $r = (new UseCasePointCalculator())->compute([]);
        $this->assertSame(0, $r['uaw']);
        $this->assertSame(0, $r['uucw']);
        $this->assertSame(0, $r['uucp']);
        $this->assertSame(0.6, $r['tcf']);
        $this->assertSame(1.4, $r['ecf']);
        $this->assertSame(0.0, $r['ucp']);
        $this->assertSame(0.0, $r['effortHours']);
    }

    public function test_negative_ecf_weights_increase_effort(): void
    {
        $calc = new UseCasePointCalculator();

        $baseline = $calc->compute([
            'actors'   => ['simple' => 0, 'average' => 0, 'complex' => 10],
            'usecases' => ['simple' => 10, 'average' => 0, 'complex' => 0],
        ]);

        // Crank up E7 (Part-Time Workers) — should reduce ECF? No — weight is -1,
        // so EFactor goes down, and ECF = 1.4 - 0.03 * EFactor goes UP -> effort goes UP.
        $heavyPartTime = $calc->compute([
            'actors'   => ['simple' => 0, 'average' => 0, 'complex' => 10],
            'usecases' => ['simple' => 10, 'average' => 0, 'complex' => 0],
            'ecf'      => [0, 0, 0, 0, 0, 0, 5, 0],
        ]);

        $this->assertGreaterThan($baseline['ucp'], $heavyPartTime['ucp']);
    }
}

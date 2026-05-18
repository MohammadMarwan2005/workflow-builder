<?php

namespace App\Services;

class EstimateService
{
    public const HOURS_PER_FP = 8.0;

    public function __construct(
        private FunctionPointCalculator $fp,
        private UseCasePointCalculator  $ucp,
    ) {}

    /**
     * Compute results for whichever method(s) are selected, plus per-method cost.
     */
    public function compute(array $inputs): array
    {
        $method = $inputs['method'] ?? 'both';
        $rate   = (float) ($inputs['cost']['hourly_rate'] ?? 0);
        $ccy    = (string) ($inputs['cost']['currency'] ?? 'JOD');

        $out = ['method' => $method, 'cost' => ['currency' => $ccy, 'hourly_rate' => $rate]];

        if (in_array($method, ['fp', 'both'], true)) {
            $out['fp'] = $this->fp->compute($inputs['fp'] ?? []);
            $effortFp = $out['fp']['fp'] * self::HOURS_PER_FP;
            $out['fp']['hoursPerFp']  = self::HOURS_PER_FP;
            $out['fp']['effortHours'] = round($effortFp, 2);
            $out['cost']['fp']        = round($effortFp * $rate, 2);
        }

        if (in_array($method, ['ucp', 'both'], true)) {
            $out['ucp']         = $this->ucp->compute($inputs['ucp'] ?? []);
            $effortUcp          = $out['ucp']['effortHours'];
            $out['cost']['ucp'] = round($effortUcp * $rate, 2);
        }

        return $out;
    }

    /**
     * Deep merge a patch onto an existing inputs array.
     * Associative arrays merge recursively; scalars and lists are replaced.
     */
    public function mergePatch(array $target, array $patch): array
    {
        foreach ($patch as $k => $v) {
            if (is_array($v) && $this->isAssoc($v) && isset($target[$k]) && is_array($target[$k])) {
                $target[$k] = $this->mergePatch($target[$k], $v);
            } else {
                $target[$k] = $v;
            }
        }
        return $target;
    }

    private function isAssoc(array $arr): bool
    {
        if ($arr === []) return false;
        return array_keys($arr) !== range(0, count($arr) - 1);
    }
}

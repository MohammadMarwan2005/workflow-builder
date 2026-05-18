<?php

namespace App\Services;

class UseCasePointCalculator
{
    public const ACTOR_WEIGHTS    = ['simple' => 1, 'average' => 2, 'complex' => 3];
    public const USECASE_WEIGHTS  = ['simple' => 5, 'average' => 10, 'complex' => 15];

    public const TCF_WEIGHTS = [2, 1, 1, 1, 1, 0.5, 0.5, 2, 1, 1, 1, 1, 1];
    public const ECF_WEIGHTS = [1.5, 0.5, 1, 0.5, 1, 2, -1, -1];

    public const TCF_LABELS = [
        'Distributed System', 'Performance', 'End User Efficiency',
        'Complex Internal Processing', 'Reusability', 'Installability',
        'Usability', 'Portability', 'Modifiability', 'Concurrency',
        'Special Security Requirements', 'Direct Third-Party Access', 'Special User Training',
    ];

    public const ECF_LABELS = [
        'Familiarity with development process', 'Application Experience',
        'Object-Oriented Experience', 'Analyst Capability', 'Team Motivation',
        'Stability of Requirements', 'Part-Time Workers', 'Difficult Programming Language',
    ];

    public function compute(array $ucp): array
    {
        $actors    = $ucp['actors']    ?? ['simple' => 0, 'average' => 0, 'complex' => 0];
        $usecases  = $ucp['usecases']  ?? ['simple' => 0, 'average' => 0, 'complex' => 0];
        $tcf       = $ucp['tcf']       ?? array_fill(0, 13, 0);
        $ecf       = $ucp['ecf']       ?? array_fill(0, 8, 0);
        $pf        = (float) ($ucp['productivity_factor'] ?? 20);

        $uaw = 0;
        foreach (self::ACTOR_WEIGHTS as $k => $w) {
            $uaw += ((int) ($actors[$k] ?? 0)) * $w;
        }

        $uucw = 0;
        foreach (self::USECASE_WEIGHTS as $k => $w) {
            $uucw += ((int) ($usecases[$k] ?? 0)) * $w;
        }

        $uucp = $uaw + $uucw;

        $tFactor = 0;
        foreach (self::TCF_WEIGHTS as $i => $w) {
            $rating = max(0, min(5, (int) ($tcf[$i] ?? 0)));
            $tFactor += $w * $rating;
        }
        $tcfValue = 0.6 + 0.01 * $tFactor;

        $eFactor = 0;
        foreach (self::ECF_WEIGHTS as $i => $w) {
            $rating = max(0, min(5, (int) ($ecf[$i] ?? 0)));
            $eFactor += $w * $rating;
        }
        $ecfValue = 1.4 + (-0.03) * $eFactor;

        $ucpValue    = $uucp * $tcfValue * $ecfValue;
        $effortHours = $ucpValue * $pf;

        return [
            'uaw'                 => $uaw,
            'uucw'                => $uucw,
            'uucp'                => $uucp,
            'tFactor'             => round($tFactor, 4),
            'tcf'                 => round($tcfValue, 4),
            'eFactor'             => round($eFactor, 4),
            'ecf'                 => round($ecfValue, 4),
            'ucp'                 => round($ucpValue, 2),
            'productivity_factor' => $pf,
            'effortHours'         => round($effortHours, 2),
        ];
    }
}

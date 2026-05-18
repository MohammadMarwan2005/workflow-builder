<?php

namespace App\Services;

class FunctionPointCalculator
{
    public const WEIGHTS = [
        'ilf' => ['low' => 7, 'avg' => 10, 'high' => 15],
        'eif' => ['low' => 5, 'avg' => 7,  'high' => 10],
        'ei'  => ['low' => 3, 'avg' => 4,  'high' => 6],
        'eo'  => ['low' => 4, 'avg' => 5,  'high' => 7],
        'eq'  => ['low' => 3, 'avg' => 4,  'high' => 6],
    ];

    public const GSC_LABELS = [
        'Data Communications',
        'Distributed Processing',
        'Performance',
        'Heavily Used Configuration',
        'Transaction Rates',
        'Online Data Entry',
        'End-User Efficiency',
        'Online Update',
        'Complex Processing',
        'Reusability',
        'Installation Ease',
        'Operational Ease',
        'Multiple Sites',
        'Facilitate Change',
    ];

    public const LOC_PER_FP = [
        'Ada' => 154, 'Assembler' => 337, 'C' => 162, 'C++' => 66,
        'COBOL' => 77, 'Java' => 63, 'JavaScript' => 58, 'Perl' => 60,
        'PL/1' => 78, 'PowerBuilder' => 32, 'SAS' => 40, 'Smalltalk' => 26,
        'SQL' => 40, 'Visual Basic' => 47,
    ];

    public function compute(array $fp): array
    {
        $components = $fp['components'] ?? [];
        $gsc        = $fp['gsc'] ?? array_fill(0, 14, 0);
        $language   = $fp['language'] ?? null;

        $breakdown = [];
        $ufp = 0;
        foreach (self::WEIGHTS as $type => $w) {
            $counts = $components[$type] ?? ['low' => 0, 'avg' => 0, 'high' => 0];
            $low  = (int) ($counts['low']  ?? 0);
            $avg  = (int) ($counts['avg']  ?? 0);
            $high = (int) ($counts['high'] ?? 0);
            $subtotal = $low * $w['low'] + $avg * $w['avg'] + $high * $w['high'];
            $breakdown[$type] = [
                'low'      => $low,  'lowPoints'  => $low * $w['low'],
                'avg'      => $avg,  'avgPoints'  => $avg * $w['avg'],
                'high'     => $high, 'highPoints' => $high * $w['high'],
                'subtotal' => $subtotal,
            ];
            $ufp += $subtotal;
        }

        $tdi = 0;
        foreach ($gsc as $i => $v) {
            if ($i >= 14) break;
            $tdi += max(0, min(5, (int) $v));
        }

        $vaf = 0.65 + 0.01 * $tdi;
        $fpValue = $ufp * $vaf;

        $loc = null;
        if ($language !== null && isset(self::LOC_PER_FP[$language])) {
            $loc = (int) round($fpValue * self::LOC_PER_FP[$language]);
        }

        return [
            'ufp'             => $ufp,
            'tdi'             => $tdi,
            'vaf'             => round($vaf, 4),
            'fp'              => round($fpValue, 2),
            'loc'             => $loc,
            'language'        => $language,
            'perTypeBreakdown' => $breakdown,
        ];
    }
}

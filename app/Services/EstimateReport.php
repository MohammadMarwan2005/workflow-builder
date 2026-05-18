<?php

namespace App\Services;

use Illuminate\Support\Facades\View;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class EstimateReport
{
    public function render(array $inputs, array $results): string
    {
        $tempDir = storage_path('app/mpdf-tmp');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0775, true);
        }

        $mpdf = new Mpdf([
            'mode'              => 'utf-8',
            'format'            => 'A4',
            'orientation'       => 'P',
            'autoLangToFont'    => true,
            'autoScriptToLang'  => true,
            'default_font'      => 'xbriyaz',
            'default_font_size' => 10,
            'directionality'    => 'rtl',
            'margin_left'       => 12,
            'margin_right'      => 12,
            'margin_top'        => 18,
            'margin_bottom'     => 16,
            'tempDir'           => $tempDir,
        ]);

        $mpdf->SetTitle('EstimAItor — تقرير تقدير المشروع');
        $mpdf->SetAuthor('Software Engineering AI Assistant');
        $mpdf->SetHTMLHeader(
            '<div style="text-align:center;font-size:8pt;color:#888;border-bottom:1px solid #ddd;padding-bottom:3px">'
            . 'EstimAItor · تقرير تقدير مشروع برمجي · '
            . now()->format('Y-m-d H:i')
            . '</div>'
        );
        $mpdf->SetHTMLFooter(
            '<div style="text-align:center;font-size:8pt;color:#aaa">صفحة {PAGENO} من {nbpg}</div>'
        );

        $html = View::make('pdf.estimate', [
            'inputs'  => $inputs,
            'results' => $results,
            'now'     => now()->format('Y-m-d H:i'),
        ])->render();

        $mpdf->WriteHTML($html);

        return $mpdf->Output('', Destination::STRING_RETURN);
    }
}

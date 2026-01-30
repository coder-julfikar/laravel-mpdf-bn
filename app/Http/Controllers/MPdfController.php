<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

class MPdfController extends Controller
{
    public function generatePdf()
    {
        $data = [
            'applicant' => 'Md. Julfikar Islam Khan',
            'degree' => 'B. Sc. Engr (CSE)',
        ];

        $html = view('mpdf-bn', $data)->render();

        // ✅ Load default configs
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',

            // ✅ Merge font directories
            'fontDir' => array_merge($fontDirs, [
                storage_path('fonts'),
            ]),

            // ✅ Merge font data
            'fontdata' => $fontData + [
                'solaimanlipi' => [
                    'R' => 'SolaimanLipi.ttf',
                    'useOTL' => 0xFF,    // THIS IS THE FIX: Enables complex script shaping
                    'useKashida' => 75,   // This helps with proper character joining
                ],
            ],

            'default_font' => 'dejavusans', //dejavusans solaimanlipi
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'tempDir'          => storage_path('mpdf'),
        ]);

        /*
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'fontDir' => array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'], [
                storage_path('fonts'),
            ]),
            'fontdata' => (new \Mpdf\Config\FontVariables())->getDefaults()['fontdata'] + [
                'solaimanlipi' => [
                    'R' => 'SolaimanLipi.ttf',
                    'useOTL' => 0xFF,    // THIS IS THE FIX: Enables complex script shaping
                    'useKashida' => 75,   // This helps with proper character joining
                ],
            ],
            'default_font' => 'solaimanlipi',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);
        */

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('application.pdf', 'S'))
            ->header('Content-Type', 'application/pdf');
        // return $mpdf->Output($filename, 'D');
    }
}

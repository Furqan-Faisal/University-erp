<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PdfExportService
{
    /**
     * Renders any tabular list into a downloadable PDF using a shared
     * branded layout. $rows must already be formatted as plain arrays
     * matching the order of $headers.
     */
    public function export(string $title, array $headers, array $rows, string $filename, string $orientation = 'portrait')
    {
        $pdf = Pdf::loadView('pdf.list', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'generatedBy' => Auth::user()->name,
            'generatedAt' => now()->format('d M Y, h:i A'),
        ])->setPaper('a4', $orientation);

        return $pdf->download($filename . '.pdf');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Installation;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function installation(Installation $installation)
    {
        $installation->load(['technician', 'photos']);

        $pdf = Pdf::loadView('reports.installation', [
            'item' => $installation,
        ])->setPaper('a4', 'portrait');

        $safeName = preg_replace('/[^a-zA-Z0-9\-_]+/', '-', (string) $installation->customer_name) ?: 'instalasi';
        $filename = "laporan-instalasi-{$installation->id}-{$safeName}.pdf";

        return $pdf->download($filename);
    }
}


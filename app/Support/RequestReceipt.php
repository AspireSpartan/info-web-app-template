<?php

namespace App\Support;

use App\Models\ServiceRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class RequestReceipt
{
    public static function download(ServiceRequest $record): Response
    {
        return Pdf::loadView('pdf.request', ['record' => $record])->download("{$record->reference}.pdf");
    }
}

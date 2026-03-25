<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfService
{
    public function contract(Contract $contract)
    {
        return Pdf::loadView('pdf.contract', [
            'contract' => $contract->load(['agency', 'client', 'vehicle', 'driver']),
        ]);
    }

    public function receipt(Payment $payment)
    {
        return Pdf::loadView('pdf.receipt', [
            'payment' => $payment->load(['contract', 'client']),
        ]);
    }
}

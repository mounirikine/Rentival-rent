<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\PaymentRequest;
use App\Models\Payment;
use App\Services\PdfService;

class PaymentController extends BaseCrudController
{
    protected string $model = Payment::class;

    protected array $with = ['client', 'contract', 'reservation'];

    protected array $search = ['payment_method', 'reference', 'status'];

    protected array $filters = ['status', 'payment_method', 'client_id'];

    protected array $fileFields = ['proof_path' => 'payments/proofs'];

    public function store(PaymentRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(PaymentRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }

    public function receipt(string $id, PdfService $pdfService)
    {
        $payment = $this->findModel($id)->load($this->with);

        return $pdfService->receipt($payment)->download("receipt-payment-{$payment->id}.pdf");
    }
}

<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\ContractRequest;
use App\Models\Contract;
use App\Services\PdfService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class ContractController extends BaseCrudController
{
    protected string $model = Contract::class;

    protected array $with = ['agency', 'reservation', 'client', 'vehicle', 'driver', 'payments', 'depositRecord', 'checkout', 'checkin'];

    protected array $search = ['contract_number', 'status', 'template_locale'];

    protected array $filters = ['status', 'vehicle_id', 'client_id', 'branch_id'];

    protected array $fileFields = ['signed_contract_path' => 'contracts/signed'];

    public function store(ContractRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(ContractRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }

    protected function afterSave(Model $record, FormRequest $request): void
    {
        if (! $record->contract_number) {
            $record->update([
                'contract_number' => 'CNT-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            ]);
        }
    }

    public function pdf(string $id, PdfService $pdfService)
    {
        $contract = $this->findModel($id)->load($this->with);

        return $pdfService->contract($contract)->download("contract-{$contract->contract_number}.pdf");
    }
}

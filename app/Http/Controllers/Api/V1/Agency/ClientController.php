<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\ClientRequest;
use App\Models\Client;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

class ClientController extends BaseCrudController
{
    protected string $model = Client::class;

    protected array $with = ['companyClient', 'branch'];

    protected array $search = ['full_name', 'email', 'phone', 'driving_license_number'];

    protected array $filters = ['type', 'branch_id', 'is_blacklisted'];

    protected array $fileFields = ['profile_photo_path' => 'clients/photos'];

    public function store(ClientRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(ClientRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }

    protected function afterSave(Model $record, FormRequest $request): void
    {
        if ($request->input('type') === 'company') {
            $record->companyClient()->updateOrCreate(
                ['client_id' => $record->id],
                [
                    'agency_id' => $record->agency_id,
                    'company_name' => $request->input('company_name'),
                    'tax_number' => $request->input('tax_number'),
                    'company_address' => $request->input('company_address'),
                    'contact_person' => $request->input('contact_person'),
                    'contact_phone' => $request->input('contact_phone'),
                    'contact_email' => $request->input('contact_email'),
                ]
            );
        } else {
            $record->companyClient()?->delete();
        }
    }
}

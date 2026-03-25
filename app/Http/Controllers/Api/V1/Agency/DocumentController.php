<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\DocumentRequest;
use App\Models\Agency;
use App\Models\Client;
use App\Models\Contract;
use App\Models\Document;
use App\Models\Driver;
use App\Models\Payment;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

class DocumentController extends BaseCrudController
{
    protected string $model = Document::class;

    protected array $with = ['documentable'];

    protected array $search = ['type', 'title'];

    protected array $filters = ['type'];

    protected array $fileFields = ['file_path' => 'documents/files'];

    public function store(DocumentRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(DocumentRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }

    protected function payload(FormRequest $request, ?Model $record = null): array
    {
        $data = parent::payload($request, $record);
        $data['uploaded_by'] = $request->user()->id;
        $data['documentable_type'] = $this->resolveMorphType($request->string('documentable_type')->toString());

        return $data;
    }

    protected function resolveMorphType(string $type): string
    {
        return match ($type) {
            'agency' => Agency::class,
            'client' => Client::class,
            'vehicle' => Vehicle::class,
            'driver' => Driver::class,
            'contract' => Contract::class,
            'payment' => Payment::class,
            default => Client::class,
        };
    }
}

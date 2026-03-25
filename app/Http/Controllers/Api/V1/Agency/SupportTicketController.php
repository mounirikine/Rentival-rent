<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\SupportTicketRequest;
use App\Models\SupportTicket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

class SupportTicketController extends BaseCrudController
{
    protected string $model = SupportTicket::class;

    protected array $with = ['messages.user', 'assignee'];

    protected array $search = ['subject', 'category', 'status', 'priority'];

    protected array $filters = ['status', 'priority'];

    protected array $fileFields = ['attachment_path' => 'support/tickets'];

    public function store(SupportTicketRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(SupportTicketRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }

    protected function payload(FormRequest $request, ?Model $record = null): array
    {
        $data = parent::payload($request, $record);
        $data['user_id'] = $request->user()->id;

        return $data;
    }
}

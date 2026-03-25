<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Admin\SupportTicketRequest;
use App\Models\SupportTicket;

class SupportTicketController extends BaseCrudController
{
    protected string $model = SupportTicket::class;

    protected array $with = ['agency', 'user', 'assignee', 'messages.user'];

    protected array $search = ['subject', 'category', 'status', 'priority'];

    protected array $filters = ['status', 'priority'];

    protected array $fileFields = ['attachment_path' => 'support/admin'];

    public function store(SupportTicketRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(SupportTicketRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }
}

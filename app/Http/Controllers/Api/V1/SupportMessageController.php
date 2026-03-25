<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Agency\SupportMessageRequest;
use App\Http\Resources\EntityResource;
use App\Models\SupportTicket;
use App\Notifications\ActionNotification;
use App\Models\User;

class SupportMessageController extends Controller
{
    public function store(SupportMessageRequest $request, string $ticketId)
    {
        $ticket = SupportTicket::query()->findOrFail($ticketId);

        $payload = $request->validated();

        if ($request->hasFile('attachment_path')) {
            $payload['attachment_path'] = $request->file('attachment_path')->store('support/messages', 'public');
        } else {
            unset($payload['attachment_path']);
        }

        $message = $ticket->messages()->create([
            ...$payload,
            'user_id' => $request->user()->id,
        ]);

        $ticket->update([
            'last_replied_at' => now(),
            'status' => $request->user()->is_super_admin ? 'answered' : 'pending',
        ]);

        if ($request->user()->is_super_admin && $ticket->user) {
            $ticket->user->notify(new ActionNotification(
                'Support ticket updated',
                "Your support ticket \"{$ticket->subject}\" has a new admin response.",
                'support',
                '/agency/support-tickets'
            ));
        }

        if (! $request->user()->is_super_admin) {
            User::query()
                ->where('is_super_admin', true)
                ->get()
                ->each
                ->notify(new ActionNotification(
                    'New support reply from agency',
                    "A new message was added to support ticket \"{$ticket->subject}\".",
                    'support',
                    '/admin/support-tickets'
                ));
        }

        return response()->json([
            'message' => 'Support message sent successfully.',
            'data' => EntityResource::make($message->load('user')),
        ], 201);
    }
}

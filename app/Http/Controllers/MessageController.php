<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    public function store(StoreMessageRequest $request): RedirectResponse
    {
        Message::create($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Message sent successfully!',
        ]);

        return back();
    }

    public function index(): Response
    {
        return Inertia::render('Inbox', [
            'messages' => Message::query()->latest()->get(),
        ]);
    }

    public function markAsRead(Message $message): RedirectResponse
    {
        $message->update(['is_read' => true]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Message marked as read.',
        ]);

        return back();
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Message deleted.',
        ]);

        return back();
    }
}

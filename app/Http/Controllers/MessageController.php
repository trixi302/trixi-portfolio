<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisitorMessageRequest;
use App\Models\VisitorMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    public function store(VisitorMessageRequest $request): RedirectResponse
    {
        VisitorMessage::create($request->validated());

        return back()->with('notice', 'Message sent! Thank you for getting in touch.');
    }

    public function index(): Response
    {
        return Inertia::render('Inbox', [
            'messages' => VisitorMessage::query()->latest('id')->get(),
        ]);
    }

    public function toggleRead(Request $request, VisitorMessage $visitorMessage): RedirectResponse
    {
        if (! $request->user()?->is_owner) {
            abort(403);
        }

        $visitorMessage->update([
            'is_read' => ! $visitorMessage->is_read,
        ]);

        return to_route('inbox.list')->with(
            'notice',
            $visitorMessage->is_read ? 'Message marked as read.' : 'Message marked as unread.'
        );
    }

    public function destroy(Request $request, VisitorMessage $visitorMessage): RedirectResponse
    {
        if (! $request->user()?->is_owner) {
            abort(403);
        }

        $visitorMessage->delete();

        return to_route('inbox.list')->with('notice', 'Message deleted.');
    }
}

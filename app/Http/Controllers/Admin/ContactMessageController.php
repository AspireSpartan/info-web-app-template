<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.messages.index', [
            'search' => $search = $request->string('search')->toString(),
            'unreadOnly' => $request->boolean('unread'),
            'messages' => ContactMessage::search($search)
                ->when($request->boolean('unread'), fn ($query) => $query->unread())
                ->latest()->latest('id')
                ->paginate(config('site.per_page.admin'))
                ->withQueryString(),
        ]);
    }

    public function show(ContactMessage $message): View
    {
        $message->markAsRead();

        return view('admin.messages.show', ['message' => $message]);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $message->markAsRead($request->boolean('read'));

        return to_route('admin.messages.index')->with('success', 'The message was updated.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return to_route('admin.messages.index')->with('success', 'The message was deleted.');
    }
}

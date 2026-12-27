<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class ContactMessageController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse|Response
    {
        ContactMessage::create($request->validated());

        return $request->expectsJson() ? response()->noContent(201) : to_route('home');
    }

    public function index(Request $request): JsonResponse|InertiaResponse
    {
        if (! $request->wantsJson()) {
            return Inertia::render('Inbox');
        }

        $messages = ContactMessage::latest()->orderByDesc('id')->paginate(20);

        return response()->json($messages)->header('Cache-Control', 'private, no-store');
    }

    public function markRead(string $message): Response
    {
        $contact = ContactMessage::findOrFail($message);
        if (! $contact->is_read) {
            $contact->is_read = true;
            $contact->save();
        }

        return response()->noContent();
    }
}

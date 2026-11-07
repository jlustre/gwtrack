<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\InvitationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvitationRequestController extends Controller
{
    public function create(): View
    {
        return view('invitation-requests.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'sponsor_name' => ['nullable', 'string', 'max:255'],
            'referral_source' => ['nullable', 'string', 'max:120'],
            'interest_reason' => ['required', 'string', 'max:3000'],
            'preferred_contact_method' => ['nullable', 'string', 'max:20'],
            'best_time_to_contact' => ['nullable', 'string', 'max:20'],
        ]);

        InvitationRequest::create([
            ...$validated,
            'status' => InvitationRequest::STATUS_PENDING,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);

        return redirect()
            ->route('invitation-requests.create')
            ->with('status', 'invitation-request-submitted');
    }
}

<x-app-layout>
    <div class="space-y-6">
        <x-admin.page-hero
            eyebrow="Admin Management"
            title="Invitation Request"
            description="Review the requester's details and decide whether to approve, decline, or keep this request pending."
        >
            <x-slot:actions>
                <a href="{{ route('admin.invitation-requests.index') }}" class="inline-flex items-center justify-center rounded-md border border-white/30 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/10">
                    Back to List
                </a>
            </x-slot:actions>
        </x-admin.page-hero>

        @if (session('status'))
            <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
                {{ str(session('status'))->replace('-', ' ')->title() }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Requester Details</h2>
                    <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Full Name</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $invitationRequest->full_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Email</dt>
                            <dd class="mt-1 text-sm text-slate-900"><a href="mailto:{{ $invitationRequest->email }}" class="text-gw-primary hover:text-gw-accent">{{ $invitationRequest->email }}</a></dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Phone</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $invitationRequest->phone ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Location</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ trim(collect([$invitationRequest->city, $invitationRequest->state])->filter()->implode(', ')) ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Current Occupation</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $invitationRequest->occupation ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Sponsor Referenced</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $invitationRequest->sponsor_name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">How They Heard About Us</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $invitationRequest->referral_source ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Preferred Contact</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $invitationRequest->preferred_contact_method ?? '-' }} &middot; {{ $invitationRequest->best_time_to_contact ?? 'Anytime' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Why They Want To Join</dt>
                        <dd class="mt-2 whitespace-pre-line rounded-md bg-slate-50 p-4 text-sm leading-6 text-slate-700">{{ $invitationRequest->interest_reason }}</dd>
                    </div>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-6 text-xs text-slate-500 shadow-sm">
                    Submitted {{ $invitationRequest->created_at->format('M j, Y g:i A') }} from IP {{ $invitationRequest->ip_address ?? 'unknown' }}.
                    @if ($invitationRequest->reviewer)
                        Last reviewed by {{ $invitationRequest->reviewer->name }} on {{ $invitationRequest->reviewed_at?->format('M j, Y g:i A') }}.
                    @endif
                </div>
            </div>

            <div class="space-y-6">
                <form method="POST" action="{{ route('admin.invitation-requests.update-status', $invitationRequest) }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    @csrf
                    @method('PATCH')

                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Decision</h2>

                    <div class="mt-4">
                        <label for="status" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-gw-accent focus:ring-gw-accent">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(old('status', $invitationRequest->status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="admin_notes" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Internal Notes</label>
                        <textarea id="admin_notes" name="admin_notes" rows="5" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-gw-accent focus:ring-gw-accent" placeholder="Not visible to the requester">{{ old('admin_notes', $invitationRequest->admin_notes) }}</textarea>
                        @error('admin_notes')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="mt-4 w-full rounded-md bg-gw-accent px-4 py-2 text-sm font-semibold text-gw-primary shadow-sm transition hover:bg-[#d6b45f]">Save Decision</button>
                </form>

                <form method="POST" action="{{ route('admin.invitation-requests.destroy', $invitationRequest) }}" onsubmit="return confirm('Remove this invitation request? This cannot be undone from this screen.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full rounded-md border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50">Delete Request</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

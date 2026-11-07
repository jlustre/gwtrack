<x-app-layout>
    <div class="space-y-6">
        <x-admin.page-hero
            eyebrow="Admin Management"
            title="Invitation Requests"
            description="Review requests submitted from the public landing page and decide who gets a sponsor invitation."
        />

        @if (session('status'))
            <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
                {{ str(session('status'))->replace('-', ' ')->title() }}
            </div>
        @endif

        <form method="GET" action="{{ route('admin.invitation-requests.index') }}" class="grid gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm lg:grid-cols-6">
            <div class="lg:col-span-3">
                <label for="search" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Search</label>
                <input id="search" name="search" value="{{ $filters['search'] ?? '' }}" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-gw-accent focus:ring-gw-accent" placeholder="Name or email">
            </div>

            <div>
                <label for="status" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                <select id="status" name="status" class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-gw-accent focus:ring-gw-accent">
                    <option value="">Any</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2 lg:col-span-2">
                <button type="submit" class="rounded-md bg-gw-accent px-4 py-2 text-sm font-semibold text-gw-primary shadow-sm transition hover:bg-[#d6b45f]">Filter</button>
                <a href="{{ route('admin.invitation-requests.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Reset</a>
            </div>
        </form>

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Requester</th>
                            <th class="px-4 py-3">Location</th>
                            <th class="px-4 py-3">Sponsor</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Submitted</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($requests as $invitationRequest)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-gw-primary">{{ $invitationRequest->full_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $invitationRequest->email }}</div>
                                </td>
                                <td class="px-4 py-3">{{ trim(collect([$invitationRequest->city, $invitationRequest->state])->filter()->implode(', ')) ?: '-' }}</td>
                                <td class="px-4 py-3">{{ $invitationRequest->sponsor_name ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2 py-1 text-xs font-semibold {{ match ($invitationRequest->status) {
                                        'approved' => 'bg-emerald-100 text-emerald-700',
                                        'declined' => 'bg-red-100 text-red-700',
                                        default => 'bg-amber-100 text-amber-700',
                                    } }}">
                                        {{ ucfirst($invitationRequest->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $invitationRequest->created_at->diffForHumans() }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.invitation-requests.show', $invitationRequest) }}" class="text-sm font-semibold text-gw-primary hover:text-gw-accent">Review</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500">No invitation requests match these filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-4 py-3">
                {{ $requests->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

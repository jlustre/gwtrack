<div class="space-y-6">
    <x-admin.page-hero
        eyebrow="Communications"
        title="Campaigns"
        description="Recruiting, production, licensing, and training campaigns with live leaderboards."
    >
        <x-slot:actions>
            <a href="{{ route('communications.index') }}" wire:navigate class="inline-flex items-center justify-center rounded-md border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">Communication Hub</a>
            @if ($canManage)
                <a href="{{ route('communications.campaigns.create') }}" wire:navigate class="inline-flex items-center justify-center rounded-md border border-[#C8A24A] bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A] transition hover:bg-[#D8B75F]">Create campaign</a>
                <a href="{{ route('communications.events.create') }}" wire:navigate class="inline-flex items-center justify-center rounded-md border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">Event announcement</a>
            @endif
        </x-slot:actions>
    </x-admin.page-hero>

    <div class="grid gap-4 md:grid-cols-2">
        @forelse ($campaigns as $campaign)
            @php($typeMeta = config('communication-hub.campaign_types.'.$campaign->type, []))
            <article class="overflow-hidden rounded-2xl border border-gw-accent/30 bg-white shadow-sm">
                <div class="bg-gradient-to-r from-gw-primary to-[#132a4d] px-5 py-4 text-white">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gw-accent">{{ $typeMeta['label'] ?? ucfirst($campaign->type) }}</p>
                    <h2 class="mt-2 text-xl font-semibold">{{ $campaign->name }}</h2>
                </div>
                <div class="space-y-3 p-5">
                    @if ($campaign->description)
                        <p class="text-sm leading-6 text-slate-600">{{ $campaign->description }}</p>
                    @endif
                    <div class="flex flex-wrap gap-3 text-xs text-slate-500">
                        @if ($campaign->starts_at)
                            <span>Starts {{ $campaign->starts_at->format('M j, Y') }}</span>
                        @endif
                        @if ($campaign->ends_at)
                            <span>· Ends {{ $campaign->ends_at->format('M j, Y') }}</span>
                        @endif
                        <span>· Metric: {{ $typeMeta['unit'] ?? $campaign->leaderboard_metric }}</span>
                    </div>
                    <a href="{{ route('communications.campaigns.show', $campaign) }}" class="inline-flex rounded-lg border border-gw-accent/50 bg-gw-accent-soft px-3 py-2 text-sm font-semibold text-gw-accent-dark">
                        View leaderboard
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center">
                <p class="text-sm font-semibold text-gw-primary">No active campaigns</p>
                <p class="mt-2 text-sm text-slate-500">New challenges will appear here when leadership launches them.</p>
            </div>
        @endforelse
    </div>
</div>

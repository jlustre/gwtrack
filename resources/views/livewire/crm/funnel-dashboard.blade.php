<div class="mx-auto max-w-7xl space-y-6">
    <x-admin.page-hero
        eyebrow="CRM Funnel System"
        title="CRM Dashboard"
        description="Each funnel is independent. A member can be active in several pipelines at the same time without one replacing another."
    >
        <x-slot:actions>
            <a href="{{ route('crm.consultants') }}" wire:navigate class="inline-flex items-center justify-center rounded-md border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">
                Consultant Tracker
            </a>
            <a href="{{ route('crm.pipelines.compare') }}" wire:navigate class="inline-flex items-center justify-center rounded-md border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">
                Pipelines &amp; Stages
            </a>
            @can('manage crm funnels')
                <a href="{{ route('admin.crm.pipelines') }}" wire:navigate class="inline-flex items-center justify-center rounded-md border border-[#C8A24A] bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A] transition hover:bg-[#D8B75F]">
                    Manage Pipelines
                </a>
            @endcan
        </x-slot:actions>
    </x-admin.page-hero>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-gradient-to-br from-white via-slate-50 to-[#F8F3E7] shadow-sm">
        <div class="grid gap-3 p-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-tracker-stat-card label="Pipelines" :value="number_format($summary['pipelines'])" subtitle="Active independent funnels" theme="navy" />
            <x-tracker-stat-card label="Stages" :value="number_format($summary['stages'])" subtitle="Active stages across every funnel" theme="gold" />
            <x-tracker-stat-card label="Active members" :value="number_format($summary['active'])" subtitle="Current participations in these funnels" theme="emerald" />
            <x-tracker-stat-card label="Funnels in use" :value="number_format($summary['in_use'])" subtitle="Pipelines with at least one active member" theme="cyan" />
        </div>
    </div>

    @if ($pipelines->isEmpty())
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-gw-primary">No active pipelines</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Turn a funnel on from pipeline management to see it here.</p>
        </section>
    @else
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($pipelines as $row)
                <a
                    href="{{ route('crm.funnels.show', $row['pipeline']->key) }}"
                    wire:navigate
                    class="flex h-full flex-col rounded-lg border border-slate-200 bg-white p-5 shadow-sm transition hover:border-[#C8A24A] hover:shadow-md"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                                {{ $row['pipeline']->short_name ?: $row['pipeline']->name }}
                            </p>
                            <h2 class="mt-1 text-lg font-semibold text-gw-primary">{{ $row['pipeline']->name }}</h2>
                        </div>
                        <span class="mt-1 h-3 w-3 shrink-0 rounded-full" style="background: {{ $row['pipeline']->color }}"></span>
                    </div>
                    <p class="mt-3 flex-1 text-sm leading-6 text-slate-600">{{ $row['pipeline']->description }}</p>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs font-semibold text-slate-500">
                        <span>{{ $row['stage_count'] }} {{ str('stage')->plural($row['stage_count']) }}</span>
                        <span class="text-gw-primary">{{ number_format($row['active_count']) }} active</span>
                    </div>
                    <p class="mt-3 text-sm font-semibold text-gw-accent-dark">Open funnel</p>
                </a>
            @endforeach
        </div>
    @endif
</div>

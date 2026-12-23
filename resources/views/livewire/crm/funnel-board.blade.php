<div class="space-y-6">
    @php
        $menuTitle = match ($pipeline->key) {
            'lead-prospect' => 'Leads & Prospects',
            'sales' => 'Sales Funnel',
            'recruiting' => 'Recruiting Funnel',
            'onboarding' => 'Onboarding Funnel',
            'fap' => 'FAP Funnel',
            'licensing' => 'Licensing Funnel',
            'compliance' => 'Compliance Pipeline',
            'contracting' => 'Contracting Pipeline',
            default => $pipeline->name,
        };
    @endphp

    <x-admin.page-hero
        eyebrow="CRM Funnel System"
        :title="$menuTitle"
        :description="$pipeline->description"
    >
        <x-slot:actions>
            <a href="{{ route('crm.index') }}" wire:navigate class="inline-flex items-center justify-center rounded-md border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">
                CRM Dashboard
            </a>
            <a href="{{ route('crm.consultants') }}" wire:navigate class="inline-flex items-center justify-center rounded-md border border-[#C8A24A] bg-[#C8A24A] px-4 py-2 text-sm font-semibold text-[#0B1F3A] transition hover:bg-[#D8B75F]">
                Consultant Tracker
            </a>
        </x-slot:actions>
    </x-admin.page-hero>

    <div class="flex gap-4 overflow-x-auto pb-4">
        @foreach ($columns as $column)
            <div class="w-72 shrink-0 rounded-lg border border-slate-200 bg-slate-50">
                <div class="border-b border-slate-200 px-3 py-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold text-gw-primary">{{ $column['stage']->name }}</p>
                        <span class="rounded-full bg-white px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                            {{ $column['participations']->count() }}
                        </span>
                    </div>
                </div>
                <div class="space-y-2 p-3">
                    @forelse ($column['participations'] as $participation)
                        <div class="rounded-md border border-slate-200 bg-white p-3 shadow-sm">
                            <p class="text-sm font-semibold text-gw-primary">{{ $participation->user?->name }}</p>
                            <p class="mt-1 text-[11px] text-slate-500">{{ $participation->user?->email }}</p>
                            <p class="mt-2 text-[11px] text-slate-500">
                                Status: {{ str($participation->status)->title() }}
                                · {{ $participation->progress_percent }}%
                            </p>
                            @can('manage crm funnels')
                                <div class="mt-3">
                                    <label class="mb-1 block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Move to</label>
                                    <select
                                        class="w-full rounded-md border-slate-300 text-xs"
                                        wire:change="moveParticipation({{ $participation->id }}, $event.target.value)"
                                    >
                                        @foreach ($columns as $option)
                                            <option value="{{ $option['stage']->id }}" @selected($option['stage']->id === $participation->crm_pipeline_stage_id)>
                                                {{ $option['stage']->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endcan
                        </div>
                    @empty
                        <p class="px-1 py-6 text-center text-xs text-slate-400">No active members in this stage</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>

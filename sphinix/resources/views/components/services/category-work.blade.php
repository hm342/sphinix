@props([
    'serviceSlug' => '',
    'label' => '',
])
@php
    $projects = collect();
    try {
        if ($serviceSlug && \Illuminate\Support\Facades\Schema::hasTable('case_study_service')) {
            $projects = \App\Models\CaseStudy::published()
                ->forService($serviceSlug)
                ->take(4)
                ->get();
        }
    } catch (\Throwable) {
        $projects = collect();
    }

    $displayLabel = $label ?: (\App\Models\CaseStudy::SERVICE_LABELS[$serviceSlug] ?? 'Selected');
    $gridCols = match ($projects->count()) {
        1 => 'grid-cols-1 max-w-sm',
        2 => 'grid-cols-1 sm:grid-cols-2',
        3 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
        default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
    };
@endphp
@if ($projects->isNotEmpty())
<section id="service-related-work" class="py-16 lg:py-20 px-6 bg-white border-b border-[#888889]/[0.16]">
    <div class="max-w-7xl mx-auto flex flex-col gap-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="flex flex-col gap-2 max-w-2xl">
                <span class="font-jakarta font-medium text-[14px] text-[#A83300]">Selected Work</span>
                <h2 class="font-display font-semibold text-[30px] sm:text-[36px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                    Recent {{ $displayLabel }} projects.
                </h2>
            </div>

            <a href="{{ route('work.index') }}"
               class="inline-flex items-center gap-1.5 font-display font-semibold text-[14.5px] text-[#A83300] hover:text-[#24252C] transition-colors shrink-0">
                <span>View all case studies</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                </svg>
            </a>
        </div>

        <div class="grid {{ $gridCols }} gap-6">
            @foreach ($projects as $project)
                <a href="{{ route('work.show', $project->slug) }}"
                   class="group flex flex-col gap-3.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] rounded-[12px]">
                    <div class="aspect-[3/4] rounded-[12px] overflow-hidden bg-[#F7F6F4] border border-[#888889]/[0.16] group-hover:border-[#E5652F]/55 transition-colors duration-150">
                        <img src="{{ $project->cover_url ?: asset('images/hero_agency_team.jpg') }}"
                             alt="{{ $project->name }} project cover"
                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                             loading="eager"
                             decoding="async">
                    </div>

                    <div class="flex flex-col gap-1 px-0.5">
                        <span class="font-jakarta font-medium text-[12.5px] text-[#A83300]">{{ $project->industry }}</span>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-display font-semibold text-[19px] leading-[1.25] tracking-[-0.015em] text-[#24252C] group-hover:text-[#E5652F] transition-colors">
                                {{ $project->name }}
                            </h3>
                            <svg class="w-4 h-4 text-[#24252C]/50 group-hover:text-[#E5652F] group-hover:translate-x-0.5 transition-all shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </div>
                        @if ($project->services_delivered && ! str_starts_with($project->services_delivered, '['))
                            <p class="font-jakarta text-[13.5px] leading-[1.5] text-[#262722]/70 line-clamp-2">
                                {{ $project->services_delivered }}
                            </p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@props([
    'caseStudies' => null,
])
@php
    $projects = collect($caseStudies ?? [])->take(6)->values();
    $first = $projects->first();
@endphp
@if ($projects->isNotEmpty())
<section id="selected-work-split" class="bg-[#24252C] text-white border-b border-[#888889]/[0.16] overflow-x-clip">
    <div class="grid grid-cols-1 lg:grid-cols-12">
        <!-- Left Dark Panel: Stroke-to-Solid Interactive Client Selector (Social Panga #raids Pattern) -->
        <div class="lg:col-span-6 px-6 py-16 sm:px-12 lg:px-16 lg:py-20 flex flex-col justify-between gap-10">
            <div class="flex flex-col gap-2">
                <span class="font-jakarta font-medium text-[14px] text-[#E5652F]">Selected Work</span>
                <p class="font-jakarta text-[15px] text-white/65 max-w-[40ch]">
                    Hover or select a client partner to preview the campaign deliverables and outcomes.
                </p>
            </div>

            <div id="work-raid-list" class="flex flex-col items-start gap-2" role="tablist" aria-label="Featured client case studies">
                @foreach ($projects as $idx => $project)
                    <button type="button"
                            role="tab"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            data-work-idx="{{ $idx }}"
                            data-work-name="{{ $project->name }}"
                            data-work-industry="{{ $project->industry }}"
                            data-work-services="{{ $project->services_delivered }}"
                            data-work-desc="{{ $project->description }}"
                            data-work-cover="{{ $project->cover_url ?: asset('images/hero_agency_team.jpg') }}"
                            data-work-href="{{ route('work.show', $project->slug) }}"
                            class="work-raid-tab {{ $idx === 0 ? 'is-active' : '' }} text-left font-display font-semibold text-[30px] sm:text-[38px] lg:text-[42px] leading-[1.08] tracking-[-0.03em] transition-all duration-200 focus-visible:outline-none">
                        {{ $project->name }}
                    </button>
                @endforeach
            </div>

            <div class="pt-2">
                <a href="{{ route('work.index') }}" class="inline-flex items-center gap-2 font-display font-semibold text-[15px] text-white/80 hover:text-[#E5652F] transition-colors">
                    <span>View all 150+ brand partners</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>

        <!-- Right Light Stage: Framed Campaign Preview -->
        <div class="lg:col-span-6 bg-white text-[#24252C] px-6 py-16 sm:px-12 lg:px-16 lg:py-20 flex flex-col justify-center">
            <div id="work-raid-stage" class="max-w-xl w-full mx-auto flex flex-col gap-6 transition-opacity duration-200">
                <div class="flex items-center justify-between gap-4">
                    <span id="work-raid-industry" class="px-3.5 py-1.5 rounded-full bg-[rgba(154,146,119,0.12)] font-jakarta font-medium text-[12.5px] text-[#24252C]">
                        {{ $first->industry }}
                    </span>
                    <span id="work-raid-services" class="font-jakarta text-[12.5px] text-[#262722]/70 truncate">
                        {{ $first->services_delivered }}
                    </span>
                </div>

                <a id="work-raid-cover-link" href="{{ route('work.show', $first->slug) }}" class="group block rounded-[20px] overflow-hidden bg-[rgba(154,146,119,0.08)] border border-[#888889]/[0.16] aspect-[16/10]">
                    <img id="work-raid-cover"
                         src="{{ $first->cover_url ?: asset('images/hero_agency_team.jpg') }}"
                         alt="{{ $first->name }} case study visual"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                         loading="lazy"
                         decoding="async">
                </a>

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="flex flex-col gap-1.5 max-w-md">
                        <h3 id="work-raid-title" class="font-display font-semibold text-[24px] sm:text-[28px] leading-[1.15] tracking-[-0.025em] text-[#24252C]">
                            {{ $first->name }}
                        </h3>
                        <p id="work-raid-desc" class="font-jakarta text-[14.5px] leading-[1.6] text-[#262722]/80">
                            {{ $first->description }}
                        </p>
                    </div>
                    <a id="work-raid-cta" href="{{ route('work.show', $first->slug) }}" class="inline-flex items-center justify-center gap-2 h-[44px] px-5 rounded-[10px] bg-[#E5652F] hover:bg-[#24252C] text-white font-display font-semibold text-[14px] shrink-0 transition-colors">
                        <span>Case Study</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

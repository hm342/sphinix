@props([
    'currentSlug' => '',
])
@php
    $allServices = \App\Models\Service::cachedActive()->filter(static fn ($s) => $s->slug !== $currentSlug)->values();
@endphp
@if ($allServices->isNotEmpty())
<section class="py-16 lg:py-20 px-6 bg-[#F7F6F4] border-b border-[#888889]/[0.16]">
    <div class="max-w-7xl mx-auto flex flex-col gap-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <span class="font-jakarta font-medium text-[14px] text-[#A83300]">More Disciplines</span>
                <h2 data-reveal class="font-display font-semibold text-[28px] sm:text-[32px] leading-[1.12] tracking-[-0.025em] text-[#24252C]">
                    Explore other services.
                </h2>
            </div>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 font-display font-semibold text-[14.5px] text-[#A83300] hover:text-[#24252C] transition-colors shrink-0">
                <span>All 8 services</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-[#888889]/[0.18] border-y border-[#888889]/[0.18]">
            @foreach ($allServices->take(4) as $idx => $svc)
                <a href="{{ $svc->public_href }}"
                   data-reveal
                   style="--stagger: {{ $idx }};"
                   class="group bg-[#F7F6F4] hover:bg-white p-6 flex flex-col justify-between gap-4 transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                    <div class="flex flex-col gap-2">
                        <span class="font-jakarta font-semibold text-[12px] text-[#A83300] tabular-nums">{{ str_pad((string) ($svc->num ?? ($idx + 1)), 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="font-display font-semibold text-[18px] leading-[1.25] tracking-[-0.015em] text-[#24252C] group-hover:text-[#E5652F] transition-colors">{{ $svc->title }}</h3>
                        <p class="font-jakarta text-[14px] leading-[1.55] text-[#262722]/75 line-clamp-2">{{ $svc->short_desc }}</p>
                    </div>
                    <span class="font-display font-semibold text-[13.5px] text-[#24252C] group-hover:text-[#E5652F] inline-flex items-center gap-1.5 transition-colors">
                        <span>Explore</span>
                        <span class="material-symbols-outlined text-[15px] transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

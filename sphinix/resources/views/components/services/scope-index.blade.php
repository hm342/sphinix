@props([
    'eyebrow' => null,
    'heading',
    'accentWord' => null,
    'description' => null,
    'items' => [],
])
<section class="py-16 lg:py-20 px-6 bg-white border-b border-[#888889]/[0.16]">
    <div class="max-w-7xl mx-auto flex flex-col gap-10 lg:gap-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 lg:gap-8">
            <div class="flex flex-col gap-2 max-w-2xl">
                @if ($eyebrow)
                    <span class="font-jakarta font-medium text-[14px] text-[#A83300]">{{ $eyebrow }}</span>
                @endif
                <h2 data-reveal class="font-display font-semibold text-[30px] sm:text-[36px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                    {{ $heading }}@if ($accentWord) <span class="text-[#E5652F]">{{ $accentWord }}</span>@endif
                </h2>
            </div>
            @if ($description)
                <p class="font-jakarta text-[15.5px] leading-[1.6] text-[#262722]/75 max-w-[44ch]">
                    {{ $description }}
                </p>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 lg:gap-x-16 border-t border-[#888889]/[0.18]">
            @foreach ($items as $idx => $item)
                @php
                    $num = $item['num'] ?? str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                @endphp
                <div data-reveal style="--stagger: {{ $idx % 4 }};" class="py-7 border-b border-[#888889]/[0.18] flex items-start gap-5">
                    <span class="font-jakarta font-semibold text-[13px] text-[#A83300] tabular-nums pt-1 w-6 shrink-0" aria-hidden="true">{{ $num }}</span>
                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[20px] leading-[1.25] tracking-[-0.015em] text-[#24252C]">{{ $item['title'] }}</h3>
                        <p class="font-jakarta text-[15px] leading-[1.65] text-[#262722]/75">{{ $item['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@props([
    'heading',
    'steps' => [],
    'note' => null,
    'eyebrow' => 'How we deliver',
])
@php
    $colsClass = count($steps) === 4
        ? 'sm:grid-cols-2 lg:grid-cols-4'
        : 'sm:grid-cols-2 lg:grid-cols-3';
@endphp
<section class="py-16 lg:py-20 px-6 bg-[#24252C] text-white border-b border-white/[0.08]">
    <div class="max-w-7xl mx-auto flex flex-col gap-10 lg:gap-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 lg:gap-8">
            <div class="flex flex-col gap-2 max-w-2xl">
                <span class="font-jakarta font-medium text-[14px] text-[#E5652F]">{{ $eyebrow }}</span>
                <h2 data-reveal class="font-display font-semibold text-[30px] sm:text-[36px] leading-[1.08] tracking-[-0.03em] text-white text-balance">
                    {{ $heading }}
                </h2>
            </div>
            @if ($note)
                <p class="font-jakarta text-[13.5px] leading-[1.55] text-white/65 max-w-[44ch]">
                    {{ ltrim(rtrim($note, ')'), '(') }}
                </p>
            @endif
        </div>

        <div class="grid grid-cols-1 {{ $colsClass }} gap-x-10 gap-y-10">
            @foreach ($steps as $idx => $step)
                @php
                    $num = $step['num'] ?? str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                @endphp
                <div data-reveal style="--stagger: {{ $idx }};" class="pt-6 border-t border-white/[0.14] flex flex-col gap-2.5">
                    <span class="font-jakarta font-semibold text-[13px] text-[#E5652F] tabular-nums">{{ $num }}</span>
                    <h3 class="font-display font-semibold text-[19px] leading-[1.25] tracking-[-0.015em] text-white">{{ $step['title'] }}</h3>
                    <p class="font-jakarta text-[14.5px] leading-[1.6] text-white/75">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

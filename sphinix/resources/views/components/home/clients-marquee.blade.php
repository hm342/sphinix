@props([
    'row1' => null,
    'row2' => null,
    'clientsCount' => '150+',
])
@php
    $row1Collection = collect($row1 ?? []);
    $row2Collection = collect($row2 ?? []);

    $padTrack = static function ($items) {
        if ($items->isEmpty()) {
            return collect();
        }
        $filled = collect();
        while ($filled->count() < 8) {
            foreach ($items as $item) {
                $filled->push($item);
            }
        }
        return $filled;
    };

    $row1Items = $padTrack($row1Collection);
    $row2Items = $padTrack($row2Collection);
@endphp
<section id="client-family" class="py-20 px-6 bg-white border-b border-[#888889]/[0.16] overflow-x-clip">
    <div class="max-w-7xl mx-auto flex flex-col gap-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="flex flex-col gap-2.5 max-w-2xl">
                <span class="font-jakarta font-medium text-[14.5px] text-[#262722]/80">Global Partnerships</span>
                <h2 class="font-display font-semibold tracking-[-0.03em] text-[34px] sm:text-[42px] leading-[1.08] text-[#24252C] text-balance">
                    Worked with <span class="text-[#E5652F] tabular-nums">{{ $clientsCount }}</span> businesses.
                </h2>
                <p class="font-jakarta text-[15.5px] leading-[1.6] text-[#262722]/75">
                    Over 9+ years, Sphinix Marketing has worked with businesses across 15+ industries on websites, social media, search, and paid ads.
                </p>
            </div>

            <div class="flex items-center shrink-0">
                <a href="{{ route('work.index') }}" class="inline-flex items-center gap-2 font-display font-semibold text-[15px] text-[#E5652F] hover:text-[#24252C] transition-colors whitespace-nowrap">
                    <span>Explore portfolio</span>
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>

        <div class="flex flex-col gap-8 py-2">
            @if ($row1Items->isNotEmpty())
                <!-- Row 1: Left to Right Carousel -->
                <div class="client-marquee-mask overflow-hidden">
                    <div id="client-track-1" class="client-marquee-ltr flex w-max">
                        @for ($copy = 0; $copy < 2; $copy++)
                            <div class="flex items-center gap-12 sm:gap-16 pr-12 sm:pr-16 shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                                @foreach ($row1Items as $item)
                                    @include('components.home.partials.client-logo-card', ['item' => $item, 'isDuplicate' => $copy === 1])
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>
            @endif

            @if ($row2Items->isNotEmpty())
                <!-- Row 2: Right to Left Carousel -->
                <div class="client-marquee-mask overflow-hidden">
                    <div id="client-track-2" class="client-marquee-rtl flex w-max">
                        @for ($copy = 0; $copy < 2; $copy++)
                            <div class="flex items-center gap-12 sm:gap-16 pr-12 sm:pr-16 shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                                @foreach ($row2Items as $item)
                                    @include('components.home.partials.client-logo-card', ['item' => $item, 'isDuplicate' => $copy === 1])
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

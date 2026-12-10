@props([
    'services' => [],
])
<section id="services" class="py-20 lg:py-24 px-6 bg-white border-b border-[#888889]/[0.16] overflow-x-clip" aria-label="Our Services">
    <div class="max-w-7xl mx-auto flex flex-col gap-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-2 max-w-2xl">
                <span class="font-jakarta font-medium text-[14.5px] text-[#262722]/75">Full-Service Capabilities</span>
                <h2 class="font-display font-semibold text-[34px] sm:text-[42px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                    Eight core disciplines, <span class="text-[#E5652F]">one unified team.</span>
                </h2>
            </div>

            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 font-display font-semibold text-[15px] text-[#E5652F] hover:text-[#24252C] transition-colors whitespace-nowrap shrink-0">
                <span>All services</span>
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <!-- Seamless Continuous Loop Track (pauses on hover/focus) -->
        <div class="services-marquee-mask client-marquee-mask overflow-hidden py-1 -my-1">
            <div id="services-track" class="services-marquee-track flex w-max">
                @for ($copy = 0; $copy < 2; $copy++)
                    <div class="flex items-stretch gap-5 pr-5 shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                        @foreach ($services as $svc)
                            <a href="{{ $svc->public_href }}"
                               @if($copy === 1) tabindex="-1" @endif
                               class="service-carousel-card group w-[275px] sm:w-[295px] lg:w-[310px] shrink-0 bg-white border border-[#888889]/[0.16] rounded-[16px] overflow-hidden flex flex-col justify-between focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                                <div class="h-[155px] sm:h-[165px] w-full overflow-hidden bg-[rgba(154,146,119,0.08)]">
                                    <img src="{{ $svc->image_url }}"
                                         alt="{{ $copy === 0 ? ($svc->alt ?: $svc->title) : '' }}"
                                         class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]"
                                         loading="lazy"
                                         decoding="async">
                                </div>
                                <div class="p-5 flex flex-col justify-between gap-4 flex-1">
                                    <div class="flex flex-col gap-2">
                                        <span class="font-jakarta text-[11px] font-semibold tracking-[0.06em] text-[#262722]/65 uppercase">{{ $svc->eyebrow }}</span>
                                        <h3 class="font-display font-semibold text-[19px] leading-[1.22] tracking-[-0.02em] text-[#24252C]">{{ $svc->card_title }}</h3>
                                        <p class="font-jakarta text-[13.5px] leading-[1.55] text-[#262722]/75">{{ $svc->short_desc }}</p>
                                        <div class="pt-0.5 flex flex-wrap gap-1.5">
                                            @foreach ($svc->chips ?? [] as $chip)
                                                <span class="px-2.5 py-0.5 rounded-full bg-[rgba(154,146,119,0.1)] text-[#24252C]/80 font-jakarta font-medium text-[11.5px]">{{ $chip }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="pt-0.5">
                                        <div class="service-carousel-action w-full h-[42px] px-4 rounded-[10px] bg-[rgba(154,146,119,0.1)] group-hover:bg-[#E5652F] flex items-center justify-between transition-colors duration-200">
                                            <span class="service-carousel-cta font-display font-semibold text-[13.5px] text-[#24252C] group-hover:text-white transition-colors">{{ $svc->cta_card }}</span>
                                            <span class="service-carousel-arrow material-symbols-outlined text-[16px] text-[#24252C] group-hover:text-white transition-colors" aria-hidden="true">arrow_forward</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>

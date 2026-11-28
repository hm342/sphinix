@props([
    'testimonials' => null,
])
@php
    $items = collect($testimonials ?? []);
    $first = $items->first();
    $payload = $items->map(static fn ($t) => [
        'quote' => $t->quote,
        'author' => $t->author_name,
        'role' => $t->author_role,
    ])->values();
@endphp
@if ($items->isNotEmpty())
<section class="py-20 lg:py-24 px-6 bg-[rgba(154,146,119,0.08)] border-b border-[#888889]/[0.16]">
    <div id="testimonial-carousel"
         data-testimonials='@json($payload)'
         class="max-w-6xl mx-auto bg-white rounded-[28px] p-8 sm:p-12 lg:p-16 flex flex-col items-center text-center gap-8"
         aria-roledescription="carousel"
         aria-label="Client testimonials">
        <div class="flex flex-col items-center gap-2.5">
            <span class="font-jakarta font-medium text-[14.5px] text-[#262722]/75">Client Reviews</span>
            <h2 class="font-display font-semibold tracking-[-0.03em] text-[32px] sm:text-[40px] leading-[1.08] text-[#24252C] text-balance">
                What clients say <span class="text-[#E5652F]">about working with us.</span>
            </h2>
        </div>

        <!-- Contained Pill-Track Category Switcher -->
        <div class="inline-flex flex-wrap items-center justify-center gap-1 p-1.5 rounded-[20px] bg-[rgba(154,146,119,0.08)]" role="tablist" aria-label="Client review themes">
            @foreach ($items as $idx => $item)
                <button type="button"
                        role="tab"
                        aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                        data-tab="{{ $idx }}"
                        class="testimonial-tab px-4 py-1.5 rounded-[14px] font-jakarta font-semibold text-[13.5px] {{ $idx === 0 ? 'bg-[#E5652F] text-white' : 'text-[#24252C]/80 hover:text-[#24252C]' }} transition-colors duration-150">
                    {{ $item->tab_label }}
                </button>
            @endforeach
        </div>

        <!-- Active Review Highlight -->
        <div class="w-full flex items-center justify-between gap-6">
            <button id="prev-testimonial" type="button" aria-label="Previous testimonial" class="hidden sm:inline-flex items-center justify-center w-12 h-12 rounded-full bg-[rgba(154,146,119,0.08)] text-[#24252C] hover:bg-[#E5652F] hover:text-white transition-colors duration-150 shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
            </button>

            <div id="testimonial-stage" aria-live="off" class="max-w-2xl mx-auto min-h-[140px] sm:min-h-[120px] flex flex-col items-center justify-center gap-5">
                <p id="testimonial-quote" class="font-jakarta text-[17px] sm:text-[18.5px] leading-[1.65] text-[#24252C] text-pretty">
                    {{ $first->quote }}
                </p>
                <div class="flex flex-col items-center gap-0.5">
                    <span id="testimonial-author" class="font-display font-semibold text-[17px] text-[#24252C]">{{ $first->author_name }}</span>
                    <span id="testimonial-role" class="font-jakarta text-[13.5px] text-[#262722]/70">{{ $first->author_role }}</span>
                </div>
            </div>

            <button id="next-testimonial" type="button" aria-label="Next testimonial" class="hidden sm:inline-flex items-center justify-center w-12 h-12 rounded-full bg-[rgba(154,146,119,0.08)] text-[#24252C] hover:bg-[#E5652F] hover:text-white transition-colors duration-150 shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
            </button>
        </div>

        <div class="flex items-center justify-center">
            <div class="flex items-center gap-1.5">
                @foreach ($items as $idx => $item)
                    <button type="button" data-tab-dot="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}" class="testimonial-dot w-6 h-1.5 rounded-full {{ $idx === 0 ? 'bg-[#E5652F]' : 'bg-[#888889]/25' }} transition-colors duration-150"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

@props([
    'featured' => null,
    'entries' => null,
])
@php
    $entries = collect($entries ?? []);
    $featuredUrl = $featured?->target_url ?? route('insights.index');
    $featuredCover = $featured?->cover_url ?? asset('images/insight_featured_cover.jpg');
    $featuredAlt = $featured?->cover_alt ?? 'Warm directional sunlight across dark architectural desk and editorial proofs';
    $featuredBadge = $featured ? 'Featured · ' . $featured->category_label : 'Featured Note';
    $featuredReadTime = $featured?->read_time ?? '5 min read';
    $featuredTitle = $featured?->title ?? 'Notes & Insights from Sphinix Studio';
    $featuredExcerpt = $featured?->excerpt ?? 'Practical field notes documenting what actually changes ad spend efficiency, search indexing, and conversion follow-up.';
    $featuredCta = $featured?->cta_label ?: 'Read Featured Note';
@endphp
<section id="insights" class="py-20 lg:py-24 px-6 bg-white border-b border-[#888889]/[0.16]">
    <div class="max-w-7xl mx-auto flex flex-col gap-12">

        <!-- Ohio Editorial Insights Header -->
        <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-8 border-b border-[#888889]/[0.16]">
            <div class="flex flex-col gap-2 max-w-xl">
                <span class="font-jakarta font-medium text-[14.5px] text-[#262722]/75">Studio Notes &amp; Guides</span>
                <h2 class="font-display font-semibold text-[34px] sm:text-[42px] lg:text-[46px] leading-[1.04] tracking-[-0.035em] text-[#24252C]">
                    Our <span class="text-[#E5652F]">Insights.</span>
                </h2>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-5 shrink-0">
                <p class="font-jakarta text-[14.5px] leading-[1.6] text-[#262722]/75 max-w-[38ch]">
                    Field notes documenting what actually changes ad spend efficiency, search indexing, and conversion follow-up.
                </p>
                <a href="{{ route('insights.index') }}" class="inline-flex items-center justify-center gap-2 h-[44px] px-5 rounded-[10px] bg-[#EDEAE4]/80 hover:bg-[#24252C] text-[#24252C] hover:text-white font-display font-semibold text-[14.5px] transition-colors shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                    <span>Read All Insights</span>
                </a>
            </div>
        </div>

        <!-- Two-Column Journal Spread -->
        <div id="insights-spread" class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-stretch">

            <!-- Left Column: Curated Editorial Article Index -->
            <div id="insights-list" class="lg:col-span-7 flex flex-col justify-between gap-6">
                <div class="flex flex-col divide-y divide-[#888889]/[0.16] border-b border-[#888889]/[0.16]">
                    @forelse ($entries as $entry)
                        @php
                            $badge = $entry->category_label;
                        @endphp
                        <a href="{{ $entry->target_url }}"
                           data-insight-key="{{ $entry->slug }}"
                           data-badge="{{ $badge }}"
                           data-read-time="{{ $entry->read_time }}"
                           data-title="{{ $entry->title }}"
                           data-desc="{{ $entry->excerpt }}"
                           data-cta="{{ $entry->cta_label ?: 'Read Note' }}"
                           data-img="{{ $entry->cover_url }}"
                           data-alt="{{ $entry->cover_alt ?: $entry->title }}"
                           class="journal-row group py-7 pl-4 sm:pl-5 pr-2 flex flex-col sm:flex-row sm:items-start justify-between gap-4 sm:gap-7 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                            <div class="journal-date-slot relative shrink-0 sm:w-[144px] sm:min-h-[106px] flex items-start">
                                <span class="journal-date-label pt-0.5 font-jakarta text-[12.5px] sm:text-[13px] tracking-[0.01em] text-[#262722]/70">
                                    {{ $entry->formatted_date }}
                                </span>
                                <div class="journal-row-thumb hidden sm:block pointer-events-none rounded-[12px] overflow-hidden border border-[#888889]/[0.2] bg-[#24252C]" aria-hidden="true">
                                    <img src="{{ $entry->cover_url }}" alt="" class="w-full h-full object-cover" loading="lazy" decoding="async">
                                </div>
                            </div>

                            <div class="flex flex-col gap-2.5 min-w-0 flex-1">
                                <h3 class="journal-title font-display font-semibold text-[19px] sm:text-[21px] leading-[1.22] tracking-[-0.02em] text-[#24252C]">
                                    {{ $entry->title }}
                                </h3>
                                <p class="font-jakarta text-[14.5px] leading-[1.58] text-[#262722]/75 max-w-[46ch]">
                                    {{ $entry->excerpt }}
                                </p>
                                <div class="pt-1 flex flex-wrap items-center gap-2">
                                    <span class="px-3 py-1 rounded-full bg-[rgba(154,146,119,0.12)] text-[#24252C] font-jakarta font-medium text-[12px]">{{ $entry->category_label }}</span>
                                    <span class="px-3 py-1 rounded-full bg-[rgba(154,146,119,0.12)] text-[#262722]/75 font-jakarta font-medium text-[12px]">{{ $entry->read_time }}</span>
                                </div>
                            </div>

                            <span class="journal-arrow-box hidden sm:flex w-9 h-9 rounded-[10px] border border-[#888889]/[0.2] bg-white text-[#24252C] items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                                <span class="journal-arrow-icon material-symbols-outlined text-[17px]">north_east</span>
                            </span>
                        </a>
                    @empty
                        <div class="py-12 text-center font-jakarta text-[15px] text-[#262722]/75">
                            New field notes and studio insights will appear here shortly.
                        </div>
                    @endforelse
                </div>

                <!-- Editorial Footer Strip -->
                <div class="hidden lg:flex items-center justify-between gap-4 pt-2">
                    <span class="font-jakarta text-[12px] text-[#262722]/60">
                        Hover any entry to preview cover
                    </span>
                    <button type="button" id="insight-reset-featured" class="font-jakarta font-semibold text-[12px] uppercase tracking-[0.06em] text-[#24252C] hover:text-[#E5652F] border-b border-[#24252C]/40 hover:border-[#E5652F] pb-0.5 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                        Featured Cover
                    </button>
                </div>
            </div>

            <!-- Right Column: Rounded Featured Metro Card (Ohio Demo27 Layout-2 Match) -->
            <div class="lg:col-span-5 flex">
                <a id="insight-featured-card"
                   href="{{ $featuredUrl }}"
                   data-default-href="{{ $featuredUrl }}"
                   data-featured-badge="{{ $featuredBadge }}"
                   data-featured-readtime="{{ $featuredReadTime }}"
                   data-featured-kicker="Editorial Cover"
                   data-featured-title="{{ $featuredTitle }}"
                   data-featured-desc="{{ $featuredExcerpt }}"
                   data-featured-cta="{{ $featuredCta }}"
                   data-featured-alt="{{ $featuredAlt }}"
                   class="group relative w-full min-h-[430px] sm:min-h-[490px] lg:min-h-[540px] bg-[#24252C] rounded-[20px] overflow-hidden flex flex-col justify-between focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] focus-visible:ring-offset-2">
                    <img id="insight-cover-primary" src="{{ $featuredCover }}" data-featured-src="{{ $featuredCover }}" alt="{{ $featuredAlt }}" class="journal-cover-img absolute inset-0 w-full h-full object-cover object-center opacity-100" loading="lazy" decoding="async">
                    <img id="insight-cover-secondary" src="{{ $featuredCover }}" alt="" aria-hidden="true" class="journal-cover-img absolute inset-0 w-full h-full object-cover object-center opacity-0 pointer-events-none" loading="lazy" decoding="async">

                    <div class="pointer-events-none absolute inset-0" style="background: linear-gradient(360deg, rgba(17, 16, 19, 0.88) 0%, rgba(17, 16, 19, 0.56) 46%, rgba(17, 16, 19, 0.14) 80%, rgba(17, 16, 19, 0.28) 100%);"></div>

                    <div class="relative z-10 p-6 sm:p-8 flex items-center justify-between gap-4">
                        <span id="insight-stage-badge" class="px-3.5 py-1.5 rounded-full bg-[#E5652F] text-white font-jakarta font-semibold text-[11.5px] uppercase tracking-[0.06em]">
                            {{ $featuredBadge }}
                        </span>
                        <span id="insight-stage-readtime" class="font-jakarta text-[12px] text-white/90 bg-black/45 backdrop-blur-sm px-3 py-1 rounded-full">
                            {{ $featuredReadTime }}
                        </span>
                    </div>

                    <div id="insight-stage-body" class="journal-stage-body relative z-10 p-6 sm:p-8 lg:p-10 flex flex-col gap-4">
                        <div class="flex items-center gap-3">
                            <span class="journal-accent-rule h-[2px] bg-[#E5652F] inline-block" aria-hidden="true"></span>
                            <span id="insight-stage-kicker" class="font-jakarta font-medium text-[12px] uppercase tracking-[0.08em] text-[#FFA27A]">Editorial Cover</span>
                        </div>

                        <h3 id="insight-stage-title" class="font-display font-semibold text-[24px] sm:text-[28px] lg:text-[31px] leading-[1.12] tracking-[-0.025em] text-white text-balance">
                            {{ $featuredTitle }}
                        </h3>

                        <p id="insight-stage-desc" class="font-jakarta text-[15px] leading-[1.6] text-white/80 max-w-[44ch]">
                            {{ $featuredExcerpt }}
                        </p>

                        <div class="pt-4 mt-1 border-t border-white/20 flex items-center justify-between gap-4">
                            <span id="insight-stage-cta" class="font-display font-semibold text-[14.5px] text-white">
                                {{ $featuredCta }}
                            </span>
                            <span class="w-10 h-10 rounded-[10px] bg-[#E5652F] text-white flex items-center justify-center shrink-0" aria-hidden="true">
                                <span class="journal-card-arrow material-symbols-outlined text-[18px]">arrow_forward</span>
                            </span>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</section>

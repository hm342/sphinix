@php
    $pillars = [
        ['key' => 'why', 'label' => 'WHY', 'active' => true],
        ['key' => 'how', 'label' => 'HOW', 'active' => false],
        ['key' => 'what', 'label' => 'WHAT', 'active' => false],
        ['key' => 'who', 'label' => 'WHO', 'active' => false],
    ];
    $filterTabs = [
        ['key' => 'all', 'label' => 'All', 'href' => route('insights.index')],
        ['key' => 'ads', 'label' => 'Paid Ads', 'href' => '#category-ads'],
        ['key' => 'seo', 'label' => 'SEO & Organic', 'href' => '#category-seo'],
        ['key' => 'strategy', 'label' => 'Strategy & Systems', 'href' => '#category-strategy'],
    ];
@endphp
<x-layouts.app
    title="Insights & Articles — Sphinix Marketing | Growth Playbooks"
    description="Notes from Sphinix Marketing on Google Ads, Meta Ads, SEO, and WhatsApp business workflows."
    og-image="images/insight_featured_cover.jpg"
    og-image-alt="Sphinix Marketing studio notes and growth insights"
    active-nav="insights"
    main-class="flex-1 relative">

    <!-- Zero-JS URL Fragment Filter Targets -->
    <span id="category-ads" class="filter-target" aria-hidden="true"></span>
    <span id="category-seo" class="filter-target" aria-hidden="true"></span>
    <span id="category-strategy" class="filter-target" aria-hidden="true"></span>

    <!-- Proper Editorial Insights Hero + Framed Social Panga Careers Interactive Manifesto -->
    <section class="hero-canvas pt-[124px] sm:pt-[136px] pb-16 lg:pb-20 px-6 border-b border-[#888889]/[0.16] overflow-x-clip">
        <div class="max-w-7xl mx-auto flex flex-col gap-10 lg:gap-12">
            <!-- Structured Intro Header -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 items-end">
                <div class="lg:col-span-7 flex flex-col gap-3">
                    <span class="hero-pose-1 font-jakarta font-medium text-[14.5px] text-[#262722]/75">Studio Journal &amp; Growth Playbooks</span>
                    <h1 class="hero-pose-1 font-display font-semibold text-[40px] sm:text-[52px] lg:text-[62px] leading-[1.02] tracking-[-0.04em] text-[#24252C] text-balance">
                        Notes &amp; Insights <span class="text-[#E5652F]">from our studio.</span>
                    </h1>
                </div>
                <div class="hero-pose-2 lg:col-span-5 flex flex-col items-start lg:items-end gap-4">
                    <p class="font-jakarta text-[16px] leading-[1.65] text-[#262722]/80 lg:text-right max-w-[44ch]">
                        Practical field notes from our Bhavnagar team on paid acquisition, technical SEO, and WhatsApp automation workflows.
                    </p>
                    <a href="#articles-grid" class="inline-flex items-center gap-2 h-[44px] px-5 rounded-[10px] bg-[#24252C] hover:bg-[#E5652F] text-white font-display font-semibold text-[14.5px] transition-colors">
                        <span>Browse articles</span>
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_downward</span>
                    </a>
                </div>
            </div>

            <!-- Interactive Social Panga Careers-Inspired Manifesto Stage -->
            <div class="rounded-[24px] bg-[#E5652F] px-6 py-10 sm:px-10 sm:py-12 lg:px-14 lg:py-14 shadow-[0_24px_48px_-20px_rgba(229,101,47,0.38)]">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    <div id="pillar-stack" class="lg:col-span-6 flex flex-col items-start gap-1 sm:gap-2 min-w-0" role="group" aria-label="Insights focus areas">
                        @foreach ($pillars as $pillar)
                            <button type="button"
                                    data-pillar="{{ $pillar['key'] }}"
                                    aria-pressed="{{ $pillar['active'] ? 'true' : 'false' }}"
                                    class="pillar-word {{ $pillar['active'] ? 'is-active' : '' }} text-left uppercase select-none focus-visible:outline-none">
                                {{ $pillar['label'] }}
                            </button>
                        @endforeach
                    </div>

                    <div class="lg:col-span-6 lg:pl-4">
                        <div class="pillar-speech-card relative bg-white text-[#24252C] w-full max-w-[540px] lg:ml-auto min-h-[260px] sm:min-h-[340px] lg:min-h-[380px] p-8 sm:p-11 lg:p-12 flex flex-col justify-between gap-6">
                            <span id="pillar-pointer" class="hidden lg:block absolute -left-[19px]" style="top: 13%;" aria-hidden="true"></span>
                            <div class="flex flex-col gap-4">
                                <span class="font-jakarta font-semibold text-[12px] uppercase tracking-[0.08em] text-[#E5652F]">Editorial Philosophy</span>
                                <p id="pillar-desc" class="font-jakarta text-[17px] sm:text-[18.5px] lg:text-[19.5px] leading-[1.68] text-[#24252C] max-w-[38ch]" aria-live="polite">
                                    “We publish <strong>practical field notes</strong> instead of agency buzzwords—documenting what actually changes <strong>ad spend efficiency, search indexing, and conversion follow-up</strong>.”
                                </p>
                            </div>
                            <span class="font-jakarta text-[12.5px] text-[#262722]/65">Hover or select WHY, HOW, WHAT, or WHO</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Centered Title, Underlined Categories & Row List -->
    <section class="py-16 lg:py-20 px-6 bg-white">
        <div class="max-w-5xl mx-auto flex flex-col gap-10">
            <div class="flex flex-col items-center gap-6 text-center">
                <h2 class="font-display font-semibold text-[34px] sm:text-[42px] leading-[1.1] tracking-[-0.03em] text-[#24252C]">
                    Latest Insights
                </h2>

                <nav id="blog-filters" aria-label="Filter articles by category" class="flex flex-wrap items-center justify-center gap-x-8 gap-y-3">
                    @foreach ($filterTabs as $i => $tab)
                        <a href="{{ $tab['href'] }}"
                           data-blog-filter="{{ $tab['key'] }}"
                           @if($i === 0) aria-current="page" @endif
                           class="insight-pill pb-1.5 border-b-2 {{ $i === 0 ? 'border-[#E5652F] text-[#E5652F]' : 'border-transparent text-[#24252C] hover:text-[#E5652F]' }} font-display font-semibold text-[15px] transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] focus-visible:ring-offset-4">
                            {{ $tab['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <!-- Horizontal Insights Row List -->
            <div id="articles-grid" class="flex flex-col divide-y divide-[#888889]/[0.2] border-t border-b border-[#888889]/[0.2]" aria-live="polite">
                @forelse ($articles as $article)
                    <div data-category="{{ $article->category }}" class="article-card insight-row py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-8">
                        <div class="flex flex-col gap-1.5 min-w-0">
                            <h3 class="insight-row-title font-display font-semibold text-[19px] sm:text-[21px] leading-[1.3] text-[#24252C]">
                                <a href="{{ $article->target_url }}" class="hover:text-[#E5652F] transition-colors">{{ $article->title }}</a>
                            </h3>
                            <p class="font-jakarta text-[14px] text-[#262722]/75">
                                {{ $article->category_label }} · {{ $article->author_name }} · {{ $article->formatted_date }} · {{ $article->read_time }}
                            </p>
                        </div>
                        <a href="{{ $article->target_url }}" class="inline-flex items-center justify-center gap-3 h-[44px] px-5 rounded-[10px] bg-[#E5652F] hover:bg-[#24252C] text-white font-display font-semibold text-[14px] transition-colors shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] focus-visible:ring-offset-2">
                            <span>Read Article</span>
                            <span class="w-5 h-5 rounded-full border border-white/50 flex items-center justify-center" aria-hidden="true">
                                <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                            </span>
                        </a>
                    </div>
                @empty
                    <p class="py-10 text-center font-jakarta text-[15px] text-[#262722]/75">No insights published yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    <x-section-cta
        variant="dark"
        title="Want this applied to your account?"
        primary-label="Book a call"
        :primary-href="route('contact.show')" />

</x-layouts.app>

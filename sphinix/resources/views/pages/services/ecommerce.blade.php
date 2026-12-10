@php
    $servicesList = [
        ['num' => '01', 'title' => 'Account Setup & Approval', 'desc' => 'Seller verification, brand registry assistance, tax/compliance setup, and category approvals across marketplaces.'],
        ['num' => '02', 'title' => 'Catalog & Category Management', 'desc' => 'Clean SKU structuring, variation families, pricing sync, and inventory hygiene across channels.'],
        ['num' => '03', 'title' => 'Product Listing & Optimization', 'desc' => 'Benefit-led product titles, scannable bullet points, and high-resolution lifestyle & infographic slides.'],
        ['num' => '04', 'title' => 'Keyword Research & SEO', 'desc' => 'Buyer search-term research and backend search tag structuring so products rank organically in marketplace search.'],
        ['num' => '05', 'title' => 'A+ Content & Enhanced Listings', 'desc' => 'Rich visual comparison charts, brand story modules, and deep feature banners that boost detail-page conversion.'],
        ['num' => '06', 'title' => 'Brand Store Design & Setup', 'desc' => 'Dedicated multi-category marketplace storefronts designed to showcase your full product line clearly.'],
        ['num' => '07', 'title' => 'Sponsored Ads & Promotions', 'desc' => 'Sponsored Product, Sponsored Brand, lightning deals, and coupon campaigns calibrated for profitable ACOS.'],
        ['num' => '08', 'title' => 'Account & Operations Management', 'desc' => 'Day-to-day account health checks, suppressed listing fixes, claim support, and performance reviews.'],
    ];
    $marketplaces = [
        ['key' => 'amazon', 'name' => 'Amazon', 'badge' => 'A'],
        ['key' => 'flipkart', 'name' => 'Flipkart', 'badge' => 'F'],
        ['key' => 'jiomart', 'name' => 'JioMart', 'badge' => 'J'],
        ['key' => 'meesho', 'name' => 'Meesho', 'badge' => 'M'],
        ['key' => 'etsy', 'name' => 'Etsy', 'badge' => 'E'],
        ['key' => 'nykaa', 'name' => 'Nykaa', 'badge' => 'N'],
    ];
    $steps = [
        ['num' => '01', 'title' => 'Account Setup & Audit', 'desc' => 'Review current catalog structure, suppressed SKUs, brand approvals, and account health metrics.'],
        ['num' => '02', 'title' => 'Product Research & Listing', 'desc' => 'Map high-volume marketplace keywords and publish clean titles, attributes, and backend search terms.'],
        ['num' => '03', 'title' => 'Content & Image Optimization', 'desc' => 'Create infographic product slides, A+ comparison modules, and branded storefront layouts.'],
        ['num' => '04', 'title' => 'Launch & Monitoring', 'desc' => 'Activate Sponsored Product campaigns, promotional coupons, and inventory pacing checks.'],
        ['num' => '05', 'title' => 'Reporting & Growth', 'desc' => 'Track conversion rate, ad spend efficiency (ACOS/ROAS), and expand winning SKUs across portals.'],
    ];
@endphp
<x-layouts.app
    title="E-commerce Management — Sphinix Marketing | Marketplace Growth"
    description="End-to-end e-commerce management on Amazon, Flipkart, JioMart, Meesho, Etsy, and Nykaa: catalogs, A+ content, brand stores, and sponsored ads."
    active-nav="services">

    <x-services.hero
        service-num="06"
        service-name="E-Commerce Management"
        headline="Marketplace growth managed"
        accent-word="end to end."
        description="We manage your online stores end to end so you can focus on growing your business."
        cta-label="Scale Your Store"
        tools-summary="Amazon · Flipkart · JioMart · Meesho · Etsy · Nykaa"
        image="images/svc_06_ecommerce.jpg"
        image-alt="E-commerce catalog management, A+ content, and marketplace growth illustration" />

    <!-- Deliverables -->
    <section class="py-20 px-6 bg-[#FFFFFF] border-b border-[#E4E4E7]">
        <div class="max-w-7xl mx-auto flex flex-col gap-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="flex flex-col gap-2 max-w-2xl">
                    <span class="font-jakarta text-[11.5px] font-semibold uppercase tracking-[0.08em] text-[#A83300]">Marketplace Operations</span>
                    <h2 data-reveal class="font-display font-bold text-[30px] sm:text-[36px] leading-[1.12] tracking-[-0.025em] text-[#18181B]">
                        Eight pillars of marketplace management.
                    </h2>
                </div>
                <p class="font-body text-[15px] text-[#52525B] max-w-md">
                    Selling online is more than just listing products—we optimize every aspect of your presence to maximize visibility and revenue.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 lg:gap-x-16 border-t border-[#D4D0C8]">
                @foreach ($servicesList as $idx => $item)
                    <div data-reveal style="--stagger: {{ $idx % 4 }};" class="py-7 border-b border-[#D4D0C8] flex flex-col gap-2">
                        <h3 class="font-title font-bold text-[21px] text-[#18181B]">{{ $item['title'] }}</h3>
                        <p class="font-body text-[15px] leading-[1.6] text-[#52525B]">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Marketplaces Band -->
    <section id="marketplaces-band" class="py-16 lg:py-20 px-6 bg-[#F7F6F4] border-b border-[#888889]/[0.16]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-5 flex flex-col gap-3">
                <span class="font-jakarta font-medium text-[14px] text-[#A83300]">Marketplace Channels</span>
                <h2 class="font-display font-semibold text-[30px] sm:text-[36px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                    Marketplaces we work on.
                </h2>
                <p class="font-jakarta text-[15.5px] leading-[1.6] text-[#262722]/75 max-w-[42ch] pt-1">
                    From onboarding and brand store setup to sponsored keyword bidding across major Indian and global portals.
                </p>
            </div>

            <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach ($marketplaces as $mp)
                    <div class="group flex items-center gap-3 px-4 py-3.5 rounded-[12px] bg-white border border-[#888889]/[0.18] hover:border-[#E5652F]/55 hover:bg-[#FFF9F6] transition-[border-color,background-color] duration-150">
                        <span class="w-9 h-9 rounded-[8px] bg-[#F7F6F4] border border-[#888889]/[0.14] group-hover:bg-white group-hover:border-[#E5652F]/35 flex items-center justify-center shrink-0 font-display font-bold text-[15px] text-[#24252C] group-hover:text-[#A83300] transition-colors duration-150" aria-hidden="true">
                            @if ($mp['key'] === 'amazon')
                                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M8.5 14.5V9.8a3.5 3.5 0 0 1 7 0v4.7"/>
                                    <path d="M8.5 12h7"/>
                                    <path d="M4.5 17.5c4.5 2.7 10.5 2.7 15 0"/>
                                    <path d="M17.5 16.5l2.5.8-.9 2.4"/>
                                </svg>
                            @elseif ($mp['key'] === 'flipkart')
                                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 8h12l-1 12H7L6 8z"/>
                                    <path d="M9 8V6a3 3 0 0 1 6 0v2"/>
                                    <path d="M10.5 12.5h3.5M10.5 12.5v4M10.5 14.5h2.5"/>
                                </svg>
                            @elseif ($mp['key'] === 'jiomart')
                                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="19" r="1.4"/>
                                    <circle cx="17" cy="19" r="1.4"/>
                                    <path d="M3 5h2.5l2.1 10.2a1.5 1.5 0 0 0 1.5 1.2h8.2a1.5 1.5 0 0 0 1.4-1.1L20 8.5H6.3"/>
                                </svg>
                            @elseif ($mp['key'] === 'meesho')
                                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 17V9.5a2.5 2.5 0 0 1 5 0V17"/>
                                    <path d="M10 11.5a2.5 2.5 0 0 1 5 0V17"/>
                                    <path d="M15 11.5a2 2 0 0 1 4 0V17"/>
                                </svg>
                            @elseif ($mp['key'] === 'etsy')
                                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16.5 6.5H8.5v11h8"/>
                                    <path d="M8.5 12h6"/>
                                </svg>
                            @else
                                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 18V6l10 12V6"/>
                                </svg>
                            @endif
                        </span>
                        <span class="font-jakarta font-semibold text-[14.5px] leading-[1.3] text-[#24252C]">
                            {{ $mp['name'] }}
                        </span>
                    </div>
                @endforeach

                <a href="{{ route('contact.show') }}"
                   class="col-span-2 sm:col-span-3 group flex items-center justify-between gap-3 px-4 py-3.5 rounded-[12px] bg-white/80 border border-dashed border-[#888889]/[0.35] hover:border-solid hover:border-[#E5652F]/60 hover:bg-white transition-[border-color,background-color] duration-150">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-[8px] bg-[#F7F6F4] group-hover:bg-[#FFF7F2] flex items-center justify-center shrink-0 text-[#A83300] transition-colors duration-150" aria-hidden="true">
                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 9l1.5-4.5h13L20 9"/>
                                <path d="M4 9a2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 6 0 2.5 2.5 0 0 0 5 0"/>
                                <path d="M5 11.5V19h14v-7.5"/>
                                <path d="M9.5 19v-4.5h5V19"/>
                            </svg>
                        </span>
                        <span class="font-jakarta font-semibold text-[13.5px] sm:text-[14.5px] leading-[1.3] text-[#24252C]">
                            &amp; More Marketplaces
                        </span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 font-jakarta font-medium text-[13px] text-[#A83300] group-hover:text-[#24252C] transition-colors shrink-0">
                        <span class="hidden sm:inline">Ask about your portal</span>
                        <span class="sm:hidden">Inquire</span>
                        <svg class="w-4 h-4 transition-transform duration-150 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <x-services.process-band
        heading="The 5-step marketplace growth process."
        :steps="$steps"
        note="(Note: Listing and optimization process may vary depending on marketplace policies and product category requirements.)" />

    <x-services.other-services current-slug="ecommerce" />

    <x-section-cta
        variant="warm"
        title="Want to improve marketplace rankings and conversions?"
        description="Share your seller storefront or SKU count and our e-commerce team will map the next steps."
        primary-label="Scale Your Store"
        :primary-href="route('contact.show')" />

</x-layouts.app>

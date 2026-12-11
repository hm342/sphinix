@php
    $campaignTypes = [
        ['num' => '01', 'title' => 'Search Ads', 'desc' => 'High-intent keyword targeting when buyers actively search for your products or services on Google.'],
        ['num' => '02', 'title' => 'Display Ads', 'desc' => 'Visual banner campaigns across news sites, blogs, and partner placements to keep your brand top-of-mind.'],
        ['num' => '03', 'title' => 'Video Ads', 'desc' => 'Skippable and in-stream YouTube video placements engineered to capture attention and prompt inquiries.'],
        ['num' => '04', 'title' => 'Gmail Ads', 'desc' => 'Targeted inbox placements reaching decision-makers directly inside Promotions and Social tabs.'],
        ['num' => '05', 'title' => 'App Installs Ads', 'desc' => 'Universal app campaigns built to grow Android and iOS installs with tracked cost-per-install.'],
        ['num' => '06', 'title' => 'Shopping Ads', 'desc' => 'Product feed ads showcasing prices, photos, and availability right at the top of commercial searches.'],
        ['num' => '07', 'title' => 'Remarketing Ads', 'desc' => 'Follow-up ads re-engaging past website visitors and cart abandoners until they convert.'],
        ['num' => '08', 'title' => 'Dynamic Ads', 'desc' => 'Automated ad headlines and landing pages matched dynamically to real-time user search queries.'],
    ];
    $benefits = [
        ['title' => 'Maximise Leads', 'desc' => 'Capture high-intent phone calls, consultation requests, and WhatsApp inquiries from active buyers.'],
        ['title' => 'Increase Online Sales', 'desc' => 'Scale Shopping and Search campaigns around high-margin products with tight ROAS monitoring.'],
        ['title' => 'Drive In-Store Foot Traffic', 'desc' => 'Connect local search intent and Google Maps extensions to nearby showroom or clinic visits.'],
        ['title' => 'Show Your Brand to More People', 'desc' => 'Expand reach across Search, Display, and YouTube with structured audience segmentation.'],
    ];
    $tools = ['Google Analytics', 'Google Ads', 'Adalysis', 'SpyFu', '& More Tools'];
    $steps = [
        ['num' => '01', 'title' => 'Goals Setting', 'desc' => 'Define lead cost targets, conversion tracking events, and geographic boundaries before launch.'],
        ['num' => '02', 'title' => 'Keyword Research', 'desc' => 'Build commercial keyword clusters alongside clean negative-keyword lists to block wasted spend.'],
        ['num' => '03', 'title' => 'Campaign Setup', 'desc' => 'Structure ad groups, responsive search copy, extensions, and conversion pixel verification.'],
        ['num' => '04', 'title' => 'Budget & Optimization', 'desc' => 'Adjust daily budgets, bid strategies, and search term exclusions based on live performance.'],
        ['num' => '05', 'title' => 'Monitoring & Reporting', 'desc' => 'Deliver regular campaign metrics covering clicks, cost per lead, conversions, and next actions.'],
    ];
@endphp
<x-layouts.app
    title="Google Ads Management — Sphinix Marketing | Performance Campaigns"
    description="Search, Display, Video, Gmail, App Installs, Shopping, Remarketing, and Dynamic Google Ads managed by Sphinix Marketing."
    og-image="images/svc_03_ads.jpg"
    og-image-alt="Google Ads Management by Sphinix Marketing"
    :structured-data="[
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Google Ads Management',
        'provider' => ['@type' => 'Organization', 'name' => 'Sphinix Marketing'],
        'areaServed' => ['Bhavnagar', 'Gujarat', 'India'],
        'url' => route('services.google-ads'),
    ]"
    active-nav="services">

    <x-services.hero
        service-num="03"
        service-name="Google Ads"
        headline="Google Ads built to"
        accent-word="stand out & convert."
        description="From crafting compelling ad campaigns to meticulous keyword targeting, we're here to ensure your business stands out in the digital landscape."
        cta-label="Request Ads Plan"
        :partner-badges="['Google Partner']"
        tools-summary="Google Ads · Analytics · Adalysis · SpyFu"
        image="images/svc_03_ads.jpg"
        image-alt="Google Ads performance targeting and conversion campaign illustration" />

    <!-- Scope Index -->
    <x-services.scope-index
        eyebrow="Campaign Architecture"
        heading="Eight Google Ads formats"
        accent-word="we manage."
        description="Every account is structured around buyer intent, clean negative lists, and measurable conversion actions."
        :items="$campaignTypes" />

    <!-- Business Outcomes + Technologies Stack -->
    <section class="py-16 lg:py-20 px-6 bg-[#F7F6F4] border-b border-[#888889]/[0.16]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <div class="lg:col-span-5 flex flex-col gap-5">
                <div class="flex flex-col gap-2">
                    <span class="font-jakarta font-medium text-[14px] text-[#A83300]">Commercial Focus</span>
                    <h2 data-reveal class="font-display font-semibold text-[30px] sm:text-[36px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                        Built around four commercial goals.
                    </h2>
                </div>
                <p class="font-jakarta text-[15.5px] leading-[1.6] text-[#262722]/75 max-w-[42ch]">
                    Whether your priority is phone calls, online store orders, showroom foot traffic, or brand reach, campaigns align to one clear conversion outcome.
                </p>

                <div class="pt-4 border-t border-[#888889]/[0.18] flex flex-col gap-3">
                    <span class="font-jakarta font-medium text-[13px] text-[#262722]/65">Technologies That We Use</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($tools as $tool)
                            <span class="px-3.5 py-1.5 rounded-[8px] bg-white border border-[#888889]/[0.18] font-jakarta font-medium text-[12.5px] text-[#24252C]">{{ $tool }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-x-8 border-t border-[#888889]/[0.18]">
                @foreach ($benefits as $idx => $benefit)
                    <div data-reveal style="--stagger: {{ $idx }};" class="py-6 border-b border-[#888889]/[0.18] flex flex-col gap-2">
                        <span class="font-jakarta font-semibold text-[12px] text-[#A83300] tabular-nums">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="font-display font-semibold text-[19px] leading-[1.25] text-[#24252C]">{{ $benefit['title'] }}</h3>
                        <p class="font-jakarta text-[14.5px] leading-[1.6] text-[#262722]/75">{{ $benefit['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-services.process-band
        heading="The 5-step Google Ads work process."
        :steps="$steps"
        note="Google Ads campaign process may vary depending on specific goals and requirements." />

    <x-services.category-work service-slug="google-ads" label="Google Ads" />

    <x-services.other-services current-slug="google-ads" />

    <x-section-cta
        variant="dark"
        title="Ready to tighten ad spend and grow leads?"
        description="Share your monthly budget range and target locations for a focused Google Ads plan."
        primary-label="Request Ads Plan"
        :primary-href="route('contact.show')" />

</x-layouts.app>

@php
    $areas = [
        ['num' => '01', 'title' => 'Technical SEO', 'desc' => 'Page speed fixes, site architecture, crawl error cleanup, XML sitemaps, schema markup, and canonical tags.'],
        ['num' => '02', 'title' => 'On-Page SEO', 'desc' => 'Keyword mapping, titles, meta descriptions, heading structure (H1-H3), image weight cleanup, and internal links.'],
        ['num' => '03', 'title' => 'Off-Page Backlinks', 'desc' => 'Directory and niche citations, guest articles, and outreach for links from relevant industry websites.'],
        ['num' => '04', 'title' => 'Local SEO & Maps', 'desc' => 'Google Business Profile setup, consistent address/phone (NAP) citations, local photos, and review workflows.'],
        ['num' => '05', 'title' => 'E-Commerce SEO', 'desc' => 'Category page cleanup, product title structure, breadcrumb links, and parameter control for large catalogs.'],
        ['num' => '06', 'title' => 'Mobile App SEO (ASO)', 'desc' => 'Google Play and Apple App Store keyword placement, store screenshots, and app description updates.'],
    ];
    $steps = [
        ['num' => '01', 'title' => 'Site Audit & Analysis', 'desc' => 'Check indexing, page speed, mobile layout, and crawl blockers.'],
        ['num' => '02', 'title' => 'Keyword Research', 'desc' => 'Find search terms with buyer intent and spot competitor gaps.'],
        ['num' => '03', 'title' => 'On-Page & Tech Fixes', 'desc' => 'Update titles, page copy, schema tags, and load times.'],
        ['num' => '04', 'title' => 'Content & Backlinks', 'desc' => 'Publish helpful pages and earn links from relevant websites.'],
        ['num' => '05', 'title' => 'Ongoing Updates', 'desc' => 'Monitor rankings, adapt to search updates, and expand target terms.'],
    ];
    $benefits = [
        ['num' => '01', 'title' => 'Local Visibility', 'desc' => 'Show up in Google Search and Maps when nearby buyers look for your service.'],
        ['num' => '02', 'title' => 'Commercial Rankings', 'desc' => 'Focus effort on product and service terms people actually search before buying.'],
        ['num' => '03', 'title' => 'Cleaner Site Health', 'desc' => 'Fix broken links, slow pages, and indexing gaps that block search engines.'],
        ['num' => '04', 'title' => 'Monthly Reporting', 'desc' => 'Clear Search Console and Analytics numbers showing clicks, queries, and leads.'],
    ];
@endphp
<x-layouts.app
    title="SEO Services — Sphinix Marketing | Search Engine Optimization"
    description="Technical SEO, on-page SEO, off-page authority link building, local SEO, eCommerce SEO, and Mobile App Store Optimization (ASO)."
    og-image="images/svc_02_seo.jpg"
    og-image-alt="Search Engine Optimization Services by Sphinix Marketing"
    :structured-data="[
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'SEO Services (Search Engine Optimization)',
        'provider' => ['@type' => 'Organization', 'name' => 'Sphinix Marketing'],
        'areaServed' => ['Bhavnagar', 'Gujarat', 'India'],
        'url' => route('services.seo'),
    ]"
    active-nav="services">

    <x-services.hero
        service-num="02"
        service-name="SEO"
        headline="SEO built for"
        accent-word="steady organic traffic."
        description="We fix technical site errors, optimize page structure and local Google Maps profiles, and build relevant backlinks so buyers find you in search."
        cta-label="Request SEO Review"
        :partner-badges="['Ahrefs Agency Partner', 'Google Analytics Certified Partner']"
        image="images/svc_02_seo.jpg"
        image-alt="Search engine optimization and organic rankings illustration" />

    <x-services.scope-index
        eyebrow="Search Architecture"
        heading="Six areas we cover in"
        accent-word="organic search."
        description="Scope adjusts by site size, industry competition, and technical state."
        :items="$areas" />

    <!-- Expected Outcomes -->
    <section class="py-16 lg:py-20 px-6 bg-[#F7F6F4] border-b border-[#888889]/[0.16]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <div class="lg:col-span-5 flex flex-col gap-3">
                <span class="font-jakarta font-medium text-[14px] text-[#A83300]">Compounding Results</span>
                <h2 data-reveal class="font-display font-semibold text-[30px] sm:text-[36px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                    What organic search is built to improve.
                </h2>
                <p class="font-jakarta text-[15.5px] leading-[1.6] text-[#262722]/75 max-w-[42ch] pt-1">
                    Search traffic compounds over time and lowers how much your business relies on paid clicks alone.
                </p>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-x-8 border-t border-[#888889]/[0.18]">
                @foreach ($benefits as $idx => $benefit)
                    <div data-reveal style="--stagger: {{ $idx }};" class="py-6 border-b border-[#888889]/[0.18] flex flex-col gap-2">
                        <span class="font-jakarta font-semibold text-[12px] text-[#A83300] tabular-nums">{{ $benefit['num'] }}</span>
                        <h3 class="font-display font-semibold text-[19px] leading-[1.25] text-[#24252C]">{{ $benefit['title'] }}</h3>
                        <p class="font-jakarta text-[14.5px] leading-[1.6] text-[#262722]/75">{{ $benefit['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-services.process-band
        heading="The 5-step SEO workflow."
        :steps="$steps" />

    <x-services.category-work service-slug="seo" label="SEO" />

    <x-services.other-services current-slug="seo" />

    <x-section-cta
        variant="dark"
        title="Want us to check your site’s SEO?"
        description="Send your website URL and we will review indexing, page speed, and search gaps."
        primary-label="Request SEO Review"
        :primary-href="route('contact.show')" />

</x-layouts.app>

@php
    $capabilities = [
        ['num' => '01', 'title' => 'Responsive Web Design', 'desc' => 'Fast, accessible, mobile-first business websites engineered to represent your brand cleanly on every screen size.'],
        ['num' => '02', 'title' => 'Mobile App Development', 'desc' => 'Cross-platform and native Android & iOS applications built for customer bookings, catalogs, and operations.'],
        ['num' => '03', 'title' => 'eCommerce Development', 'desc' => 'Custom Shopify and WooCommerce storefronts with clean checkout flows, payment gateways, and catalog search.'],
        ['num' => '04', 'title' => 'Software Development', 'desc' => 'In-house business dashboards, CRM portals, inventory tools, and SaaS platforms built around real team workflows.'],
        ['num' => '05', 'title' => 'Front-End & Back-End Development', 'desc' => 'Modern UI interfaces paired with structured databases, secure APIs, and reliable server deployment.'],
        ['num' => '06', 'title' => 'Custom Development', 'desc' => 'Tailored integrations linking your website, WhatsApp Business API (ChatBox 360), payment gateways, and ERP systems.'],
        ['num' => '07', 'title' => 'Game Development', 'desc' => 'Interactive branded mini-games and engaging gamified customer experiences built for mobile and web.'],
    ];
    $technologies = [
        ['key' => 'wordpress', 'name' => 'WordPress'],
        ['key' => 'angular', 'name' => 'Angular'],
        ['key' => 'java', 'name' => 'Java'],
        ['key' => 'bootstrap', 'name' => 'Bootstrap'],
        ['key' => 'nodejs', 'name' => 'Node.js'],
        ['key' => 'firebase', 'name' => 'Firebase'],
        ['key' => 'shopify', 'name' => 'Shopify'],
        ['key' => 'flutter', 'name' => 'Flutter'],
        ['key' => 'php', 'name' => 'PHP'],
        ['key' => 'react', 'name' => 'React'],
        ['key' => 'aws', 'name' => 'AWS'],
    ];
    $steps = [
        ['num' => '01', 'title' => 'Planning & Analysis', 'desc' => 'Scope user flows, data structures, integration endpoints, and milestone timelines upfront.'],
        ['num' => '02', 'title' => 'Designing & Content Creation', 'desc' => 'Establish clean wireframes, UI components, typography, and structured page copy.'],
        ['num' => '03', 'title' => 'Development & Testing', 'desc' => 'Build clean front-end and back-end code with responsive, cross-browser, and security QA checks.'],
        ['num' => '04', 'title' => 'Deployment & Maintenance', 'desc' => 'Launch on production cloud hosting with backups, monitoring, and ongoing technical support.'],
    ];
@endphp
<x-layouts.app
    title="Web & App Development — Sphinix Marketing | Websites, Apps & Software"
    description="Responsive web design, mobile app development, e-commerce builds, custom software, and full-stack engineering by Sphinix Marketing."
    active-nav="services">

    <x-services.hero
        service-num="08"
        service-name="Web & App Development"
        headline="Websites, apps & software"
        accent-word="engineered to scale."
        description="Our client-centric approach, technical expertise, and commitment to excellence set us apart. Choose Sphinix Marketing for a seamless and impactful development solution that drives your business forward."
        cta-label="Start a Build"
        tools-summary="React · Node.js · PHP · Flutter · Shopify · WordPress · AWS"
        image="images/svc_08_dev.jpg"
        image-alt="Responsive website, mobile app, and custom software engineering illustration" />

    <!-- Engineering Capabilities -->
    <section class="py-20 px-6 bg-[#FFFFFF] border-b border-[#E4E4E7]">
        <div class="max-w-7xl mx-auto flex flex-col gap-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="flex flex-col gap-2 max-w-2xl">
                    <span class="font-jakarta text-[11.5px] font-semibold uppercase tracking-[0.08em] text-[#A83300]">Web &amp; Product Engineering</span>
                    <h2 data-reveal class="font-display font-bold text-[30px] sm:text-[36px] leading-[1.12] tracking-[-0.025em] text-[#18181B]">
                        Seven development capabilities in-house.
                    </h2>
                </div>
                <p class="font-body text-[15px] text-[#52525B] max-w-md">
                    Built by the same engineering team behind Sphinix’s own SaaS products—ChatBox 360 Suite and Social 360 Suite.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 lg:gap-x-16 border-t border-[#D4D0C8]">
                @foreach ($capabilities as $idx => $item)
                    <div data-reveal style="--stagger: {{ $idx % 4 }};" class="py-7 border-b border-[#D4D0C8] flex flex-col gap-2">
                        <h3 class="font-title font-bold text-[21px] text-[#18181B]">{{ $item['title'] }}</h3>
                        <p class="font-body text-[15px] leading-[1.6] text-[#52525B]">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Tech Stack -->
    <section id="tech-stack-band" class="py-16 lg:py-20 px-6 bg-[#F7F6F4] border-b border-[#888889]/[0.16]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-5 flex flex-col gap-3">
                <span class="font-jakarta font-medium text-[14px] text-[#A83300]">Technology Stack</span>
                <h2 class="font-display font-semibold text-[30px] sm:text-[36px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                    Technologies that we build with.
                </h2>
                <p class="font-jakarta text-[15.5px] leading-[1.6] text-[#262722]/75 max-w-[42ch] pt-1">
                    We select the right stack for your maintainability and growth goals—whether a fast marketing site, Shopify storefront, Flutter mobile app, or custom Laravel/Node platform.
                </p>
            </div>

            <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach ($technologies as $tech)
                    <div class="group flex items-center gap-3 px-3.5 py-3 rounded-[12px] bg-white border border-[#888889]/[0.18] hover:border-[#E5652F]/55 hover:bg-[#FFF9F6] transition-[border-color,background-color] duration-150">
                        <span class="w-9 h-9 rounded-[8px] bg-[#F7F6F4] border border-[#888889]/[0.14] group-hover:bg-white group-hover:border-[#E5652F]/35 flex items-center justify-center shrink-0 text-[#24252C] group-hover:text-[#A83300] transition-colors duration-150" aria-hidden="true">
                            @switch($tech['key'])
                                @case('wordpress')
                                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M7.2 9.2l3 8 2.2-5.8 2.2 5.8 2.6-7.2"/>
                                    </svg>
                                    @break
                                @case('angular')
                                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 3l8 3-1.3 10.5L12 21l-6.7-4.5L4 6l8-3z"/>
                                        <path d="M9 15.5L12 8l3 7.5M10 13.2h4"/>
                                    </svg>
                                    @break
                                @case('java')
                                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 12h10v4a4 4 0 0 1-4 4h-2a4 4 0 0 1-4-4v-4z"/>
                                        <path d="M16 13h2a2 2 0 0 1 0 4h-2"/>
                                        <path d="M9 8c0-1.5 1.5-2 1.5-3.5M13 8c0-1.5 1.5-2 1.5-3.5"/>
                                    </svg>
                                    @break
                                @case('bootstrap')
                                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="4" width="16" height="16" rx="4"/>
                                        <path d="M9.5 8.5h3.2a2 2 0 0 1 0 3.5H9.5V8.5zm0 3.5h3.6a2 2 0 0 1 0 3.8H9.5V12z"/>
                                    </svg>
                                    @break
                                @case('nodejs')
                                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 3l7.8 4.5v9L12 21l-7.8-4.5v-9L12 3z"/>
                                        <path d="M9.5 15V9l5 6V9"/>
                                    </svg>
                                    @break
                                @case('firebase')
                                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6.5 17.5L8.5 5l3.5 5 3-3 2.5 10.5L12 20.5l-5.5-3z"/>
                                    </svg>
                                    @break
                                @case('shopify')
                                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 8h12l1 12H5L6 8z"/>
                                        <path d="M9 8V6a3 3 0 0 1 6 0v2"/>
                                        <path d="M13.5 12c-.5-.4-1.2-.5-1.8-.3-.7.2-1 .9-.7 1.4.4.7 2.2.8 2.5 1.8.2.8-.4 1.6-1.4 1.7-.7.1-1.4-.1-1.9-.5"/>
                                    </svg>
                                    @break
                                @case('flutter')
                                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 4L6 12l2.5 2.5L19 4h-5z"/>
                                        <path d="M14 11.5L9.5 16l4.5 4.5h5L14.5 16l4.5-4.5h-5z"/>
                                    </svg>
                                    @break
                                @case('php')
                                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 8l-4 4 4 4M16 8l4 4-4 4M13.5 7l-3 10"/>
                                    </svg>
                                    @break
                                @case('react')
                                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="1.4" fill="currentColor" stroke="none"/>
                                        <ellipse cx="12" cy="12" rx="9" ry="3.6"/>
                                        <ellipse cx="12" cy="12" rx="9" ry="3.6" transform="rotate(60 12 12)"/>
                                        <ellipse cx="12" cy="12" rx="9" ry="3.6" transform="rotate(120 12 12)"/>
                                    </svg>
                                    @break
                                @default
                                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6.5 14.5A3.5 3.5 0 0 1 9 8a4.5 4.5 0 0 1 8.5 1.5A3 3 0 0 1 18 15.5"/>
                                        <path d="M5 17.5c4.5 2.3 9.5 2.3 14 0"/>
                                        <path d="M17.5 16.5l2.2.7-.7 2.1"/>
                                    </svg>
                            @endswitch
                        </span>
                        <span class="font-jakarta font-semibold text-[14px] leading-[1.3] text-[#24252C]">
                            {{ $tech['name'] }}
                        </span>
                    </div>
                @endforeach

                <a href="{{ route('contact.show') }}"
                   class="group flex items-center gap-3 px-3.5 py-3 rounded-[12px] bg-white/80 border border-dashed border-[#888889]/[0.35] hover:border-solid hover:border-[#E5652F]/60 hover:bg-white transition-[border-color,background-color] duration-150">
                    <span class="w-9 h-9 rounded-[8px] bg-[#F7F6F4] group-hover:bg-[#FFF7F2] flex items-center justify-center shrink-0 text-[#A83300] transition-colors duration-150" aria-hidden="true">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 4l8 4.5-8 4.5-8-4.5L12 4z"/>
                            <path d="M4 12.5l8 4.5 8-4.5"/>
                            <path d="M4 16.5l8 4.5 8-4.5"/>
                        </svg>
                    </span>
                    <span class="font-jakarta font-semibold text-[13px] sm:text-[13.5px] leading-[1.25] text-[#24252C] group-hover:text-[#A83300] transition-colors">
                        &amp; More Technologies
                    </span>
                </a>
            </div>
        </div>
    </section>

    <x-services.process-band
        heading="The 4-step development workflow."
        :steps="$steps"
        note="(Note: Development process may vary depending on the specific goals, industry, and requirements.)" />

    <x-services.other-services current-slug="dev" />

    <x-section-cta
        variant="warm"
        title="Planning a website, mobile app, or custom software build?"
        description="Tell our engineers what you need and we will outline architecture, timeline, and budget."
        primary-label="Start a Build"
        :primary-href="route('contact.show')" />

</x-layouts.app>

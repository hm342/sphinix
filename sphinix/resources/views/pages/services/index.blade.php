<x-layouts.app
    title="Services — Sphinix Marketing | Results Driven Digital Agency"
    description="Eight digital marketing and web services from Sphinix Marketing: social media, SEO, Google Ads, branding, video, e-commerce, email, and custom builds."
    og-image="images/svc_01_social.jpg"
    og-image-alt="Sphinix Marketing digital marketing and web services"
    active-nav="services"
    main-class="flex-1 bg-[#F7F6F4]">

    <section class="pt-32 pb-16 lg:pt-36 lg:pb-20 px-6 border-b border-[#888889]/[0.16]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            <!-- Left Column: Intro + Expandable Architectural Service Rows + Primary CTA -->
            <div class="lg:col-span-6 flex flex-col gap-10">
                <div class="flex flex-col gap-3 max-w-2xl">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-jakarta text-[12.5px] text-[#262722]/65 pb-1">
                        <a href="{{ route('home') }}" class="hover:text-[#A83300] transition-colors">Home</a>
                        <span aria-hidden="true">/</span>
                        <span class="font-medium text-[#24252C]">Services</span>
                    </nav>
                    <h1 class="services-main-h1 text-[#24252C]">
                        Eight services, all in-house.
                    </h1>
                    <p class="font-jakarta text-[16.5px] sm:text-[17.5px] leading-[1.6] text-[#262722]/75 max-w-[52ch]">
                        Strategy, design, video shoots, paid ads, and web development handled directly by our Bhavnagar team.
                    </p>
                </div>

                <!-- Expandable Horizontal Rows -->
                <div id="services-accordion" class="flex flex-col border-t border-[#888889]/[0.18]">
                    @foreach ($services as $idx => $svc)
                        @php $isOpen = $idx === 0; @endphp
                        <div id="{{ $svc->slug }}"
                             data-service-img="{{ $svc->image_url }}"
                             data-service-alt="{{ $svc->accordion_alt ?: $svc->alt }}"
                             class="service-row {{ $isOpen ? 'is-open' : '' }} border-b border-[#888889]/[0.18] scroll-mt-24">
                            <button type="button"
                                    aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                                    aria-controls="panel-{{ $svc->slug }}"
                                    class="service-trigger w-full py-5 sm:py-6 flex items-center justify-between gap-4 text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] rounded-sm">
                                <span class="flex items-baseline gap-4 min-w-0">
                                    <span class="font-jakarta font-semibold text-[12.5px] text-[#A83300] tabular-nums shrink-0">{{ str_pad((string) ($svc->num ?? ($idx + 1)), 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="service-title font-display font-semibold text-[22px] sm:text-[25px] lg:text-[27px] leading-[1.18] tracking-[-0.02em] text-[#24252C]">{{ $svc->title }}</span>
                                </span>
                                <span class="service-toggle-icon inline-flex items-center justify-center w-6 h-6 shrink-0" aria-hidden="true">
                                    <span class="material-symbols-outlined text-[22px] font-light">add</span>
                                </span>
                            </button>

                            <div id="panel-{{ $svc->slug }}" class="service-panel">
                                <div class="service-panel-inner">
                                    <div class="pb-8 pt-1 pl-9 pr-2 flex flex-col gap-5 max-w-[60ch]">
                                        <p class="font-jakarta text-[15.5px] leading-[1.65] text-[#262722]/80">
                                            {{ $svc->full_desc }}
                                        </p>
                                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5">
                                            @foreach ($svc->features ?? [] as $feature)
                                                <li class="flex items-start gap-2.5 font-jakarta text-[14px] leading-[1.5] text-[#24252C]">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#E5652F] mt-[7px] shrink-0" aria-hidden="true"></span>
                                                    <span>{{ $feature }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-[#888889]/[0.14]">
                                            <p class="font-jakarta text-[12.5px] leading-relaxed text-[#262722]/65">
                                                {{ $svc->tools }}
                                            </p>
                                            <a href="{{ $svc->detail_href }}" class="self-start inline-flex items-center gap-1.5 font-display font-semibold text-[14px] text-[#A83300] hover:text-[#24252C] transition-colors">
                                                <span>{{ $svc->cta_detail }}</span>
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Action Row -->
                <div class="pt-2 flex flex-col items-start gap-4">
                    <p class="font-jakarta text-[15px] leading-[1.6] text-[#262722]/75">
                        Not sure which services fit your budget? Ask our team.
                    </p>
                    <div class="flex flex-wrap items-center gap-5">
                        <a href="{{ route('contact.show') }}" class="inline-flex items-center gap-2 h-[48px] px-6 rounded-[10px] bg-[#E5652F] hover:bg-[#24252C] text-white font-display font-semibold text-[15px] whitespace-nowrap transition-colors duration-150">
                            <span>Partner With Us</span>
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a href="https://wa.me/917048239155?text=Hi%20Sphinix%20team,%20I%20would%20like%20to%20discuss%20your%20services" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-display font-semibold text-[14.5px] text-[#A83300] hover:text-[#24252C] whitespace-nowrap transition-colors">
                            <span>Chat on WhatsApp</span>
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_outward</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Discipline Artwork -->
            <div class="lg:col-span-6 lg:sticky lg:top-28 lg:h-[calc(100vh-8rem)] flex items-center justify-center pt-4 lg:pt-0">
                @php $firstSvc = $services->first(); @endphp
                <div class="w-full max-w-[520px] rounded-[16px] bg-white p-5 sm:p-6 border border-[#888889]/[0.14]">
                    <img id="services-stage-img" src="{{ $firstSvc?->image_url ?? asset('images/svc_01_social.jpg') }}" alt="{{ $firstSvc?->accordion_alt ?? 'Sphinix Marketing service showcase' }}" class="w-full h-auto object-contain" loading="eager" fetchpriority="high" decoding="async">
                </div>
            </div>

        </div>
    </section>

    <x-section-cta
        variant="dark"
        title="Ready to put an in-house team behind your growth?"
        description="Book a strategy call with our Bhavnagar team to align channels, creative output, and monthly goals."
        primary-label="Book a Strategy Call"
        :primary-href="route('contact.show')" />

</x-layouts.app>

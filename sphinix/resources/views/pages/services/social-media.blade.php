@php
    $strengths = [
        ['num' => '01', 'title' => 'Experience', 'desc' => '9+ years managing corporate and retail social profiles across 15+ industries.'],
        ['num' => '02', 'title' => 'Performance Tracking', 'desc' => 'Track post reach, clicks, ad spend, and inbound leads rather than likes alone.'],
        ['num' => '03', 'title' => 'Planned Calendars', 'desc' => 'Monthly schedules covering product posts, offers, and seasonal/festival themes.'],
        ['num' => '04', 'title' => 'In-House Production', 'desc' => 'Video reels, carousels, and motion posts designed and edited at our Bhavnagar studio.'],
    ];
    $channels = [
        ['key' => 'instagram', 'name' => 'Instagram', 'logo' => 'instagram.svg'],
        ['key' => 'facebook', 'name' => 'Facebook', 'logo' => 'facebook.svg'],
        ['key' => 'linkedin', 'name' => 'LinkedIn', 'logo' => 'linkedin.svg'],
        ['key' => 'youtube', 'name' => 'YouTube', 'logo' => 'youtube.svg'],
        ['key' => 'x', 'name' => 'X (Twitter)', 'logo' => 'x.svg'],
        ['key' => 'whatsapp', 'name' => 'WhatsApp', 'logo' => 'whatsapp.svg'],
        ['key' => 'pinterest', 'name' => 'Pinterest', 'logo' => 'pinterest.svg'],
        ['key' => 'other', 'name' => 'Other Channels', 'logo' => null],
    ];
    $deliverables = [
        'Profile Setup & Optimization',
        'Channel Strategy Plan',
        'Monthly Content Calendars',
        'Reels, Motion Posts & Stories',
        'Paid Meta & LinkedIn Ads',
        'Influencer & Group Promotions',
        'Daily Account Management',
        'Monthly Performance Reports',
    ];
    $process = [
        ['num' => '01', 'title' => 'Understanding the Business', 'desc' => 'Review your audience, competitors, offers, and tone before planning content.'],
        ['num' => '02', 'title' => 'Profiles Setup', 'desc' => 'Update bios, covers, highlights, and contact links so profiles look consistent.'],
        ['num' => '03', 'title' => 'Content Calendar', 'desc' => 'Plan weekly posts, product promotions, festival creatives, and reel scripts.'],
        ['num' => '04', 'title' => 'Content Creation', 'desc' => 'Design graphics, film and edit reels at our studio, and write captions.'],
        ['num' => '05', 'title' => 'Posting & Monitoring', 'desc' => 'Publish on schedule, monitor comments and messages, and track active ads.'],
        ['num' => '06', 'title' => 'Reports & Analytics', 'desc' => 'Send monthly performance reports and adjust next month’s content plan.'],
    ];
@endphp
<x-layouts.app
    title="Social Media Marketing — Sphinix Marketing"
    description="Consistent content calendars, viral reels, targeted social campaigns, and community growth across Instagram, Facebook, LinkedIn, YouTube, and X."
    og-image="images/svc_01_social.jpg"
    og-image-alt="Social Media Marketing by Sphinix Marketing"
    :structured-data="[
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Social Media Marketing',
        'provider' => ['@type' => 'Organization', 'name' => 'Sphinix Marketing'],
        'areaServed' => ['Bhavnagar', 'Gujarat', 'India'],
        'url' => route('services.social'),
    ]"
    active-nav="services">

    <x-services.hero
        service-num="01"
        service-name="Social Media"
        headline="Social media built around"
        accent-word="consistent content & ads."
        description="Monthly content calendars, studio-shot reels, motion posts, paid Meta/LinkedIn campaigns, and daily profile handling."
        cta-label="Request Social Review"
        :partner-badges="['Meta Business Partner', 'LinkedIn Certified Marketing Partner']"
        image="images/svc_01_social.jpg"
        image-alt="Social media content calendar and reels workflow illustration" />

    <x-services.scope-index
        eyebrow="Account Foundations"
        heading="How our social team runs"
        accent-word="client accounts."
        description="Every brand calendar pairs structured creative production with measurable ad tracking."
        :items="$strengths" />

    <!-- Social Media Management: Channels & Deliverables -->
    <section id="social-channels-included" class="py-16 lg:py-20 px-6 bg-[#F7F6F4] border-b border-[#888889]/[0.16]">
        <div class="max-w-7xl mx-auto flex flex-col gap-10">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 lg:gap-8">
                <div class="flex flex-col gap-2 max-w-2xl">
                    <span class="font-jakarta font-medium text-[14px] text-[#A83300]">Social Media Management</span>
                    <h2 class="font-display font-semibold text-[30px] sm:text-[36px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                        Channels &amp; deliverables built for consistent growth.
                    </h2>
                </div>
                <p class="font-jakarta text-[15.5px] leading-[1.6] text-[#262722]/75 max-w-[44ch]">
                    Coordinated content calendars, studio-shot reels, and targeted ad campaigns managed across every platform your buyers use.
                </p>
            </div>

            <div class="pt-10 border-t border-[#888889]/[0.18] grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-0 items-start">
                <div class="lg:col-span-6 lg:pr-10 flex flex-col gap-5">
                    <div class="flex items-baseline justify-between gap-4">
                        <h3 class="font-display font-semibold text-[20px] leading-[1.3] tracking-[-0.02em] text-[#24252C]">
                            Channels we handle for clients.
                        </h3>
                        <span class="font-jakarta text-[13px] font-medium text-[#262722]/60 tabular-nums shrink-0">8 platforms</span>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-2 gap-3">
                        @foreach ($channels as $channel)
                            <div class="group flex items-center gap-2.5 lg:gap-3 px-3 lg:px-4 py-3 rounded-[12px] bg-white border border-[#888889]/[0.18] hover:border-[#E5652F]/55 hover:bg-[#FFF9F6] transition-[border-color,background-color] duration-150">
                                <span class="w-8 h-8 lg:w-9 lg:h-9 rounded-[8px] bg-[#F7F6F4] border border-[#888889]/[0.14] group-hover:bg-white group-hover:border-[#E5652F]/35 flex items-center justify-center shrink-0 text-[#24252C] transition-colors duration-150" aria-hidden="true">
                                    @if ($channel['logo'])
                                        <img src="{{ asset('images/brands/' . $channel['logo']) }}" alt="" class="w-[18px] h-[18px] object-contain" loading="lazy" decoding="async">
                                    @else
                                        <svg class="w-[18px] h-[18px] text-[#A83300]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path d="M3.6 9h16.8M3.6 15h16.8M12 3a13 13 0 0 1 0 18M12 3a13 13 0 0 0 0 18"/>
                                        </svg>
                                    @endif
                                </span>
                                <span class="font-jakarta font-medium text-[13px] lg:text-[14.5px] leading-[1.3] text-[#24252C]">
                                    {{ $channel['name'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-6 lg:border-l lg:border-[#888889]/[0.18] lg:pl-10 pt-8 lg:pt-0 border-t lg:border-t-0 border-[#888889]/[0.18] flex flex-col gap-5">
                    <div class="flex items-baseline justify-between gap-4">
                        <h3 class="font-display font-semibold text-[20px] leading-[1.3] tracking-[-0.02em] text-[#24252C]">
                            What’s Included
                        </h3>
                        <span class="font-jakarta text-[13px] font-medium text-[#262722]/60 tabular-nums shrink-0">8 deliverables</span>
                    </div>

                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 border-t border-[#888889]/[0.18]">
                        @foreach ($deliverables as $deliv)
                            <li class="group py-4 min-h-[64px] border-b border-[#888889]/[0.18] hover:border-[#E5652F]/50 flex items-center gap-3 transition-colors duration-150">
                                <span class="w-6 h-6 rounded-full bg-[#E5652F]/[0.1] text-[#A83300] group-hover:bg-[#E5652F] group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-150" aria-hidden="true">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12.5l4.5 4.5L19 7"/>
                                    </svg>
                                </span>
                                <span class="font-jakarta font-medium text-[14.5px] leading-[1.4] text-[#24252C]">
                                    {{ $deliv }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <x-services.process-band
        heading="The 6-step social media process."
        :steps="$process"
        note="Steps adjust depending on client goals and platforms." />

    <x-services.category-work service-slug="social-media" label="Social Media" />

    <x-services.other-services current-slug="social-media" />

    <x-section-cta
        variant="dark"
        title="Need consistent help running your social accounts?"
        description="Book a call to review your current pages, content calendar, and ad setup."
        primary-label="Book Social Consultation"
        :primary-href="route('contact.show')" />

</x-layouts.app>

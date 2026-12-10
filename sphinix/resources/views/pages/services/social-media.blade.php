@php
    $strengths = [
        ['num' => '01', 'title' => 'Experience', 'desc' => '9+ years managing corporate and retail social profiles across 15+ industries.'],
        ['num' => '02', 'title' => 'Performance Tracking', 'desc' => 'Track post reach, clicks, ad spend, and inbound leads rather than likes alone.'],
        ['num' => '03', 'title' => 'Planned Calendars', 'desc' => 'Monthly schedules covering product posts, offers, and seasonal/festival themes.'],
        ['num' => '04', 'title' => 'In-House Production', 'desc' => 'Video reels, carousels, and motion posts designed and edited at our Bhavnagar studio.'],
    ];
    $channels = [
        ['key' => 'instagram', 'name' => 'Instagram'],
        ['key' => 'facebook', 'name' => 'Facebook'],
        ['key' => 'linkedin', 'name' => 'LinkedIn'],
        ['key' => 'youtube', 'name' => 'YouTube'],
        ['key' => 'x', 'name' => 'X (Twitter)'],
        ['key' => 'whatsapp', 'name' => 'WhatsApp'],
        ['key' => 'pinterest', 'name' => 'Pinterest'],
        ['key' => 'other', 'name' => 'Other Channels'],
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
    active-nav="services">

    <!-- Warm Split Social Media Hero -->
    <section class="bg-[#F7F6F4] pt-32 pb-16 lg:pt-36 lg:pb-20 px-6 border-b border-[#E4E4E7]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7 flex flex-col gap-6">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-jakarta text-[12px] text-[#71717A]">
                    <a href="{{ route('home') }}" class="hover:text-[#A83300]">Home</a>
                    <span>/</span>
                    <a href="{{ route('services.index') }}" class="hover:text-[#A83300]">Services</a>
                    <span>/</span>
                    <span class="text-[#18181B]">Social Media</span>
                </nav>

                <h1 class="font-display font-extrabold text-[34px] sm:text-[44px] lg:text-[50px] leading-[1.06] tracking-[-0.028em] text-[#18181B] text-balance">
                    Social media built around <span class="text-[#E85D2A]">consistent content &amp; ads.</span>
                </h1>

                <p class="font-body text-[17px] leading-[1.6] text-[#52525B] max-w-[52ch]">
                    Monthly content calendars, studio-shot reels, motion posts, paid Meta/LinkedIn campaigns, and daily profile handling.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-[6px] bg-[#A83300] hover:bg-[#18181B] text-white font-semibold text-[15px] transition-colors">
                        <span>Request Social Review</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <span class="font-jakarta text-[12px] text-[#52525B]">Meta Business Partner · LinkedIn Certified Marketing Partner</span>
                </div>
            </div>

            <div class="lg:col-span-5 flex items-center justify-center">
                <img src="{{ asset('images/svc_01_social.jpg') }}" alt="Social media content calendar and reels workflow illustration" class="w-full max-w-[440px] h-auto object-contain" style="mix-blend-mode: multiply; filter: brightness(1.03) contrast(1.03);" loading="eager" decoding="async">
            </div>
        </div>
    </section>

    <!-- 4 Core Strengths -->
    <section class="py-20 px-6 bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto flex flex-col gap-12">
            <div class="flex flex-col gap-3 max-w-2xl">
                <h2 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
                    How our social team runs client accounts.
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($strengths as $idx => $item)
                    <div data-reveal style="--stagger: {{ $idx }};" class="p-8 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
                        <h3 class="font-title text-title-md text-light-on-surface">{{ $item['title'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Social Media Management: Channels & Deliverables -->
    <section id="social-channels-included" class="py-16 lg:py-20 px-6 bg-white border-b border-[#888889]/[0.16]">
        <div class="max-w-7xl mx-auto flex flex-col gap-10">
            <!-- Section Header -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 lg:gap-8">
                <div class="flex flex-col gap-2 max-w-2xl">
                    <span class="font-jakarta font-medium text-[14px] text-[#A83300]">Social Media Management</span>
                    <h2 class="font-display font-semibold text-[30px] sm:text-[36px] lg:text-[40px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                        Channels &amp; deliverables built for consistent growth.
                    </h2>
                </div>
                <p class="font-jakarta text-[15.5px] leading-[1.6] text-[#262722]/75 max-w-[44ch]">
                    Coordinated content calendars, studio-shot reels, and targeted ad campaigns managed across every platform your buyers use.
                </p>
            </div>

            <!-- Connected Two-Zone Layout (Zero Nested Card-in-Card) -->
            <div class="pt-10 border-t border-[#888889]/[0.16] grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-0 items-start">
                <!-- Left Zone: Channels Grid -->
                <div class="lg:col-span-6 lg:pr-10 flex flex-col gap-5">
                    <div class="flex items-baseline justify-between gap-4">
                        <h3 class="font-display font-semibold text-[20px] leading-[1.3] tracking-[-0.02em] text-[#24252C]">
                            Channels we handle for clients.
                        </h3>
                        <span class="font-jakarta text-[13px] font-medium text-[#262722]/60 tabular-nums shrink-0">8 platforms</span>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-2 gap-3">
                        @foreach ($channels as $channel)
                            <div class="group flex items-center gap-2.5 lg:gap-3 px-3 lg:px-4 py-3 rounded-[12px] bg-[#F7F6F4] border border-[#888889]/[0.18] hover:border-[#E5652F]/55 hover:bg-[#FFF9F6] transition-[border-color,background-color] duration-150">
                                <span class="w-8 h-8 lg:w-9 lg:h-9 rounded-[8px] bg-white border border-[#888889]/[0.16] group-hover:border-[#E5652F]/35 flex items-center justify-center shrink-0 text-[#24252C] group-hover:text-[#A83300] transition-colors duration-150" aria-hidden="true">
                                    @switch($channel['key'])
                                        @case('instagram')
                                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="3" width="18" height="18" rx="5"/>
                                                <circle cx="12" cy="12" r="4"/>
                                                <circle cx="17.5" cy="6.5" r="0.9" fill="currentColor" stroke="none"/>
                                            </svg>
                                            @break
                                        @case('facebook')
                                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M14.5 13.5h2.4l.9-3.6h-3.3V8.1c0-1 .5-1.9 2-1.9h1.5V3.1s-1.4-.2-2.7-.2c-2.7 0-4.5 1.7-4.5 4.7v2.3H7.8v3.6h3V21h3.7v-7.5z"/>
                                            </svg>
                                            @break
                                        @case('linkedin')
                                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M6.6 8.3a1.9 1.9 0 1 1 0-3.8 1.9 1.9 0 0 1 0 3.8zM5 19.5h3.2V9.8H5v9.7zm5.4-9.7v9.7h3.2v-5.1c0-1.4.3-2.7 2-2.7 1.7 0 1.7 1.6 1.7 2.8v5h3.2v-5.6c0-2.8-.6-4.9-3.9-4.9-1.6 0-2.6.9-3.1 1.7h-.1V9.8h-3z"/>
                                            </svg>
                                            @break
                                        @case('youtube')
                                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round">
                                                <rect x="2.5" y="5.5" width="19" height="13" rx="4"/>
                                                <path d="M10.2 9.4v5.2l4.8-2.6-4.8-2.6z" fill="currentColor" stroke="none"/>
                                            </svg>
                                            @break
                                        @case('x')
                                            <svg class="w-[17px] h-[17px]" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M18.2 3.5h2.9l-6.4 7.3L22 20.5h-5.9l-4.6-6-5.2 6H3.4l6.8-7.8L3 3.5h6l4.1 5.5 5.1-5.5zm-1 15.3h1.6L8 5.1H6.3l10.9 13.7z"/>
                                            </svg>
                                            @break
                                        @case('whatsapp')
                                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20.5 11.7a8.5 8.5 0 0 1-12.5 7.5L3.5 20.5l1.3-4.3a8.5 8.5 0 1 1 15.7-4.5z"/>
                                                <path d="M9.4 8.9c-.2.5-.2 1.2.2 2 .7 1.3 1.9 2.5 3.3 3.2.8.4 1.5.4 2 .1l.8-.5c.3-.2.4-.6.2-.9l-.8-1.2c-.2-.3-.5-.4-.8-.2l-.7.4c-.3.2-.7.1-1-.1-.5-.4-1-.9-1.3-1.4-.2-.3-.2-.7 0-1l.4-.6c.2-.3.2-.7 0-.9l-1-1c-.3-.3-.7-.2-1 .1l-.3.4z"/>
                                            </svg>
                                            @break
                                        @case('pinterest')
                                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M12.2 3C7.2 3 4.5 6.4 4.5 9.8c0 1.6.9 3.6 2.3 4.2.2.1.4 0 .4-.2l.3-1.2c.1-.2 0-.3-.1-.5-.5-.6-.8-1.4-.8-2.4 0-2.4 1.8-4.7 5-4.7 2.7 0 4.6 1.8 4.6 4.4 0 3-1.5 5-3.4 5-1.1 0-1.9-.9-1.6-2 .3-1.3.9-2.7.9-3.7 0-.8-.5-1.6-1.4-1.6-1.1 0-2 1.1-2 2.6 0 1 .3 1.6.3 1.6L7.9 18c-.2.9-.1 2-.1 2.2 0 .1.2.2.2.1.1-.2 1.3-1.8 1.6-2.8.2-.7.7-2.7.7-2.7.4.8 1.5 1.4 2.7 1.4 3.5 0 6-3.2 6-7.2C19 5.5 16.1 3 12.2 3z"/>
                                            </svg>
                                            @break
                                        @default
                                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="9"/>
                                                <path d="M3.6 9h16.8M3.6 15h16.8M12 3a13 13 0 0 1 0 18M12 3a13 13 0 0 0 0 18"/>
                                            </svg>
                                    @endswitch
                                </span>
                                <span class="font-jakarta font-medium text-[13px] lg:text-[14.5px] leading-[1.3] text-[#24252C]">
                                    {{ $channel['name'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right Zone: What's Included (Balanced 2-Column Ruled Checklist) -->
                <div class="lg:col-span-6 lg:border-l lg:border-[#888889]/[0.16] lg:pl-10 pt-8 lg:pt-0 border-t lg:border-t-0 border-[#888889]/[0.16] flex flex-col gap-5">
                    <div class="flex items-baseline justify-between gap-4">
                        <h3 class="font-display font-semibold text-[20px] leading-[1.3] tracking-[-0.02em] text-[#24252C]">
                            What’s Included
                        </h3>
                        <span class="font-jakarta text-[13px] font-medium text-[#262722]/60 tabular-nums shrink-0">8 deliverables</span>
                    </div>

                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 border-t border-[#888889]/[0.16]">
                        @foreach ($deliverables as $deliv)
                            <li class="group py-4 min-h-[64px] border-b border-[#888889]/[0.16] hover:border-[#E5652F]/50 flex items-center gap-3 transition-colors duration-150">
                                <span class="w-6 h-6 rounded-full bg-[#E5652F]/[0.1] text-[#A83300] group-hover:bg-[#E5652F] group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-150" aria-hidden="true">
                                    <span class="material-symbols-outlined text-[15px]">check</span>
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

    <!-- 6-Step Process (Dark Editorial Band) -->
    <section class="py-20 px-6 bg-[#18181B] text-white border-b border-[#27272A]">
        <div class="max-w-7xl mx-auto flex flex-col gap-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="flex flex-col gap-2 max-w-2xl">
                    <h2 class="font-display font-bold text-[30px] sm:text-[36px] leading-[1.12] tracking-[-0.025em] text-white text-balance">
                        The 6-step social media process.
                    </h2>
                </div>
                <p class="font-body text-[14px] text-white/60">Steps adjust depending on client goals and platforms.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-8 border-t border-white/15 pt-8">
                @foreach ($process as $step)
                    <div class="flex flex-col gap-2.5">
                        <h3 class="font-title font-bold text-[19px] text-white">{{ $step['title'] }}</h3>
                        <p class="font-body text-[14.5px] leading-[1.6] text-white/70">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-services.other-services current-slug="social-media" />

    <x-section-cta
        variant="warm"
        title="Need consistent help running your social accounts?"
        description="Book a call to review your current pages, content calendar, and ad setup."
        primary-label="Book Social Consultation"
        :primary-href="route('contact.show')" />

</x-layouts.app>

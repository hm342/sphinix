@props([
    'settings' => [],
])
@php
    $heroQuotes = [
        [
            'lead' => 'We serve you with',
            'accent' => '360 degree digital marketing services.',
        ],
        [
            'lead' => 'We deliver',
            'accent' => 'nothing but best.',
        ],
        [
            'lead' => 'And get your',
            'accent' => 'digital marketing done.',
        ],
    ];
@endphp
<section class="hero-canvas relative pt-[100px] border-b border-[#888889]/[0.16] overflow-x-clip">
    <div class="grid grid-cols-1 lg:grid-cols-2 lg:min-h-[575px]">

        <!-- Left Column: Full-Bleed Photography + Flush Overlapping Stat Panels -->
        <div class="relative flex flex-col justify-end lg:min-h-[575px] bg-[#EAE3D8]">
            <div class="relative w-full h-[320px] sm:h-[420px] lg:h-full overflow-hidden bg-[#EAE3D8]">
                <img src="{{ asset('images/hero_agency_team.jpg') }}" alt="Sphinix Marketing strategist working at a sunlit agency desk" class="hero-pose-img w-full h-full object-cover object-[50%_22%]" loading="eager" fetchpriority="high" decoding="async">
                <div class="pointer-events-none hidden sm:block absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-[#24252C]/25 to-transparent" aria-hidden="true"></div>
            </div>

            <div class="sm:absolute sm:left-[12%] sm:right-0 sm:bottom-0 grid grid-cols-1 sm:grid-cols-2 items-stretch z-10">
                <div class="hero-pose-stat-1 bg-[#E5652F]/[0.92] backdrop-blur-sm text-white px-7 py-7 sm:px-8 sm:py-8 sm:min-h-[192px] flex flex-col justify-center gap-3">
                    <div class="flex items-center gap-3">
                        <svg class="w-8 h-8 text-white/75 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <path d="M16 3L21 8L16 13L11 8L16 3Z" stroke="currentColor" stroke-width="1.65"/>
                            <path d="M16 19L21 24L16 29L11 24L16 19Z" stroke="currentColor" stroke-width="1.65"/>
                            <path d="M8 11L13 16L8 21L3 16L8 11Z" stroke="currentColor" stroke-width="1.65"/>
                            <path d="M24 11L29 16L24 21L19 16L24 11Z" stroke="currentColor" stroke-width="1.65"/>
                        </svg>
                        <span class="hero-stat-value tabular-nums">{{ $settings['years_label'] ?? '9+' }} Yrs</span>
                    </div>
                    <p class="font-jakarta font-medium text-[14.5px] leading-[1.45] text-white/80">Active in digital marketing since 2017.</p>
                </div>
                <div class="hero-pose-stat-2 bg-[#24252C]/[0.92] backdrop-blur-md text-white px-7 py-7 sm:px-8 sm:py-8 sm:min-h-[192px] flex flex-col justify-center">
                    <p class="font-jakarta text-[15px] leading-[1.58] text-white/75">
                        Partnering with <strong class="font-semibold text-white">{{ $settings['clients_count_label'] ?? '150+' }} growing brands</strong> across {{ $settings['industries_count_label'] ?? '15+' }} industries to deliver {{ $settings['projects_count_label'] ?? '700+' }} projects.
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Column: Editorial Story & Actions -->
        <div class="relative flex flex-col justify-center px-6 py-12 sm:px-12 lg:py-[72px] lg:pl-[72px] lg:pr-16 xl:pr-24">
            <div class="max-w-[540px] flex flex-col items-start">
                <p class="hero-pose-1 font-jakarta font-medium text-[15px] text-[#262722]/80 mb-3">
                    Full-Stack Digital Marketing &amp; Software Studio
                </p>

                <h1 id="hero-headline-rotator" class="hero-pose-1 hero-headline text-[#24252C] mb-5 grid w-full" aria-live="polite" aria-atomic="true">
                    @foreach ($heroQuotes as $idx => $quote)
                        <span class="hero-headline-slide col-start-1 row-start-1 flex flex-col justify-center {{ $idx === 0 ? 'is-active' : '' }}"
                              data-hero-slide="{{ $idx }}"
                              aria-hidden="{{ $idx === 0 ? 'false' : 'true' }}">
                            <span class="hero-quote-lead block">{{ $quote['lead'] }}</span>
                            <span class="hero-quote-accent block text-[#E5652F]">{{ $quote['accent'] }}</span>
                        </span>
                    @endforeach
                </h1>

                <p class="hero-pose-2 font-jakarta text-[16.5px] leading-[1.65] text-[#262722]/80 max-w-[44ch] mb-8">
                    We run social media, SEO, Google Ads, video production, websites, and WhatsApp automation from one in-house team.
                </p>

                <div class="hero-pose-3 flex flex-wrap items-center gap-6">
                    <a href="#contact" class="inline-flex items-center justify-center h-[52px] px-6 rounded-[10px] bg-[#E5652F] hover:bg-[#24252C] text-white font-display font-semibold text-[15.5px] tracking-[-0.02em] transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                        Start a Project
                    </a>
                    <a href="#agency-reel" class="group inline-flex items-center gap-3.5 font-display font-semibold text-[15.5px] tracking-[-0.015em] text-[#24252C] hover:text-[#E5652F] transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] rounded-full pr-2">
                        <span class="w-[52px] h-[52px] rounded-full border-2 border-[#24252C] ring-[8px] ring-[#E5652F]/[0.14] group-hover:border-[#E5652F] group-hover:bg-[#E5652F] group-hover:text-white group-hover:ring-[#E5652F]/[0.22] flex items-center justify-center transition-all duration-200 text-[#24252C]">
                            <span class="material-symbols-outlined text-[20px] ml-0.5" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">play_arrow</span>
                        </span>
                        <span>Watch Agency Reel</span>
                    </a>
                </div>
            </div>

            <!-- Subtle Vertical Follow Strip on Wide Screens -->
            <div class="hidden xl:flex flex-col items-center gap-3 absolute right-7 top-1/2 -translate-y-1/2 select-none" aria-label="Agency Contact Links">
                <div class="writing-vertical-rl rotate-180 flex items-center gap-3 font-jakarta text-[12.5px] font-medium text-[#24252C]/70">
                    <span>Follow Us</span>
                    <span class="w-px h-4 bg-[#24252C]/25 inline-block"></span>
                    <a href="{{ route('contact.show') }}" class="text-[#24252C] hover:text-[#E5652F] transition-colors">Wa.</a>
                    <a href="{{ route('work.index') }}" class="text-[#24252C] hover:text-[#E5652F] transition-colors">Work</a>
                </div>
            </div>
        </div>

    </div>
</section>

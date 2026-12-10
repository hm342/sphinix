@props([
    'settings' => [],
])
@php
    $highlights = [
        [
            'title' => 'How we manage every campaign in-house',
            'desc' => 'Copywriters, designers, video editors, Google Ads buyers, and full-stack developers work out of our Parimal Chowk office and Mokhdaji Circle studio with zero outsourcing.',
            'open' => true,
        ],
        [
            'title' => 'Clients & industries we partner with',
            'desc' => ($settings['clients_count_label'] ?? '150+') . ' Clients Worldwide across healthcare, e-commerce, jewelry, real estate, and industrial manufacturing.',
            'open' => false,
        ],
        [
            'title' => 'In-house software built alongside client services',
            'desc' => 'ChatBox 360 · Social 360 · Aaj Ka Graphic — purpose-built automation tools running natively alongside client marketing accounts.',
            'open' => false,
        ],
    ];
@endphp
<section class="bg-[rgba(154,146,119,0.08)] border-b border-[#888889]/[0.16] overflow-x-clip">
    <div class="grid grid-cols-1 lg:grid-cols-2">
        <!-- Left Image + Flush-Bottom Ohio Overlay Stat Cards -->
        <div class="relative min-h-[400px] lg:min-h-[600px] overflow-hidden bg-[#EAE3D8]">
            <img src="{{ asset('images/impact_collaboration.jpg') }}" alt="Sphinix Marketing team reviewing client campaigns in Bhavnagar" class="w-full h-full object-cover object-center" loading="lazy" decoding="async">
            <div class="pointer-events-none hidden sm:block absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-[#24252C]/25 to-transparent" aria-hidden="true"></div>

            <div data-reveal style="--stagger: 1;" class="sm:absolute sm:left-[12%] sm:right-0 sm:bottom-0 grid grid-cols-1 sm:grid-cols-2 items-stretch">
                <div class="bg-[#E5652F]/[0.92] backdrop-blur-sm text-white px-7 py-7 sm:px-8 sm:py-8 flex flex-col justify-center gap-3">
                    <span class="hero-stat-value tabular-nums">{{ $settings['projects_count_label'] ?? '700+' }}</span>
                    <p class="font-jakarta font-medium text-[14.5px] leading-[1.45] text-white/85">Projects delivered across {{ $settings['industries_count_label'] ?? '15+' }} industries.</p>
                </div>
                <div class="bg-[#24252C]/[0.92] backdrop-blur-md text-white px-7 py-7 sm:px-8 sm:py-8 flex flex-col justify-center">
                    <p class="font-jakarta text-[15px] leading-[1.58] text-white/80">
                        Affordable <strong class="font-semibold text-white">digital marketing and web builds</strong> for small businesses &amp; corporate teams since 2017.
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Story + Contained Accordion -->
        <div data-reveal style="--stagger: 2;" class="flex flex-col justify-center px-6 py-16 sm:px-12 lg:px-16 xl:px-20 lg:py-20">
            <div class="max-w-xl flex flex-col items-start gap-6">
                <div class="flex flex-col gap-2.5">
                    <span class="font-jakarta font-medium text-[14.5px] text-[#262722]/80">Our Expertise</span>
                    <h2 class="font-display font-semibold text-[34px] sm:text-[42px] leading-[1.06] tracking-[-0.035em] text-[#24252C] text-balance">
                        Built in Bhavnagar <span class="text-[#E5652F]">since 2017.</span>
                    </h2>
                </div>

                <p class="font-jakarta text-[16px] leading-[1.65] text-[#262722]/80 text-pretty">
                    We started in 2017 with a practical goal: give growing companies marketing systems and websites that generate measurable leads without enterprise agency bloat.
                </p>

                <div class="w-full flex flex-col gap-2.5">
                    @foreach ($highlights as $item)
                        <details name="about-expertise" class="group rounded-[16px] transition-colors open:bg-white/85 border border-transparent open:border-[#888889]/[0.14]" @if($item['open']) open @endif>
                            <summary class="px-5 py-4 flex items-center justify-between gap-4 cursor-pointer list-none font-display font-semibold text-[16px] text-[#24252C]">
                                <span>{{ $item['title'] }}</span>
                                <span class="material-symbols-outlined text-[20px] text-[#24252C]/70 shrink-0 transition-transform duration-200 group-open:rotate-45" aria-hidden="true">add</span>
                            </summary>
                            <div class="px-5 pb-5">
                                <p class="font-jakarta text-[14.5px] leading-[1.6] text-[#262722]/80">{{ $item['desc'] }}</p>
                            </div>
                        </details>
                    @endforeach
                </div>

                <div class="mt-2 flex flex-wrap items-center gap-3.5">
                    <a href="{{ route('about') }}" class="inline-flex items-center justify-center h-[48px] px-6 rounded-[10px] bg-[#E5652F] hover:bg-[#24252C] text-white font-display font-semibold text-[15px] tracking-[-0.015em] transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                        Explore Our Agency
                    </a>
                    @if (! empty($settings['company_profile_pdf']))
                        <a href="{{ route('company-profile.download') }}"
                           class="inline-flex items-center justify-center gap-2 h-[48px] px-5 rounded-[10px] border border-[#24252C]/20 bg-white hover:border-[#E5652F] text-[#24252C] hover:text-[#A83300] font-display font-semibold text-[15px] tracking-[-0.015em] transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                            <svg class="w-[17px] h-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3v12m0 0l-4.5-4.5M12 15l4.5-4.5"/>
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                            </svg>
                            <span>Download Company Profile</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

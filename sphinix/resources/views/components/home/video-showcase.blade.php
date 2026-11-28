@props([
    'videoUrl' => '',
    'settings' => [],
])
<section id="agency-reel" class="bg-white border-b border-[#888889]/[0.16] overflow-x-clip">
    <div class="grid grid-cols-1 lg:grid-cols-2">
        <!-- Left Copy + Ohio KPI Card -->
        <div class="flex flex-col justify-center px-6 py-16 sm:px-12 lg:pl-16 xl:pl-24 lg:pr-12 lg:py-24">
            <div class="max-w-lg flex flex-col items-start gap-6">
                <div class="flex flex-col gap-2.5">
                    <span class="font-jakarta font-medium text-[14.5px] text-[#262722]/80">Creative Studio · Mokhdaji Circle</span>
                    <h2 class="font-display font-semibold text-[34px] sm:text-[42px] leading-[1.06] tracking-[-0.035em] text-[#24252C]">
                        Studio production &amp; <span class="text-[#E5652F]">measurable growth.</span>
                    </h2>
                </div>

                <p class="font-jakarta text-[16px] leading-[1.65] text-[#262722]/80">
                    From monthly vertical reels and corporate brand films to automated WhatsApp funnels, every creative asset connects directly to your acquisition metrics.
                </p>

                <div class="w-full rounded-[20px] bg-[rgba(154,146,119,0.08)] p-4 sm:p-5 flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center shrink-0 ring-4 ring-[#E5652F]/20">
                        <span class="font-display font-semibold text-[18px] text-[#E5652F] tabular-nums">{{ $settings['clients_count_label'] ?? '150+' }}</span>
                    </div>
                    <p class="font-jakarta text-[14px] leading-[1.5] text-[#24252C]">
                        Active brands across {{ $settings['industries_count_label'] ?? '15+' }} industries scaling video reels, paid campaigns, and web builds.
                    </p>
                </div>

                <a href="{{ route('work.index') }}" class="inline-flex items-center justify-center h-[48px] px-6 rounded-[10px] bg-[#E5652F] hover:bg-[#24252C] text-white font-display font-semibold text-[15px] tracking-[-0.015em] transition-colors duration-200">
                    Explore Success Stories
                </a>
            </div>
        </div>

        <!-- Right Full-Bleed Studio Reel Visual -->
        <div class="relative min-h-[360px] lg:min-h-[560px] overflow-hidden case-video-stage bg-[#24252C]"
             data-video-src="{{ $videoUrl }}"
             data-video-title="Sphinix Marketing Agency Showreel"
             data-video-poster="{{ asset('images/video_showcase_reel.jpg') }}">
            <img src="{{ asset('images/video_showcase_reel.jpg') }}" alt="Sphinix Marketing video production team and setup" class="w-full h-full object-cover object-center" loading="lazy" decoding="async">
            <div class="absolute inset-0 bg-[#24252C]/35 flex flex-col items-center justify-center gap-3 px-6 text-center">
                <a href="{{ route('work.index') }}" aria-label="Explore Sphinix Marketing case studies and video work" class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#24252C]/[0.92] text-white ring-[10px] ring-white/25 hover:bg-[#E5652F] hover:scale-105 transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                    <span class="material-symbols-outlined text-[28px] ml-0.5" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">play_arrow</span>
                </a>
            </div>
        </div>
    </div>
</section>

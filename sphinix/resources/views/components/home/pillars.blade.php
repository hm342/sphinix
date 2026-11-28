@php
    $pillars = [
        ['icon' => 'groups', 'title' => 'In-House Team', 'desc' => 'Strategists, designers, video editors, and developers working in Bhavnagar.'],
        ['icon' => 'route', 'title' => 'Clear Process', 'desc' => 'Step-by-step setup from account audit to launch and monthly adjustments.'],
        ['icon' => 'hub', 'title' => 'Marketing Tools', 'desc' => 'Standard SEO and ad tools paired with our ChatBox 360 and Social 360 software.'],
        ['icon' => 'monitoring', 'title' => 'Direct Reporting', 'desc' => 'Plain monthly numbers covering traffic, ad spend, leads, and WhatsApp replies.'],
    ];
@endphp
<section class="bg-white border-b border-[#888889]/[0.16]">
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#888889]/[0.16]">
        @foreach ($pillars as $idx => $pillar)
            <div data-reveal style="--stagger: {{ $idx }};" class="px-7 py-10 lg:py-12 flex flex-col items-center text-center gap-3">
                <div class="w-[52px] h-[52px] rounded-[16px] bg-[rgba(154,146,119,0.08)] flex items-center justify-center text-[#E5652F] mb-1">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $pillar['icon'] }}</span>
                </div>
                <h2 class="font-display font-semibold text-[18.5px] leading-[1.3] tracking-[-0.02em] text-[#24252C]">{{ $pillar['title'] }}</h2>
                <p class="font-jakarta text-[14.5px] leading-[1.6] text-[#262722]/75 max-w-[28ch]">{{ $pillar['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>

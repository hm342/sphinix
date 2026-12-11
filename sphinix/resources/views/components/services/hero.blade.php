@props([
    'serviceNum',
    'serviceName',
    'headline',
    'accentWord',
    'description',
    'ctaLabel' => 'Start a Project',
    'toolsSummary' => '',
    'partnerBadges' => [],
    'image',
    'imageAlt',
])
<section class="bg-[#F7F6F4] pt-32 pb-16 lg:pt-36 lg:pb-20 px-6 border-b border-[#888889]/[0.16]">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <div class="lg:col-span-7 flex flex-col gap-5">
            <nav aria-label="Breadcrumb" class="hero-pose-1 flex items-center gap-2 font-jakarta text-[12.5px] text-[#262722]/65">
                <a href="{{ route('home') }}" class="hover:text-[#A83300] transition-colors">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('services.index') }}" class="hover:text-[#A83300] transition-colors">Services</a>
                <span aria-hidden="true">/</span>
                <span class="font-medium text-[#24252C]">{{ $serviceName }}</span>
            </nav>

            <h1 class="hero-pose-1 font-display font-semibold text-[36px] sm:text-[46px] lg:text-[54px] leading-[1.04] tracking-[-0.035em] text-[#24252C] text-balance">
                {{ $headline }} <span class="text-[#E5652F]">{{ $accentWord }}</span>
            </h1>

            <p class="hero-pose-2 font-jakarta text-[16.5px] sm:text-[17px] leading-[1.65] text-[#262722]/80 max-w-[52ch]">
                {{ $description }}
            </p>

            @if (count($partnerBadges) > 0)
                <div class="hero-pose-2 flex flex-wrap items-center gap-3 pt-0.5">
                    @foreach ($partnerBadges as $badge)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-[8px] bg-white border border-[#888889]/[0.18] font-jakarta text-[12px] font-semibold text-[#24252C]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#E5652F]" aria-hidden="true"></span>
                            {{ $badge }}
                        </span>
                    @endforeach
                </div>
            @endif

            <div class="hero-pose-3 flex flex-wrap items-center gap-5 pt-2">
                <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center gap-2 h-[48px] px-6 rounded-[10px] bg-[#E5652F] hover:bg-[#24252C] text-white font-display font-semibold text-[15px] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                    <span>{{ $ctaLabel }}</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
                @if ($toolsSummary)
                    <span class="font-jakarta text-[13px] text-[#262722]/65">{{ $toolsSummary }}</span>
                @endif
            </div>
        </div>

        <div class="hero-pose-img lg:col-span-5 flex items-center justify-center">
            <div class="w-full max-w-[440px] rounded-[16px] bg-white p-4 sm:p-5 border border-[#888889]/[0.14]">
                <img src="{{ asset($image) }}"
                     alt="{{ $imageAlt }}"
                     class="w-full h-auto object-contain"
                     loading="eager"
                     fetchpriority="high"
                     decoding="async">
            </div>
        </div>
    </div>
</section>

@props([
    'variant' => 'warm',
    'title',
    'description' => null,
    'primaryLabel' => 'Partner With Us',
    'primaryHref' => null,
    'secondaryLabel' => null,
    'secondaryHref' => null,
])
@php
    $primaryHref = $primaryHref ?? route('contact.show');
    $isDark = $variant === 'dark';
@endphp
<section class="{{ $isDark ? 'py-20 px-6 bg-[#24252C] text-white border-b border-white/[0.08]' : 'py-20 px-6 bg-[rgba(154,146,119,0.08)] border-b border-[#888889]/[0.16]' }}">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-8">
        <div class="flex flex-col gap-3 max-w-xl">
            <h2 class="{{ $isDark ? 'font-display font-semibold text-[32px] sm:text-[38px] leading-[1.1] tracking-[-0.03em] text-white' : 'font-display font-semibold text-[32px] sm:text-[38px] leading-[1.1] tracking-[-0.03em] text-[#24252C]' }}">
                {{ $title }}
            </h2>
            @if ($description)
                <p class="{{ $isDark ? 'font-jakarta text-[16px] leading-[1.6] text-white/75' : 'font-jakarta text-[16px] leading-[1.6] text-[#262722]/80' }}">
                    {{ $description }}
                </p>
            @endif
        </div>

        <div data-reveal class="flex flex-wrap items-center gap-4 shrink-0">
            <a href="{{ $primaryHref }}" class="inline-flex items-center justify-center gap-2 h-[48px] px-6 rounded-[10px] bg-[#E5652F] {{ $isDark ? 'hover:bg-white hover:text-[#24252C]' : 'hover:bg-[#24252C]' }} text-white font-display font-semibold text-[15px] transition-colors">
                <span>{{ $primaryLabel }}</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>

            @if ($secondaryLabel && $secondaryHref)
                <a href="{{ $secondaryHref }}" class="{{ $isDark ? 'inline-flex items-center justify-center gap-2 h-[48px] px-6 rounded-[10px] border border-white/20 text-white font-display font-semibold text-[15px] hover:bg-white/10 transition-colors' : 'inline-flex items-center justify-center gap-2 h-[48px] px-6 rounded-[10px] bg-white border border-[#888889]/[0.2] text-[#24252C] font-display font-semibold text-[15px] hover:border-[#E5652F] transition-colors' }}">
                    {{ $secondaryLabel }}
                </a>
            @endif
        </div>
    </div>
</section>

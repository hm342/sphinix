@props([
    'activeNav' => 'none',
    'solid' => false,
    'megaServices' => null,
    'siteSettings' => [],
])
@php
    $servicesMenu = collect($megaServices ?? []);
    $desktopClass = static fn (string $key): string => $activeNav === $key
        ? 'nav-link px-3.5 py-1.5 rounded-[12px] font-jakarta font-semibold text-[15px] text-[#E5652F] transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] whitespace-nowrap'
        : 'nav-link px-3.5 py-1.5 rounded-[12px] font-jakarta font-medium text-[15px] text-[#24252C] hover:text-[#E5652F] transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] whitespace-nowrap';
    $mobileClass = static fn (string $key): string => $activeNav === $key
        ? 'group flex items-center justify-between py-3 px-3 rounded-[10px] bg-[#FFF7F2] font-display font-semibold text-[22px] leading-[1.2] tracking-[-0.02em] text-[#A83300] transition-colors duration-150'
        : 'group flex items-center justify-between py-3 px-3 rounded-[10px] font-display font-semibold text-[22px] leading-[1.2] tracking-[-0.02em] text-[#24252C] hover:bg-[#F7F6F4] hover:text-[#E5652F] transition-colors duration-150';
@endphp
<header id="site-header" class="fixed top-0 inset-x-0 z-50 h-[100px] {{ $solid ? 'header-solid' : '' }}">
    <div class="w-full px-6 h-full flex items-center justify-between gap-4 relative">

        <!-- Left Group: Circular Menu Trigger + Brand Wordmark -->
        <div class="flex items-center gap-4 shrink-0">
            <button id="mobile-menu-btn" type="button" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-menu" class="inline-flex items-center justify-center w-[52px] h-[52px] rounded-full bg-[rgba(154,146,119,0.08)] hover:bg-[rgba(154,146,119,0.16)] text-[#24252C] transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                <svg id="mobile-menu-icon" class="w-[18px] h-[12px] transition-transform duration-200" viewBox="0 0 18 12" fill="none" aria-hidden="true">
                    <path class="menu-line-top origin-center transition-transform duration-200" d="M1 3H17" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"/>
                    <path class="menu-line-bottom origin-center transition-transform duration-200" d="M1 9H17" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"/>
                </svg>
            </button>

            <a href="{{ route('home') }}" class="flex items-center shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] rounded-md" aria-label="Sphinix Marketing Home">
                <img src="{{ asset('images/sphinix_logo.webp') }}" alt="Sphinix Marketing" class="h-9 sm:h-[42px] w-auto object-contain" loading="eager" decoding="async">
            </a>
        </div>

        <!-- Centered Contained Pill Navigation (Matches Ohio Demo27) -->
        <nav id="nav-pill" aria-label="Primary Navigation" class="hidden lg:flex items-center px-[6px] py-[8px] h-[44px] rounded-[16px] lg:absolute lg:left-1/2 lg:-translate-x-1/2">
            <a href="{{ route('home') }}" class="{{ $desktopClass('home') }}" @if($activeNav === 'home') aria-current="page" @endif>
                Home
            </a>

            <!-- Services with Accessible Mega Menu -->
            <div class="relative" id="services-nav-item">
                <button type="button" id="services-nav-btn" aria-haspopup="true" aria-expanded="false" class="{{ $activeNav === 'services' ? 'nav-link px-3.5 py-1.5 rounded-[12px] font-jakarta font-semibold text-[15px] text-[#E5652F] transition-colors duration-150 inline-flex items-center gap-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] whitespace-nowrap' : 'nav-link px-3.5 py-1.5 rounded-[12px] font-jakarta font-medium text-[15px] text-[#24252C] hover:text-[#E5652F] transition-colors duration-150 inline-flex items-center gap-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] whitespace-nowrap' }}">
                    <span>Services</span>
                    <span id="services-chevron" class="material-symbols-outlined text-[16px] text-[#24252C]/70 transition-transform duration-150" aria-hidden="true">keyboard_arrow_down</span>
                </button>

                <!-- Mega Menu Panel -->
                <div id="services-mega" class="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-[560px] bg-white border border-black/[0.08] rounded-[16px] shadow-[0_18px_40px_-14px_rgba(36,37,44,0.14)] opacity-0 invisible translate-y-1 transition-all duration-200 ease-out pointer-events-none">
                    <div class="p-4 grid grid-cols-2 gap-1">
                        @foreach ($servicesMenu as $svc)
                            <a href="{{ $svc->public_href }}" class="mega-item flex items-start gap-3 p-2.5 rounded-[10px] hover:bg-[#FFF7F2] transition-colors duration-150 group/item">
                                <span class="material-symbols-outlined text-[20px] text-[#E5652F] mt-0.5 shrink-0" aria-hidden="true">{{ $svc->nav_icon }}</span>
                                <span class="flex flex-col gap-0.5">
                                    <span class="font-display font-semibold text-[14px] text-[#24252C] group-hover/item:text-[#E5652F] transition-colors duration-150">{{ $svc->nav_title }}</span>
                                    <span class="font-jakarta text-[12px] text-[#262722]/75 leading-snug">{{ $svc->nav_desc }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                    <div class="border-t border-black/[0.08] px-4 py-2.5 flex items-center justify-between bg-[#FAF9F6] rounded-b-[16px]">
                        <span class="font-jakarta text-[12px] text-[#262722]/70">{{ $siteSettings['clients_count_label'] ?? '150+' }} clients across {{ $siteSettings['industries_count_label'] ?? '15+' }} industries</span>
                        <a href="{{ route('services.index') }}" class="font-display font-semibold text-[13px] text-[#E5652F] hover:text-[#24252C] flex items-center gap-1 transition-colors duration-150">
                            View all services
                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            <a href="{{ route('work.index') }}" class="{{ $desktopClass('work') }}" @if($activeNav === 'work') aria-current="page" @endif>
                Work
            </a>
            <a href="{{ route('about') }}" class="{{ $desktopClass('about') }}" @if($activeNav === 'about') aria-current="page" @endif>
                About
            </a>
            <a href="{{ route('insights.index') }}" class="{{ $desktopClass('insights') }}" @if($activeNav === 'insights') aria-current="page" @endif>
                Insights
            </a>
            <a href="{{ route('contact.show') }}" class="{{ $desktopClass('contact') }}" @if($activeNav === 'contact') aria-current="page" @endif>
                Contact
            </a>
        </nav>

        <!-- Right CTA Actions (Matches Ohio Demo27 spacing & button styling) -->
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('contact.show') }}" class="hidden md:inline-flex items-center justify-center h-[44px] px-4 rounded-[10px] font-display font-semibold text-[14.5px] tracking-[-0.015em] text-[#E5652F] hover:text-[#24252C] hover:bg-[rgba(154,146,119,0.08)] transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                Book a Call
            </a>
            <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center h-[44px] px-5 rounded-[10px] bg-[#E5652F] hover:bg-[#24252C] text-white font-display font-semibold text-[14.5px] tracking-[-0.015em] transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                Partner With Us
            </a>
        </div>
    </div>
</header>

<!-- Slide-Over Side Menu Drawer -->
<div id="mobile-menu" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true" aria-label="Site Navigation" aria-hidden="true">
    <div id="side-menu-backdrop" class="absolute inset-0 bg-[#24252C]/35 opacity-0 transition-opacity duration-200 ease-out"></div>

    <nav id="side-menu-panel"
         aria-label="Side Menu Navigation"
         class="relative h-full w-full max-w-[420px] bg-white border-r border-[#888889]/[0.16] shadow-[0_24px_64px_-16px_rgba(36,37,44,0.22)] flex flex-col justify-between overflow-y-auto -translate-x-full transition-transform duration-300">
        <div>
            <!-- Drawer Header -->
            <div class="h-[88px] px-6 border-b border-[#888889]/[0.14] flex items-center justify-between gap-4 shrink-0">
                <div class="flex items-center gap-3.5">
                    <button id="side-menu-close"
                            type="button"
                            aria-label="Close navigation menu"
                            class="inline-flex items-center justify-center w-[44px] h-[44px] rounded-full bg-[rgba(154,146,119,0.1)] hover:bg-[#24252C] text-[#24252C] hover:text-white transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                    <a href="{{ route('home') }}" class="flex items-center shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F] rounded-md" aria-label="Sphinix Marketing Home">
                        <img src="{{ asset('images/sphinix_logo.webp') }}" alt="Sphinix Marketing" class="h-9 w-auto object-contain" loading="lazy" decoding="async">
                    </a>
                </div>
                <span class="font-jakarta text-[12.5px] font-medium text-[#262722]/60">Menu</span>
            </div>

            <!-- Primary Links -->
            <div class="px-4 py-6 flex flex-col gap-1">
                <a href="{{ route('home') }}" class="{{ $mobileClass('home') }}" @if($activeNav === 'home') aria-current="page" @endif>
                    <span>Home</span>
                    <span class="material-symbols-outlined text-[18px] opacity-0 group-hover:opacity-100 {{ $activeNav === 'home' ? '!opacity-100' : '' }} transition-opacity" aria-hidden="true">arrow_forward</span>
                </a>

                <div>
                    <button type="button"
                            id="mobile-services-btn"
                            aria-expanded="false"
                            aria-controls="mobile-services-panel"
                            class="w-full group flex items-center justify-between py-3 px-3 rounded-[10px] font-display font-semibold text-[22px] leading-[1.2] tracking-[-0.02em] {{ $activeNav === 'services' ? 'bg-[#FFF7F2] text-[#A83300]' : 'text-[#24252C] hover:bg-[#F7F6F4] hover:text-[#E5652F]' }} transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E5652F]">
                        <span>Services</span>
                        <span id="mobile-services-chevron" class="material-symbols-outlined text-[20px] text-[#24252C]/65 transition-transform duration-150" aria-hidden="true">keyboard_arrow_down</span>
                    </button>
                    <div id="mobile-services-panel" class="hidden flex-col gap-0.5 pl-3 pr-2 py-2 mt-1 border-l-2 border-[#E5652F]/25 ml-3">
                        @foreach ($servicesMenu as $svc)
                            <a href="{{ $svc->public_href }}" class="flex items-center gap-2.5 py-2 px-2.5 rounded-[8px] font-jakarta font-medium text-[14px] text-[#262722]/85 hover:bg-[#FFF7F2] hover:text-[#A83300] transition-colors">
                                <span class="material-symbols-outlined text-[17px] text-[#E5652F] shrink-0" aria-hidden="true">{{ $svc->nav_icon }}</span>
                                <span>{{ $svc->nav_title === 'Social Media' ? 'Social Media Marketing' : $svc->nav_title }}</span>
                            </a>
                        @endforeach
                        <a href="{{ route('services.index') }}" class="mt-1 inline-flex items-center gap-1.5 py-2 px-2.5 font-display font-semibold text-[13.5px] text-[#A83300] hover:text-[#24252C] transition-colors">
                            <span>View all services</span>
                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <a href="{{ route('work.index') }}" class="{{ $mobileClass('work') }}" @if($activeNav === 'work') aria-current="page" @endif>
                    <span>Work</span>
                    <span class="material-symbols-outlined text-[18px] opacity-0 group-hover:opacity-100 {{ $activeNav === 'work' ? '!opacity-100' : '' }} transition-opacity" aria-hidden="true">arrow_forward</span>
                </a>
                <a href="{{ route('about') }}" class="{{ $mobileClass('about') }}" @if($activeNav === 'about') aria-current="page" @endif>
                    <span>About</span>
                    <span class="material-symbols-outlined text-[18px] opacity-0 group-hover:opacity-100 {{ $activeNav === 'about' ? '!opacity-100' : '' }} transition-opacity" aria-hidden="true">arrow_forward</span>
                </a>
                <a href="{{ route('insights.index') }}" class="{{ $mobileClass('insights') }}" @if($activeNav === 'insights') aria-current="page" @endif>
                    <span>Insights</span>
                    <span class="material-symbols-outlined text-[18px] opacity-0 group-hover:opacity-100 {{ $activeNav === 'insights' ? '!opacity-100' : '' }} transition-opacity" aria-hidden="true">arrow_forward</span>
                </a>
                <a href="{{ route('contact.show') }}" class="{{ $mobileClass('contact') }}" @if($activeNav === 'contact') aria-current="page" @endif>
                    <span>Contact</span>
                    <span class="material-symbols-outlined text-[18px] opacity-0 group-hover:opacity-100 {{ $activeNav === 'contact' ? '!opacity-100' : '' }} transition-opacity" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>

        <!-- Drawer Footer: Quick Actions & Bhavnagar Contact -->
        <div class="px-6 py-6 bg-[#F7F6F4] border-t border-[#888889]/[0.16] flex flex-col gap-5 shrink-0">
            <div class="grid grid-cols-2 gap-2.5">
                <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center h-[44px] px-3 rounded-[10px] border border-[#24252C]/20 bg-white hover:border-[#E5652F] font-display font-semibold text-[14px] text-[#24252C] hover:text-[#A83300] transition-colors">
                    Book a Call
                </a>
                <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center h-[44px] px-3 rounded-[10px] bg-[#E5652F] hover:bg-[#24252C] text-white font-display font-semibold text-[14px] transition-colors">
                    Partner With Us
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1 font-jakarta text-[13px]">
                <div class="flex flex-col gap-0.5">
                    <span class="text-[12px] text-[#262722]/60">Head Office · Bhavnagar</span>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['primary_phone'] ?? '+917048239155') }}" class="font-medium text-[#24252C] hover:text-[#A83300] tabular-nums transition-colors">
                        {{ $siteSettings['primary_phone'] ?? '+91 7048239155' }}
                    </a>
                </div>
                <div class="flex flex-col gap-0.5">
                    <span class="text-[12px] text-[#262722]/60">Direct Email</span>
                    <a href="mailto:{{ $siteSettings['primary_email'] ?? 'info@sphinixmarketing.com' }}" class="font-medium text-[#24252C] hover:text-[#A83300] truncate transition-colors">
                        {{ $siteSettings['primary_email'] ?? 'info@sphinixmarketing.com' }}
                    </a>
                </div>
            </div>
        </div>
    </nav>
</div>

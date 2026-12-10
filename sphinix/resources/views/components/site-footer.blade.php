@props([
    'activeNav' => 'none',
    'siteSettings' => [],
])
@php
    $footerLinks = [
        ['key' => 'about', 'label' => 'About', 'href' => route('about')],
        ['key' => 'services', 'label' => 'Services', 'href' => route('services.index')],
        ['key' => 'products', 'label' => 'Products', 'href' => route('products.index')],
        ['key' => 'work', 'label' => 'Work', 'href' => route('work.index')],
        ['key' => 'insights', 'label' => 'Insights', 'href' => route('insights.index')],
        ['key' => 'contact', 'label' => 'Contact', 'href' => route('contact.show')],
        ['key' => 'privacy', 'label' => 'Privacy Policy', 'href' => route('privacy-policy')],
    ];
    $stripChannels = [
        ['label' => 'Social Media', 'href' => route('services.social')],
        ['label' => 'SEO & Maps', 'href' => route('services.seo')],
        ['label' => 'Google Ads', 'href' => route('services.google-ads')],
        ['label' => 'Video Studio', 'href' => route('services.video')],
        ['label' => 'Web & Apps', 'href' => route('services.dev')],
        ['label' => 'ChatBox 360', 'href' => route('products.index') . '#chatbox360'],
    ];
@endphp
<footer class="bg-[#24252C] text-white/75">
    <!-- Ohio Style 6-Column Interactive Strip -->
    <div class="border-b border-white/[0.08]">
        <div class="max-w-7xl mx-auto grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 divide-y sm:divide-y-0 sm:divide-x divide-white/[0.08]">
            @foreach ($stripChannels as $channel)
                <a href="{{ $channel['href'] }}" class="h-[88px] px-4 flex items-center justify-center font-display font-medium text-[15px] text-white/75 hover:bg-white/[0.06] hover:text-white transition-colors">
                    {{ $channel['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="max-w-7xl mx-auto py-16 px-6 flex flex-col gap-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div class="flex flex-col gap-3">
                <span class="font-display font-semibold text-[17px] text-white">Head Office</span>
                <p class="font-jakarta text-[14.5px] leading-[1.6] text-white/70">
                    {{ $siteSettings['head_office_address'] ?? 'B-3, Shantiniketan Complex, Parimal Chowk, Waghawadi Road, Bhavnagar - 364001, Gujarat, India' }}
                </p>
                <span class="font-jakarta font-medium text-[14px] text-white tabular-nums">{{ $siteSettings['primary_phone'] ?? '+91 7048239155' }}</span>
            </div>

            <div class="flex flex-col gap-3">
                <span class="font-display font-semibold text-[17px] text-white">Creative Studio</span>
                <p class="font-jakarta text-[14.5px] leading-[1.6] text-white/70">
                    {{ $siteSettings['studio_address'] ?? 'Swastik Complex, Mokhdaji Circle, Bhavnagar, Gujarat, India' }}
                </p>
                <span class="font-jakarta font-medium text-[14px] text-white tabular-nums">{{ $siteSettings['studio_phone'] ?? '+91 9081711900' }}</span>
            </div>

            <div class="flex flex-col gap-3">
                <span class="font-display font-semibold text-[17px] text-white">Products &amp; Web</span>
                <ul class="flex flex-col gap-2 font-jakarta text-[14.5px] text-white/75">
                    <li><a href="{{ route('products.index') }}#chatbox360" class="hover:text-[#E5652F] transition-colors">ChatBox 360 Suite</a></li>
                    <li><a href="{{ route('products.index') }}#social360" class="hover:text-[#E5652F] transition-colors">Social 360 Suite</a></li>
                    <li><a href="{{ route('products.index') }}#aajkagraphic" class="hover:text-[#E5652F] transition-colors">Aaj Ka Graphic</a></li>
                    <li><a href="{{ route('services.index') }}" class="hover:text-[#E5652F] transition-colors">All Services</a></li>
                </ul>
            </div>

            <div class="flex flex-col gap-3">
                <span class="font-display font-semibold text-[17px] text-white">Stay Updated</span>
                <p class="font-jakarta text-[14px] leading-[1.55] text-white/70">Direct updates and product questions: {{ $siteSettings['primary_email'] ?? 'info@sphinixmarketing.com' }}</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form flex gap-2 pt-1" novalidate>
                    @csrf
                    <input type="email" name="email" placeholder="Work email" aria-label="Work email address" class="flex-1 min-w-0 h-[44px] px-3.5 rounded-[10px] border border-white/[0.14] bg-white/[0.07] text-white placeholder:text-white/45 font-jakarta text-[14px] focus:outline-none focus:ring-2 focus:ring-[#E5652F]">
                    <button type="submit" class="h-[44px] px-4 rounded-[10px] bg-[#E5652F] hover:bg-white text-white hover:text-[#24252C] font-display font-semibold text-[14px] transition-colors">
                        Join
                    </button>
                </form>
                <p class="newsletter-status font-jakarta text-[12px] text-white/70" aria-live="polite">
                    @if (session('newsletter_success'))
                        {{ session('newsletter_success') }}
                    @endif
                </p>
            </div>
        </div>

        <div class="pt-8 border-t border-white/[0.08] flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="font-jakarta text-[13px] text-white/55">© {{ date('Y') }} Sphinix Marketing. Results Driven Agency. All rights reserved.</p>
            <div class="flex flex-wrap items-center gap-6 font-jakarta text-[13px] text-white/70">
                @foreach ($footerLinks as $link)
                    <a href="{{ $link['href'] }}" class="{{ $activeNav === $link['key'] ? 'text-[#E5652F] font-semibold' : 'hover:text-white transition-colors' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</footer>

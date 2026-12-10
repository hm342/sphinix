@php
    $homeFaqSchema = $homeFaqs->isNotEmpty() ? [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $homeFaqs->map(static fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq->question,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq->answer,
            ],
        ])->values()->all(),
    ] : null;
@endphp
<x-layouts.app
    title="Sphinix Marketing — Results-Driven Digital Agency"
    description="Bhavnagar-based digital marketing agency and software studio (ChatBox 360, Social 360) working with 150+ businesses since 2017."
    og-image="images/hero_agency_team.jpg"
    og-image-alt="Sphinix Marketing strategist team in Bhavnagar"
    :structured-data="$homeFaqSchema"
    active-nav="home"
    wrapper-class="min-h-[1024px] flex flex-col">

    <x-home.hero :settings="$settings" />
    <x-home.pillars />
    <x-home.about-impact :settings="$settings" />
    <x-home.services-marquee :services="$services" />
    <x-home.work-showcase :case-studies="$caseStudies" />
    <x-home.video-showcase :video-url="$settings['agency_reel_url'] ?? ''" :settings="$settings" />
    <x-home.products-faq :faqs="$homeFaqs" />
    <x-home.clients-marquee :row1="$marqueeRow1" :row2="$marqueeRow2" :clients-count="$settings['clients_count_label'] ?? '150+'" />
    <x-home.testimonials :testimonials="$testimonials" />
    <x-home.insights-journal :featured="$featuredInsight" :entries="$homeInsights" />

    <!-- Closing CTA Section (Ohio Demo27 Full-Bleed Photo + Frosted Card) -->
    <section id="contact" class="relative py-20 lg:py-24 px-6 bg-[#24252C] overflow-hidden">
        <img src="{{ asset('images/impact_collaboration.jpg') }}" alt="Sphinix Marketing collaboration workspace" class="absolute inset-0 w-full h-full object-cover object-center" loading="lazy" decoding="async">
        <div class="pointer-events-none absolute inset-0 bg-[#24252C]/35" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto">
            <div class="max-w-[580px] rounded-[24px] bg-white/[0.94] backdrop-blur-md p-8 sm:p-11 lg:p-12 flex flex-col items-start gap-5 shadow-[0_24px_48px_-16px_rgba(24,24,27,0.25)]">
                <span class="font-jakarta font-medium text-[14px] text-[#262722]/75">Let’s Collaborate</span>

                <h2 class="font-display font-semibold text-[36px] sm:text-[44px] leading-[1.04] tracking-[-0.035em] text-[#24252C]">
                    <span class="text-[#E5652F]">Questions?</span><br>Get in touch.
                </h2>

                <p class="font-jakarta text-[16px] leading-[1.6] text-[#262722]/80 max-w-[42ch]">
                    Tell us what you need — social media, SEO, Google Ads, a website, or WhatsApp automation.
                </p>

                <div class="w-full pt-1 flex flex-wrap items-center gap-3">
                    <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center gap-2 h-[48px] px-6 rounded-[10px] bg-[#E5652F] hover:bg-[#24252C] text-white font-display font-semibold text-[15px] transition-colors">
                        <span>Partner With Us</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '917048239155' }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 h-[48px] px-5 rounded-[10px] bg-[#EDEAE4]/90 hover:bg-[#24252C] text-[#24252C] hover:text-white font-display font-semibold text-[15px] transition-colors">
                        <span>WhatsApp Team</span>
                    </a>
                </div>

                <div class="w-full pt-4 mt-1 border-t border-[#888889]/[0.2] flex flex-wrap items-center justify-between gap-3 font-jakarta text-[13.5px] text-[#262722]/80">
                    <a href="mailto:{{ $settings['primary_email'] ?? 'info@sphinixmarketing.com' }}" class="font-medium text-[#24252C] hover:text-[#E5652F] transition-colors">{{ $settings['primary_email'] ?? 'info@sphinixmarketing.com' }}</a>
                    <span class="tabular-nums">{{ $settings['primary_phone'] ?? '+91 7048239155' }} / {{ $settings['studio_phone'] ?? '+91 9081711900' }}</span>
                </div>
            </div>
        </div>
    </section>

</x-layouts.app>

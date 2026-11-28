@props([
    'faqs' => null,
])
@php
    $faqList = collect($faqs ?? []);
@endphp
<section id="products" class="py-20 lg:py-24 px-6 bg-[rgba(154,146,119,0.08)] border-b border-[#888889]/[0.16]">
    <div class="max-w-7xl mx-auto flex flex-col gap-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="flex flex-col gap-2.5 max-w-2xl">
                <span class="font-jakarta font-medium text-[14.5px] text-[#262722]/80">In-House Software</span>
                <h2 class="font-display font-semibold text-[34px] sm:text-[42px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                    Marketing tools built in-house for <span class="text-[#E5652F]">everyday business use.</span>
                </h2>
            </div>
            <a href="#contact" class="inline-flex items-center justify-center h-[44px] px-5 rounded-[10px] bg-[#EDEAE4]/80 hover:bg-[#24252C] text-[#24252C] hover:text-white font-display font-semibold text-[14.5px] transition-colors shrink-0">
                Request Product Demo
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Product 1: ChatBox 360 Suite -->
            <div data-reveal style="--stagger: 0;" class="lg:col-span-4">
                <article class="h-full bg-white rounded-[20px] p-8 flex flex-col justify-between gap-6 border border-[#888889]/[0.12]">
                    <div class="flex flex-col gap-4">
                        <header class="flex flex-col gap-1.5">
                            <h3 class="font-display font-semibold text-[23px] tracking-[-0.02em] text-[#24252C]">ChatBox 360 Suite</h3>
                            <p class="font-jakarta text-[14.5px] leading-[1.6] text-[#262722]/75">WhatsApp Business API CRM, orders, helpdesk, and chatbot workflows.</p>
                        </header>
                        <ul class="flex flex-col gap-3 border-t border-[#888889]/[0.16] pt-5">
                            @foreach (['SmartBot & 24/7 AI Agent', 'Built-in CRM & Follow-up Tracking', 'Order & Appointment Management', 'Shared Team Inbox & Broadcasts'] as $item)
                                <li class="flex items-center gap-2.5 font-jakarta text-[14.5px] text-[#24252C]">
                                    <span class="material-symbols-outlined text-[19px] text-[#E5652F] shrink-0" aria-hidden="true">check_circle</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <footer>
                        <a href="{{ route('products.index') }}#chatbox360" class="w-full inline-flex items-center justify-center h-[48px] px-6 rounded-[10px] bg-[#24252C] hover:bg-[#E5652F] text-white font-display font-semibold text-[15px] transition-colors">
                            Explore ChatBox 360
                        </a>
                    </footer>
                </article>
            </div>

            <!-- Product 2: Social 360 Suite (Ohio Scale Highlighted Card Style) -->
            <div data-reveal style="--stagger: 1;" class="lg:col-span-4">
                <article class="h-full bg-[#E5652F] text-white rounded-[20px] p-8 flex flex-col justify-between gap-6">
                    <div class="flex flex-col gap-4">
                        <header class="flex flex-col gap-1.5">
                            <h3 class="font-display font-semibold text-[23px] tracking-[-0.02em] text-white">Social 360 Suite</h3>
                            <p class="font-jakarta text-[14.5px] leading-[1.6] text-white/85">AI-assisted social media scheduling, publishing, and team analytics.</p>
                        </header>
                        <ul class="flex flex-col gap-3 border-t border-white/20 pt-5">
                            @foreach (['AI Studio Content Drafts', 'Multi-Platform Publishing & Bulk Posts', 'Visual Social Media Calendar', 'Team Collaboration & Reports'] as $item)
                                <li class="flex items-center gap-2.5 font-jakarta text-[14.5px] text-white">
                                    <span class="material-symbols-outlined text-[19px] text-white shrink-0" aria-hidden="true">check_circle</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <footer>
                        <a href="{{ route('products.index') }}#social360" class="w-full inline-flex items-center justify-center h-[48px] px-6 rounded-[10px] bg-white text-[#24252C] hover:bg-[#24252C] hover:text-white font-display font-semibold text-[15px] transition-colors">
                            Explore Social 360
                        </a>
                    </footer>
                </article>
            </div>

            <!-- FAQs Column (Ohio Contained Accordion Style) -->
            <div data-reveal style="--stagger: 2;" class="lg:col-span-4 flex flex-col gap-5 lg:pl-2">
                <div class="flex flex-col gap-1.5 pb-3 border-b border-[#888889]/[0.16]">
                    <h3 class="font-display font-semibold text-[23px] tracking-[-0.02em] text-[#24252C]">FAQs</h3>
                    <p class="font-jakarta text-[14.5px] text-[#262722]/75">Common questions before starting work together.</p>
                </div>
                <div class="flex flex-col gap-2">
                    @foreach ($faqList as $faq)
                        <details name="faq-group" class="group rounded-[16px] open:bg-white transition-colors" @if($faq->is_open_by_default) open @endif>
                            <summary class="px-4 py-3.5 flex items-center justify-between gap-4 cursor-pointer list-none font-display font-semibold text-[15px] text-[#24252C]">
                                <span>{{ $faq->question }}</span>
                                <span class="material-symbols-outlined text-[19px] text-[#24252C]/70 shrink-0 transition-transform duration-200 group-open:rotate-45" aria-hidden="true">add</span>
                            </summary>
                            <div class="px-4 pb-4">
                                <p class="font-jakarta text-[14px] leading-[1.6] text-[#262722]/75">{{ $faq->answer }}</p>
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

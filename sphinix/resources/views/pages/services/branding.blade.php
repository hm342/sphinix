@php
    $deliverables = [
        ['num' => '01', 'title' => 'Logo Design', 'desc' => 'Distinctive, scalable wordmarks and brand symbols designed to stay sharp from mobile icons to outdoor signage.'],
        ['num' => '02', 'title' => 'Brand Identity & Guidelines', 'desc' => 'Color codes, typography hierarchies, spacing rules, and tone guides that keep every vendor aligned.'],
        ['num' => '03', 'title' => 'Social Media Graphics', 'desc' => 'Cohesive post templates, campaign announcement grids, and story kits ready for fast daily publishing.'],
        ['num' => '04', 'title' => 'Marketing Collateral Design', 'desc' => 'Letterheads, visiting cards, standees, event backdrops, and print-ready sales kits.'],
        ['num' => '05', 'title' => 'Packaging Design', 'desc' => 'Shelf-ready boxes, pouches, and product labels combining regulatory clarity with strong shelf presence.'],
        ['num' => '06', 'title' => 'Brochure & Catalogue Design', 'desc' => 'Structured multi-page product catalogues and sales brochures crafted for retail and B2B distribution.'],
        ['num' => '07', 'title' => 'Infographic Design', 'desc' => 'Clear visual breakdowns that simplify complex processes, specs, and comparisons for fast scanning.'],
        ['num' => '08', 'title' => 'Pitch Deck & Presentation Design', 'desc' => 'Clean executive decks for investor pitches, dealer onboarding, and corporate sales calls.'],
    ];
    $swatches = [
        ['hex' => '#EB9131', 'label' => 'Amber Accent'],
        ['hex' => '#E65526', 'label' => 'Flame Orange'],
        ['hex' => '#A42220', 'label' => 'Crimson Red'],
        ['hex' => '#000000', 'label' => 'Carbon Black'],
    ];
    $tools = ['Adobe Photoshop', 'Adobe Illustrator', 'Adobe InDesign', 'Adobe Firefly', 'Canva', 'Figma', 'ChatGPT', '& More Technologies'];
    $steps = [
        ['num' => '01', 'title' => 'Brand Discovery & Research', 'desc' => 'Audit competitors, buyer expectations, positioning, and existing brand touchpoints.'],
        ['num' => '02', 'title' => 'Concept & Mood Board', 'desc' => 'Establish visual direction, typographic tone, color system, and mark explorations.'],
        ['num' => '03', 'title' => 'Design & Iterations', 'desc' => 'Refine the selected identity across packaging, print collateral, and digital formats.'],
        ['num' => '04', 'title' => 'Final Delivery', 'desc' => 'Hand over print-ready PDFs, vector source files, web exports, and brand usage guidelines.'],
    ];
@endphp
<x-layouts.app
    title="Branding & Design — Sphinix Marketing | Identity, Packaging & Collateral"
    description="Logo design, brand identity & guidelines, packaging design, brochures, pitch decks, and social media graphics by Sphinix Marketing."
    og-image="images/svc_04_branding.jpg"
    og-image-alt="Branding and Graphic Design by Sphinix Marketing"
    :structured-data="[
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Branding & Graphic Design',
        'provider' => ['@type' => 'Organization', 'name' => 'Sphinix Marketing'],
        'areaServed' => ['Bhavnagar', 'Gujarat', 'India'],
        'url' => route('services.branding'),
    ]"
    active-nav="services">

    <x-services.hero
        service-num="04"
        service-name="Branding & Design"
        headline="Visual identities that"
        accent-word="speak before you do."
        description="We craft visual identities that speak before you do. Turning your brand into a powerful first impression that lasts."
        cta-label="Discuss Brand Identity"
        tools-summary="Photoshop · Illustrator · InDesign · Figma · Canva"
        image="images/svc_04_branding.jpg"
        image-alt="Logo design, brand guidelines, and packaging identity system illustration" />

    <x-services.scope-index
        eyebrow="Identity & Print Systems"
        heading="Eight design disciplines"
        accent-word="under one studio."
        description="A strong brand identity builds instant recognition and trust across print packaging and digital channels."
        :items="$deliverables" />

    <!-- Brand System Specimen + Tools -->
    <section class="py-16 lg:py-20 px-6 bg-[#F7F6F4] border-b border-[#888889]/[0.16]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 flex flex-col gap-5">
                <div class="flex flex-col gap-2">
                    <span class="font-jakarta font-medium text-[14px] text-[#A83300]">System Standards</span>
                    <h2 data-reveal class="font-display font-semibold text-[30px] sm:text-[36px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                        Strategically aligned with your business goals and audience.
                    </h2>
                </div>
                <p class="font-jakarta text-[15.5px] leading-[1.65] text-[#262722]/75 max-w-[48ch]">
                    Our design team creates visuals that are not just refined, but structured with repeatable color systems, typography specifications, and print-ready production files.
                </p>

                <div class="pt-3 border-t border-[#888889]/[0.18] flex flex-col gap-3">
                    <span class="font-jakarta font-medium text-[13px] text-[#262722]/65">Design &amp; Print Stack</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($tools as $tool)
                            <span class="px-3.5 py-1.5 rounded-[8px] bg-white border border-[#888889]/[0.18] font-jakarta font-medium text-[12.5px] text-[#24252C]">{{ $tool }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Identity Spec Sheet -->
            <div data-reveal class="lg:col-span-6 rounded-[16px] bg-white border border-[#888889]/[0.18] p-7 sm:p-8 flex flex-col gap-6">
                <div class="flex items-center justify-between border-b border-[#888889]/[0.14] pb-3.5">
                    <span class="font-jakarta font-medium text-[13px] text-[#262722]/70">Identity Specification Example</span>
                    <span class="font-jakarta font-semibold text-[12.5px] text-[#A83300]">Palette &amp; Type</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                    @foreach ($swatches as $sw)
                        <div class="flex flex-col gap-2">
                            <div class="h-16 w-full rounded-[10px] border border-black/10" style="background-color: {{ $sw['hex'] }};"></div>
                            <span class="font-jakarta text-[12px] font-semibold text-[#24252C] tabular-nums">{{ $sw['hex'] }}</span>
                            <span class="font-jakarta text-[12px] text-[#262722]/70">{{ $sw['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-[#888889]/[0.14] flex flex-wrap items-baseline justify-between gap-4">
                    <div>
                        <p class="font-display font-semibold text-[22px] text-[#24252C]">Bricolage Grotesque</p>
                        <p class="font-jakarta text-[15px] text-[#262722]/75">Plus Jakarta Sans — Body &amp; Supporting Copy</p>
                    </div>
                    <span class="font-jakarta text-[12px] font-medium text-[#262722]/65">Print + Digital Spec</span>
                </div>
            </div>
        </div>
    </section>

    <x-services.process-band
        heading="The 4-step branding & design process."
        :steps="$steps" />

    <x-services.category-work service-slug="branding" label="Branding & Design" />

    <x-services.other-services current-slug="branding" />

    <x-section-cta
        variant="dark"
        title="Ready to upgrade your brand identity or packaging?"
        description="Talk to our designers about logos, brand guidelines, catalogues, or pitch decks."
        primary-label="Discuss Brand Identity"
        :primary-href="route('contact.show')" />

</x-layouts.app>

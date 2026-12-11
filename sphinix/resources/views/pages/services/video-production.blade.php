@php
    $formats = [
        ['num' => '01', 'title' => 'Social Media Reels & Short-Form Content', 'desc' => 'Vertical hooks, studio shoots, and crisp rhythmic edits tailored for Instagram Reels and YouTube Shorts.'],
        ['num' => '02', 'title' => 'Brand & Corporate Films', 'desc' => 'Factory tours, founder stories, hospital walkthroughs, and company capability films.'],
        ['num' => '03', 'title' => 'Video Ads & Commercials', 'desc' => 'Conversion-focused video creatives paced for Meta, YouTube, and digital performance campaigns.'],
        ['num' => '04', 'title' => 'Explainer & Story-Driven Videos', 'desc' => 'Clear product walkthroughs and visual narratives explaining complex offerings simply.'],
        ['num' => '05', 'title' => 'Motion Graphics & Animation', 'desc' => '2D animated UI callouts, kinetic typography, logo reveals, and data visualizers.'],
        ['num' => '06', 'title' => 'UGC Videos', 'desc' => 'Creator-led product demonstrations and authentic conversational reviews built for social feeds.'],
        ['num' => '07', 'title' => 'Podcast Videos', 'desc' => 'Multi-camera studio recording, clean audio mastering, and clipped highlight reels.'],
        ['num' => '08', 'title' => 'AI Filmmaking', 'desc' => 'Next-generation AI-assisted visual sequences blending live-action shoots with generative scenes.'],
    ];
    $tools = ['Adobe Premiere Pro', 'Adobe After Effects', 'Filmora', 'Canva', 'Runway', 'Sora', 'ChatGPT', '& More Technologies'];
    $steps = [
        ['num' => '01', 'title' => 'Brief & Concept', 'desc' => 'Align on target platform, visual tone, messaging objectives, and distribution channels.'],
        ['num' => '02', 'title' => 'Script & Storyboard', 'desc' => 'Map scene flow, hooks, voiceover lines, shoot checklist, and on-screen callouts.'],
        ['num' => '03', 'title' => 'Shoot & Editing', 'desc' => 'Film at our Bhavnagar Creative Studio or client site, followed by cuts, color, and motion design.'],
        ['num' => '04', 'title' => 'Review & Revisions', 'desc' => 'Fine-tune pacing, captions, aspect ratios, and feedback notes before sign-off.'],
        ['num' => '05', 'title' => 'Final Delivery', 'desc' => 'Export high-bitrate masters across horizontal (16:9) and vertical (9:16) formats.'],
    ];
@endphp
<x-layouts.app
    title="Video Production — Sphinix Marketing | Reels, Corporate Films & Motion"
    description="Social media reels, corporate films, video ads, explainer videos, motion graphics, UGC, podcasts, and AI filmmaking from Sphinix Marketing."
    og-image="images/svc_05_video.jpg"
    og-image-alt="Video Production and Reels Studio by Sphinix Marketing"
    :structured-data="[
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Video Production',
        'provider' => ['@type' => 'Organization', 'name' => 'Sphinix Marketing'],
        'areaServed' => ['Bhavnagar', 'Gujarat', 'India'],
        'url' => route('services.video'),
    ]"
    active-nav="services">

    <x-services.hero
        service-num="05"
        service-name="Video Production"
        headline="Visual stories that"
        accent-word="capture attention."
        description="We turn ideas into visual stories that capture attention, build emotion and drive action across every platform."
        cta-label="Plan a Video Shoot"
        tools-summary="Premiere Pro · After Effects · Canva · Runway · Sora"
        image="images/svc_05_video.jpg"
        image-alt="Video production, editing timeline, and vertical reels workflow illustration" />

    <!-- Studio Formats -->
    <x-services.scope-index
        eyebrow="Creative Studio · Mokhdaji Circle"
        heading="Eight video & motion"
        accent-word="formats."
        description="Video is the most consumed content format today—our team creates scroll-stopping reels and films strategically crafted for brand growth."
        :items="$formats" />

    <!-- Studio Capabilities + Technologies -->
    <section class="py-16 lg:py-20 px-6 bg-[#F7F6F4] border-b border-[#888889]/[0.16]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <div class="lg:col-span-6 flex flex-col gap-3">
                <span class="font-jakarta font-medium text-[14px] text-[#A83300]">In-House Production</span>
                <h2 data-reveal class="font-display font-semibold text-[30px] sm:text-[36px] leading-[1.08] tracking-[-0.03em] text-[#24252C] text-balance">
                    Filmed, edited, and color-graded in-house.
                </h2>
                <p class="font-jakarta text-[15.5px] leading-[1.65] text-[#262722]/75 max-w-[50ch] pt-1">
                    From monthly reel retainers for clinics, jewelry houses, and manufacturers to commercial product launches, our Creative Studio handles scripting, shooting, motion graphics, and final platform cuts under one roof.
                </p>
            </div>

            <div class="lg:col-span-6 pt-2 lg:pt-0 lg:border-l lg:border-[#888889]/[0.18] lg:pl-10 flex flex-col gap-4">
                <span class="font-jakarta font-medium text-[14px] text-[#24252C]">Editing &amp; AI Tools We Work With</span>
                <div class="flex flex-wrap gap-2.5">
                    @foreach ($tools as $tool)
                        <span class="px-3.5 py-2 rounded-[8px] bg-white border border-[#888889]/[0.18] font-jakarta font-medium text-[13px] text-[#24252C]">{{ $tool }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-services.process-band
        heading="The 5-step video production process."
        :steps="$steps"
        note="Video production timelines vary depending on shoot scope and revision cycles." />

    <x-services.category-work service-slug="video" label="Video Production" />

    <x-services.other-services current-slug="video" />

    <x-section-cta
        variant="dark"
        title="Ready to plan your next shoot or reels retainer?"
        description="Visit our Creative Studio at Mokhdaji Circle or send us your brief to schedule production."
        primary-label="Plan a Video Shoot"
        :primary-href="route('contact.show')" />

</x-layouts.app>

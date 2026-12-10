@php
    $sections = [
        ['id' => 'who-we-are', 'label' => 'Who we are'],
        ['id' => 'personal-data', 'label' => 'What personal data we collect'],
        ['id' => 'data-sharing', 'label' => 'Who we share your data with'],
        ['id' => 'data-retention', 'label' => 'How long we retain your data'],
        ['id' => 'data-rights', 'label' => 'What rights you have over your data'],
        ['id' => 'data-transfers', 'label' => 'Where we send your data'],
        ['id' => 'contact-information', 'label' => 'Your contact information'],
        ['id' => 'additional-information', 'label' => 'Additional information'],
    ];

    $privacySchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebPage',
                'name' => 'Privacy Policy — Sphinix Marketing',
                'url' => route('privacy-policy'),
                'description' => 'Privacy Policy for Sphinix Marketing (https://sphinixmarketing.com).',
                'isPartOf' => ['@id' => url('/').'#website'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Privacy Policy', 'item' => route('privacy-policy')],
                ],
            ],
        ],
    ];
@endphp
<x-layouts.app
    title="Privacy Policy — Sphinix Marketing"
    description="Privacy Policy for Sphinix Marketing (https://sphinixmarketing.com) covering comments, media, cookies, embedded content, data retention, and your rights."
    og-image="images/hero_agency_team.jpg"
    og-image-alt="Sphinix Marketing Privacy Policy"
    :structured-data="$privacySchema"
    active-nav="privacy">

    <!-- Warm Editorial Header -->
    <section class="bg-[#F7F6F4] pt-32 pb-12 lg:pt-36 lg:pb-16 px-6 border-b border-[#E4E4E7]">
        <div class="max-w-6xl mx-auto flex flex-col gap-5">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-jakarta text-[12px] text-[#71717A]">
                <a href="{{ route('home') }}" class="hover:text-[#A83300]">Home</a>
                <span>/</span>
                <span class="text-[#18181B]">Privacy Policy</span>
            </nav>

            <h1 class="font-display font-extrabold text-[36px] sm:text-[46px] lg:text-[52px] leading-[1.06] tracking-[-0.028em] text-[#18181B] text-balance">
                Privacy Policy
            </h1>
        </div>
    </section>

    <!-- Structured Print-Inspired Policy Content -->
    <section class="bg-[#FFFFFF] py-16 lg:py-20 px-6 border-b border-[#E4E4E7]">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

            <!-- Left Sticky Section Index -->
            <aside class="lg:col-span-4 lg:sticky lg:top-28 border-t lg:border-t-0 lg:border-r border-[#E4E4E7] pt-5 lg:pt-0 lg:pr-8 flex flex-col gap-3">
                <span class="font-jakarta text-[11.5px] font-semibold uppercase tracking-[0.08em] text-[#A83300]">On this page</span>
                <nav aria-label="Privacy policy sections" class="flex flex-col gap-2">
                    @foreach ($sections as $idx => $sec)
                        <a href="#{{ $sec['id'] }}" class="font-jakarta text-[14px] text-[#52525B] hover:text-[#A83300] py-1 flex items-center gap-2.5 transition-colors">
                            <span class="tabular-nums text-[12px] text-[#71717A]">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $sec['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </aside>

            <!-- Right Editorial Legal Copy (Exact copy from sphinixmarketing.com/privacy-policy/) -->
            <div class="lg:col-span-8 flex flex-col divide-y divide-[#E4E4E7] font-body text-[15.5px] leading-[1.75] text-[#3F3F46]">

                <article id="who-we-are" class="pb-8 first:pt-0 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">Who we are</h2>
                    <p>Our website address is: https://sphinixmarketing.com.</p>
                </article>

                <article id="personal-data" class="py-8 flex flex-col gap-6 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">What personal data we collect and why we collect it</h2>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Comments</h3>
                        <p>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor’s IP address and browser user agent string to help spam detection.</p>
                        <p>An anonymised string created from your email address (also called a hash) may be provided to the Gravatar service to see if you are using it. The Gravatar service Privacy Policy is available here: https://automattic.com/privacy/. After approval of your comment, your profile picture is visible to the public in the context of your comment.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Media</h3>
                        <p>If you upload images to the website, you should avoid uploading images with embedded location data (EXIF GPS) included. Visitors to the website can download and extract any location data from images on the website.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Contact forms</h3>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Cookies</h3>
                        <p>If you leave a comment on our site you may opt in to saving your name, email address and website in cookies. These are for your convenience so that you do not have to fill in your details again when you leave another comment. These cookies will last for one year.</p>
                        <p>If you visit our login page, we will set a temporary cookie to determine if your browser accepts cookies. This cookie contains no personal data and is discarded when you close your browser.</p>
                        <p>When you log in, we will also set up several cookies to save your login information and your screen display choices. Login cookies last for two days, and screen options cookies last for a year. If you select “Remember Me”, your login will persist for two weeks. If you log out of your account, the login cookies will be removed.</p>
                        <p>If you edit or publish an article, an additional cookie will be saved in your browser. This cookie includes no personal data and simply indicates the post ID of the article you just edited. It expires after 1 day.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Embedded content from other websites</h3>
                        <p>Articles on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website.</p>
                        <p>These websites may collect data about you, use cookies, embed additional third-party tracking, and monitor your interaction with that embedded content, including tracking your interaction with the embedded content if you have an account and are logged in to that website.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Analytics</h3>
                    </div>
                </article>

                <article id="data-sharing" class="py-8 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">Who we share your data with</h2>
                </article>

                <article id="data-retention" class="py-8 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">How long we retain your data</h2>
                    <p>If you leave a comment, the comment and its metadata are retained indefinitely. This is so we can recognise and approve any follow-up comments automatically instead of holding them in a moderation queue.</p>
                    <p>For users that register on our website (if any), we also store the personal information they provide in their user profile. All users can see, edit, or delete their personal information at any time (except they cannot change their username). Website administrators can also see and edit that information.</p>
                </article>

                <article id="data-rights" class="py-8 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">What rights you have over your data</h2>
                    <p>If you have an account on this site, or have left comments, you can request to receive an exported file of the personal data we hold about you, including any data you have provided to us. You can also request that we erase any personal data we hold about you. This does not include any data we are obliged to keep for administrative, legal, or security purposes.</p>
                </article>

                <article id="data-transfers" class="py-8 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">Where we send your data</h2>
                    <p>Visitor comments may be checked through an automated spam detection service.</p>
                </article>

                <article id="contact-information" class="py-8 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">Your contact information</h2>
                </article>

                <article id="additional-information" class="pt-8 flex flex-col gap-4 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">Additional information</h2>
                    <h3 class="font-display font-semibold text-[18px] text-[#18181B]">How we protect your data</h3>
                    <h3 class="font-display font-semibold text-[18px] text-[#18181B]">What data breach procedures we have in place</h3>
                    <h3 class="font-display font-semibold text-[18px] text-[#18181B]">What third parties we receive data from</h3>
                    <h3 class="font-display font-semibold text-[18px] text-[#18181B]">What automated decision making and/or profiling we do with user data</h3>
                    <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Industry regulatory disclosure requirements</h3>
                </article>

            </div>
        </div>
    </section>

</x-layouts.app>

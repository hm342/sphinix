@php
    $primaryEmail = $settings['primary_email'] ?? 'info@sphinixmarketing.com';
    $primaryPhone = $settings['primary_phone'] ?? '+91 7048239155';
    $headOffice = $settings['head_office_address'] ?? 'B-3, Shantiniketan Complex, Parimal Chowk, Waghawadi Road, Bhavnagar - 364001, Gujarat, India';

    $sections = [
        ['id' => 'who-we-are', 'label' => 'Who we are'],
        ['id' => 'personal-data', 'label' => 'Personal data we collect'],
        ['id' => 'data-sharing', 'label' => 'Who we share data with'],
        ['id' => 'data-retention', 'label' => 'How long we retain data'],
        ['id' => 'data-rights', 'label' => 'Your data rights'],
        ['id' => 'data-transfers', 'label' => 'Where we send data'],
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
                'description' => 'Privacy Policy explaining how Sphinix Marketing collects, uses, retains, and protects personal data submitted through our website.',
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
    description="Read the Sphinix Marketing Privacy Policy covering inquiry forms, newsletter signups, cookies, embedded content, data retention, rights, and contact information."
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

            <p class="font-body text-[16.5px] sm:text-[17.5px] leading-[1.65] text-[#3F3F46] max-w-[60ch]">
                How Sphinix Marketing collects, uses, retains, and protects information you share on <strong class="font-semibold text-[#18181B]">sphinixmarketing.com</strong>.
            </p>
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

            <!-- Right Editorial Legal Copy -->
            <div class="lg:col-span-8 flex flex-col divide-y divide-[#E4E4E7] font-body text-[15.5px] leading-[1.75] text-[#3F3F46]">

                <article id="who-we-are" class="pb-8 first:pt-0 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">Who we are</h2>
                    <p>Our website address is: <a href="{{ url('/') }}" class="font-medium text-[#A83300] hover:underline">https://sphinixmarketing.com</a>.</p>
                    <p>Sphinix Marketing is a digital marketing agency and software studio headquartered in Bhavnagar, Gujarat, India.</p>
                </article>

                <article id="personal-data" class="py-8 flex flex-col gap-6 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">What personal data we collect and why we collect it</h2>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Comments</h3>
                        <p>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor’s IP address and browser user agent string to help spam detection.</p>
                        <p>An anonymised string created from your email address (also called a hash) may be provided to the Gravatar service to see if you are using it. The Gravatar service Privacy Policy is available here: <a href="https://automattic.com/privacy/" target="_blank" rel="noopener noreferrer" class="text-[#A83300] hover:underline">https://automattic.com/privacy/</a>. After approval of your comment, your profile picture is visible to the public in the context of your comment.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Media</h3>
                        <p>If you upload images to the website, you should avoid uploading images with embedded location data (EXIF GPS) included. Visitors to the website can download and extract any location data from images on the website.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Contact forms</h3>
                        <p>When you submit our consultation form or newsletter signup, we collect the name, work email address, phone number, selected service, optional message, source page URL, IP address, and browser user agent string so our Bhavnagar team can respond directly to your project inquiry and protect forms against automated spam.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Cookies</h3>
                        <p>If you leave a comment on our site you may opt in to saving your name, email address and website in cookies. These are for your convenience so that you do not have to fill in your details again when you leave another comment. These cookies will last for one year.</p>
                        <p>If you visit our login page, we will set a temporary cookie to determine if your browser accepts cookies. This cookie contains no personal data and is discarded when you close your browser.</p>
                        <p>When administrators sign in, we also set encrypted HTTP-only session and CSRF protection cookies to keep login state secure across requests. If you select “Keep me signed in”, your login session persists according to the configured session lifetime. If you log out of your account, the session cookies are invalidated.</p>
                        <p>If you edit or publish content in the CMS, temporary session tokens protect form submissions and expire after the session ends.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Embedded content from other websites</h3>
                        <p>Articles and case studies on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website.</p>
                        <p>These websites may collect data about you, use cookies, embed additional third-party tracking, and monitor your interaction with that embedded content, including tracking your interaction with the embedded content if you have an account and are logged in to that website.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Analytics</h3>
                        <p>We review aggregated website traffic and campaign performance metrics to understand service demand and improve page speed and usability without selling visitor browsing profiles.</p>
                    </div>
                </article>

                <article id="data-sharing" class="py-8 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">Who we share your data with</h2>
                    <p>We do not sell, rent, or trade visitor or client inquiry data to third-party brokers. Information submitted through inquiry or newsletter forms is accessed only by authorized Sphinix Marketing team members and essential hosting/infrastructure providers bound by confidentiality.</p>
                </article>

                <article id="data-retention" class="py-8 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">How long we retain your data</h2>
                    <p>If you leave a comment, the comment and its metadata are retained indefinitely. This is so we can recognise and approve any follow-up comments automatically instead of holding them in a moderation queue.</p>
                    <p>For consultation inquiries and newsletter subscribers, we retain records for as long as needed to handle active business communication, provide requested updates, or comply with legal and accounting obligations, until you request removal.</p>
                    <p>For users that register on our website (if any), we also store the personal information they provide in their user profile. All users can see, edit, or delete their personal information at any time (except they cannot change their username). Website administrators can also see and edit that information.</p>
                </article>

                <article id="data-rights" class="py-8 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">What rights you have over your data</h2>
                    <p>If you have an account on this site, have left comments, or have submitted an inquiry or newsletter request, you can request to receive an exported file of the personal data we hold about you, including any data you have provided to us. You can also request that we erase any personal data we hold about you. This does not include any data we are obliged to keep for administrative, legal, or security purposes.</p>
                </article>

                <article id="data-transfers" class="py-8 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">Where we send your data</h2>
                    <p>Visitor comments and form submissions may be checked through automated spam and rate-limit protections and stored on secure application servers.</p>
                </article>

                <article id="contact-information" class="py-8 flex flex-col gap-3 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">Your contact information</h2>
                    <p>For any privacy questions, data export requests, or deletion requests, please reach our team directly:</p>
                    <dl class="mt-2 border-t border-[#E4E4E7] divide-y divide-[#E4E4E7] text-[14.5px]">
                        <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <dt class="font-jakarta font-semibold text-[#18181B]">Email</dt>
                            <dd class="sm:col-span-2">
                                <a href="mailto:{{ $primaryEmail }}" class="font-medium text-[#A83300] hover:underline">{{ $primaryEmail }}</a>
                            </dd>
                        </div>
                        <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <dt class="font-jakarta font-semibold text-[#18181B]">Phone</dt>
                            <dd class="sm:col-span-2 tabular-nums">
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $primaryPhone) }}" class="hover:text-[#A83300]">{{ $primaryPhone }}</a>
                            </dd>
                        </div>
                        <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <dt class="font-jakarta font-semibold text-[#18181B]">Head Office</dt>
                            <dd class="sm:col-span-2">{{ $headOffice }}</dd>
                        </div>
                    </dl>
                </article>

                <article id="additional-information" class="pt-8 flex flex-col gap-6 scroll-mt-28">
                    <h2 class="font-display font-bold text-[24px] leading-[1.2] tracking-[-0.02em] text-[#18181B]">Additional information</h2>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">How we protect your data</h3>
                        <p>We use HTTPS transport encryption, CSRF request verification, HTTP security headers (including strict Content Security Policy rules), rate-limited form and login endpoints, parameterized database queries, and adaptive bcrypt password hashing for administrative accounts.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">What data breach procedures we have in place</h3>
                        <p>If an unauthorized access incident affecting stored inquiry or account data is identified, we investigate affected logs immediately, revoke compromised credentials, patch the root cause, and notify impacted contacts where appropriate.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">What third parties we receive data from</h3>
                        <p>We do not purchase consumer lead databases or receive personal tracking dossiers from third-party brokers. Inbound inquiries come directly from users who contact us through our site, phone, or WhatsApp.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">What automated decision making and/or profiling we do with user data</h3>
                        <p>We do not perform automated legal or financial profiling decisions on website visitors or consultation leads.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h3 class="font-display font-semibold text-[18px] text-[#18181B]">Industry regulatory disclosure requirements</h3>
                        <p>This Privacy Policy may be updated as applicable digital privacy regulations or Sphinix Marketing services evolve. Inquiries submitted under prior versions remain protected under our core non-sale confidentiality commitment.</p>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <x-section-cta
        variant="warm"
        title="Questions about how we handle data?"
        description="Contact our Bhavnagar team directly to review, export, or remove any inquiry information."
        primary-label="Contact Our Team"
        :primary-href="route('contact.show')" />

</x-layouts.app>

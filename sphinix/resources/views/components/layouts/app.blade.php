@props([
    'title' => 'Sphinix Marketing — Results-Driven Digital Agency',
    'description' => 'Bhavnagar-based digital marketing agency and software studio (ChatBox 360, Social 360) working with 150+ businesses since 2017.',
    'canonical' => null,
    'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
    'ogType' => 'website',
    'ogImage' => null,
    'ogImageAlt' => null,
    'publishedTime' => null,
    'modifiedTime' => null,
    'author' => 'Sphinix Marketing',
    'structuredData' => null,
    'activeNav' => 'none',
    'headerSolid' => false,
    'mainClass' => 'flex-1',
    'wrapperClass' => 'min-h-screen flex flex-col',
    'siteSettings' => [],
])
@php
    $cleanTitle = trim((string) $title);
    $cleanDescription = \Illuminate\Support\Str::limit(trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $description))), 165);
    $canonicalUrl = $canonical ?: url()->current();
    $resolvedOgImage = $ogImage
        ? (\Illuminate\Support\Str::startsWith($ogImage, ['http://', 'https://']) ? $ogImage : asset(ltrim((string) $ogImage, '/')))
        : asset('images/hero_agency_team.jpg');
    $resolvedOgAlt = $ogImageAlt ?: $cleanTitle;
    $siteUrl = url('/');

    $baseSchema = [
        '@context' => 'https://schema.org',
        '@graph' => array_values(array_filter([
            [
                '@type' => 'ProfessionalService',
                '@id' => $siteUrl . '#organization',
                'name' => 'Sphinix Marketing',
                'url' => $siteUrl,
                'logo' => asset('images/sphinix-favicon.png'),
                'image' => asset('images/hero_agency_team.jpg'),
                'description' => 'Digital marketing agency and software studio in Bhavnagar providing SEO, Social Media Marketing, Google Ads, Branding, Video Production, E-Commerce, and Web & App Development since 2017.',
                'foundingDate' => '2017',
                'email' => $siteSettings['primary_email'] ?? 'info@sphinixmarketing.com',
                'telephone' => $siteSettings['primary_phone'] ?? '+91 7048239155',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $siteSettings['head_office_address'] ?? 'B-3, Shantiniketan Complex, Parimal Chowk, Waghawadi Road',
                    'addressLocality' => 'Bhavnagar',
                    'addressRegion' => 'Gujarat',
                    'postalCode' => '364001',
                    'addressCountry' => 'IN',
                ],
                'areaServed' => ['Bhavnagar', 'Gujarat', 'India', 'Worldwide'],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $siteUrl . '#website',
                'url' => $siteUrl,
                'name' => 'Sphinix Marketing',
                'publisher' => ['@id' => $siteUrl . '#organization'],
                'inLanguage' => str_replace('_', '-', app()->getLocale()),
            ],
        ])),
    ];
    $jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $cleanTitle }}</title>
    <meta name="description" content="{{ $cleanDescription }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="author" content="{{ $author }}">
    <meta name="theme-color" content="#E5652F">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <!-- Open Graph -->
    <meta property="og:locale" content="en_IN">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="Sphinix Marketing">
    <meta property="og:title" content="{{ $cleanTitle }}">
    <meta property="og:description" content="{{ $cleanDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $resolvedOgImage }}">
    <meta property="og:image:alt" content="{{ $resolvedOgAlt }}">
    @if ($ogType === 'article' && $publishedTime)
        <meta property="article:published_time" content="{{ $publishedTime }}">
    @endif
    @if ($ogType === 'article' && $modifiedTime)
        <meta property="article:modified_time" content="{{ $modifiedTime }}">
    @endif

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $cleanTitle }}">
    <meta name="twitter:description" content="{{ $cleanDescription }}">
    <meta name="twitter:image" content="{{ $resolvedOgImage }}">
    <meta name="twitter:image:alt" content="{{ $resolvedOgAlt }}">

    <!-- Icons & Fonts -->
    <link id="site-favicon" rel="icon" type="image/png" href="{{ asset('images/sphinix-favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/sphinix-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Structured Data (Schema.org JSON-LD) -->
    <script type="application/ld+json">{!! json_encode($baseSchema, $jsonFlags) !!}</script>
    @if (is_array($structuredData) && ! empty($structuredData))
        <script type="application/ld+json">{!! json_encode($structuredData, $jsonFlags) !!}</script>
    @endif
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="{{ $wrapperClass }}">
        <x-site-header :active-nav="$activeNav" :solid="$headerSolid" />

        <main class="{{ $mainClass }}">
            {{ $slot }}
        </main>

        <x-site-footer :active-nav="$activeNav" />
    </div>
</body>
</html>

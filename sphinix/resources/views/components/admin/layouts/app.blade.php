@props([
    'title' => 'Admin — Sphinix Marketing',
    'heading' => 'Dashboard',
])
@php
    $navGroups = [
        [
            'label' => null,
            'items' => [
                ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => 'Overview'],
            ],
        ],
        [
            'label' => 'Content',
            'items' => [
                ['route' => 'admin.logos.index', 'match' => 'admin.logos.*', 'icon' => 'business', 'label' => 'Company logos'],
                ['route' => 'admin.work.index', 'match' => 'admin.work.*', 'icon' => 'work', 'label' => 'Case studies'],
                ['route' => 'admin.insights.index', 'match' => 'admin.insights.*', 'icon' => 'article', 'label' => 'Insights'],
                ['route' => 'admin.services.index', 'match' => 'admin.services.*', 'icon' => 'design_services', 'label' => 'Services'],
                ['route' => 'admin.testimonials.index', 'match' => 'admin.testimonials.*', 'icon' => 'format_quote', 'label' => 'Testimonials'],
                ['route' => 'admin.faqs.index', 'match' => 'admin.faqs.*', 'icon' => 'help', 'label' => 'FAQs'],
            ],
        ],
        [
            'label' => 'Audience',
            'items' => [
                ['route' => 'admin.inquiries.index', 'match' => 'admin.inquiries.*', 'icon' => 'inbox', 'label' => 'Inquiries', 'badge' => $newInquiriesCount ?? 0],
                ['route' => 'admin.subscribers.index', 'match' => 'admin.subscribers.*', 'icon' => 'mail', 'label' => 'Newsletter'],
            ],
        ],
        [
            'label' => 'System',
            'items' => [
                ['route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'icon' => 'tune', 'label' => 'Agency settings'],
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }}</title>
    <link id="site-favicon" rel="icon" type="image/png" href="{{ asset('images/sphinix-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#fafafa] text-[#171717] font-jakarta antialiased min-h-screen">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="lg:w-[252px] lg:sticky lg:top-0 lg:h-screen shrink-0 bg-[#0f0f10] text-[#ededed] flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-white/[0.08]">
            <div class="flex flex-col min-h-0">
                <div class="h-[64px] px-5 border-b border-white/[0.08] flex items-center justify-between gap-2 shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 font-display font-semibold text-[16.5px] tracking-[-0.015em] text-[#ededed]">
                        <img src="{{ asset('images/sphinix-favicon.png') }}" alt="" class="w-5 h-5 object-contain shrink-0" aria-hidden="true">
                        <span>Sphinix CMS</span>
                    </a>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="text-[12px] text-[#a1a1a6] hover:text-[#ededed] transition-colors">
                            View site ↗
                        </a>
                        <button type="button"
                                id="admin-nav-toggle"
                                aria-expanded="false"
                                aria-controls="admin-sidebar-drawer"
                                class="lg:hidden inline-flex items-center justify-center w-8 h-8 rounded-[6px] border border-white/[0.14] text-[#ededed] hover:bg-[#19191b] transition-colors"
                                aria-label="Toggle admin navigation">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">menu</span>
                        </button>
                    </div>
                </div>

                <div id="admin-sidebar-drawer" class="hidden lg:flex flex-col flex-1 min-h-0 overflow-y-auto justify-between">
                    <nav class="p-3 flex flex-col gap-0.5" aria-label="Admin Navigation">
                        @foreach ($navGroups as $group)
                            @if ($group['label'])
                                <span class="px-2.5 pt-5 pb-1.5 text-[11.5px] font-medium text-[#85858b]">
                                    {{ $group['label'] }}
                                </span>
                            @endif
                            <div class="flex flex-col gap-0.5">
                                @foreach ($group['items'] as $item)
                                    @php $active = request()->routeIs($item['match']); @endphp
                                    <a href="{{ route($item['route']) }}"
                                       class="relative flex items-center justify-between gap-2 h-9 px-2.5 rounded-[8px] text-[13.5px] whitespace-nowrap transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E85D2A] {{ $active ? 'bg-[#232325] text-[#ededed] font-medium shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]' : 'text-[#a1a1a6] hover:bg-[#19191b] hover:text-[#ededed]' }}">
                                        @if ($active)
                                            <span class="absolute left-0 top-1.5 bottom-1.5 w-[2px] bg-[#E85D2A]" aria-hidden="true"></span>
                                        @endif
                                        <span class="flex items-center gap-2.5">
                                            <span class="w-4 flex items-center justify-center material-symbols-outlined text-[16px] {{ $active ? 'text-[#E85D2A]' : 'text-[#85858b]' }}" aria-hidden="true">{{ $item['icon'] }}</span>
                                            <span>{{ $item['label'] }}</span>
                                        </span>
                                        @if (!empty($item['badge']))
                                            <span class="font-jakarta text-[11px] font-semibold tabular-nums text-[#E85D2A]">
                                                {{ $item['badge'] }}
                                            </span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        @endforeach
                    </nav>

                    <div class="lg:hidden p-4 border-t border-white/[0.08] flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-[13px] font-medium text-[#ededed] truncate">{{ auth()->user()?->name }}</p>
                            <p class="text-[11px] text-[#85858b] truncate">{{ auth()->user()?->email }}</p>
                        </div>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="h-8 px-2.5 rounded-[6px] border border-white/[0.12] text-[12px] font-medium text-[#a1a1a6] hover:text-[#ededed] hover:bg-[#19191b] whitespace-nowrap shrink-0 transition-colors">
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="hidden lg:flex p-4 border-t border-white/[0.08] items-center justify-between gap-2 shrink-0">
                <div class="min-w-0">
                    <p class="text-[13px] font-medium text-[#ededed] truncate">{{ auth()->user()?->name }}</p>
                    <p class="text-[11px] text-[#85858b] truncate">{{ auth()->user()?->email }}</p>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="h-8 px-2.5 rounded-[6px] border border-white/[0.12] text-[12px] font-medium text-[#a1a1a6] hover:text-[#ededed] hover:bg-[#19191b] whitespace-nowrap shrink-0 transition-colors">
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-black/[0.08]">
                <div class="max-w-[1360px] w-full mx-auto px-6 lg:px-8 min-h-[64px] py-3 flex flex-wrap items-center justify-between gap-4">
                    <h1 class="font-display font-semibold text-[20px] sm:text-[22px] tracking-[-0.02em] text-[#171717]">
                        {{ $heading }}
                    </h1>
                    @isset($actions)
                        <div class="flex flex-wrap items-center gap-2.5">
                            {{ $actions }}
                        </div>
                    @endisset
                </div>
            </header>

            <main class="flex-1 px-6 py-6 lg:px-8 lg:py-8 max-w-[1360px] w-full mx-auto flex flex-col gap-6">
                @if (session('status'))
                    <div role="status" class="px-4 py-3 rounded-[8px] bg-white border border-[#16a34a]/30 text-[#16a34a] text-[13.5px] font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="px-4 py-3 rounded-[8px] bg-white border border-[#dc2626]/30 text-[#dc2626] text-[13.5px]">
                        <p class="font-semibold mb-1">Please fix the following errors</p>
                        <ul class="list-disc pl-5 space-y-0.5 text-[13px]">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('admin-nav-toggle');
            const drawer = document.getElementById('admin-sidebar-drawer');
            if (!btn || !drawer) return;
            btn.addEventListener('click', () => {
                const isHidden = drawer.classList.contains('hidden');
                drawer.classList.toggle('hidden', !isHidden);
                drawer.classList.toggle('flex', isHidden);
                btn.setAttribute('aria-expanded', String(isHidden));
            });
        })();
    </script>
</body>
</html>

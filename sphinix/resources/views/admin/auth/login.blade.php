<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Sign In — Sphinix Marketing</title>
    <link id="site-favicon" rel="icon" type="image/png" href="{{ asset('images/sphinix-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7F6F4] text-[#171717] font-jakarta antialiased min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white border border-black/[0.08] rounded-[16px] p-8 shadow-[0_18px_40px_-16px_rgba(24,24,27,0.08)] flex flex-col gap-6">
        <div class="flex flex-col gap-2.5">
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-2 text-[13px] font-semibold text-[#A83300]">
                    <img src="{{ asset('images/sphinix-favicon.png') }}" alt="" class="w-5 h-5 object-contain" aria-hidden="true">
                    <span>Sphinix CMS</span>
                </span>
                <a href="{{ route('home') }}" class="text-[12.5px] font-medium text-[#525252] hover:text-[#171717] transition-colors">← Back to website</a>
            </div>
            <h1 class="font-display font-semibold text-[28px] leading-[1.15] tracking-[-0.025em] text-[#171717]">
                Sign in to admin panel
            </h1>
            <p class="text-[14px] leading-[1.55] text-[#525252]">
                Manage company logos, case studies, insights, services, brochure PDF, and client inquiries.
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="p-3.5 rounded-[8px] bg-red-50 border border-red-200 text-red-900 text-[13.5px]">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-[13px] font-semibold text-[#171717]">Admin Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       class="admin-input h-11">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-[13px] font-semibold text-[#171717]">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="admin-input h-11">
            </div>

            <label class="inline-flex items-center gap-2 text-[13.5px] text-[#525252] cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
                <span>Keep me signed in</span>
            </label>

            <button type="submit" class="mt-1 h-11 rounded-[8px] bg-[#A83300] hover:bg-[#171717] text-white font-semibold text-[14.5px] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A83300] focus-visible:ring-offset-2">
                Sign In
            </button>
        </form>
    </div>
</body>
</html>

@php
    $isEdit = $service->exists;
    $chipsText = old('chips_text', implode(', ', $service->chips ?? []));
    $featuresText = old('features_text', implode("\n", $service->features ?? []));
@endphp
<x-admin.layouts.app :title="($isEdit ? 'Edit Service' : 'New Service') . ' — Sphinix CMS'" :heading="$isEdit ? 'Edit Service: ' . $service->title : 'New Service'">
    <x-slot:actions>
        <a href="{{ route('admin.services.index') }}" class="admin-btn-secondary">← Back to Services</a>
    </x-slot:actions>

    <form action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}"
          method="POST" enctype="multipart/form-data"
          class="flex flex-col gap-6 max-w-5xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <!-- 1. Service Identity & Copy -->
        <section class="admin-card p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-black/[0.08] pb-3">
                <h2 class="font-display font-semibold text-[17px] text-[#171717]">1. Service Identity &amp; Copy</h2>
                <p class="text-[13px] text-[#525252] mt-0.5">Title and descriptions shown on the Home page marquee and Services index.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="num" class="font-semibold text-[13px] text-[#171717]">Number *</label>
                    <input id="num" name="num" type="text" value="{{ old('num', $service->num) }}" required placeholder="e.g. 01" class="admin-input tabular-nums">
                    <span class="text-[12px] text-[#737373]">Two-digit display badge (01–08).</span>
                </div>
                <div class="md:col-span-2 flex flex-col gap-1.5">
                    <label for="title" class="font-semibold text-[13px] text-[#171717]">Full Service Name *</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $service->title) }}" required placeholder="e.g. Social Media Management" class="admin-input">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="card_title" class="font-semibold text-[13px] text-[#171717]">Short Card Title *</label>
                    <input id="card_title" name="card_title" type="text" value="{{ old('card_title', $service->card_title) }}" required placeholder="e.g. Social Media" class="admin-input">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="eyebrow" class="font-semibold text-[13px] text-[#171717]">Category Label *</label>
                    <input id="eyebrow" name="eyebrow" type="text" value="{{ old('eyebrow', $service->eyebrow) }}" required placeholder="e.g. Organic &amp; Paid Social" class="admin-input">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="tools" class="font-semibold text-[13px] text-[#171717]">Tools / Platforms Listed</label>
                    <input id="tools" name="tools" type="text" value="{{ old('tools', $service->tools) }}" placeholder="e.g. Google Ads, Analytics, Semrush" class="admin-input">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="short_desc" class="font-semibold text-[13px] text-[#171717]">Short Card Summary *</label>
                    <textarea id="short_desc" name="short_desc" rows="3" required class="admin-textarea">{{ old('short_desc', $service->short_desc) }}</textarea>
                    <span class="text-[12px] text-[#737373]">1–2 short lines shown inside compact service cards.</span>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="full_desc" class="font-semibold text-[13px] text-[#171717]">Detailed Accordion Description *</label>
                    <textarea id="full_desc" name="full_desc" rows="3" required class="admin-textarea">{{ old('full_desc', $service->full_desc) }}</textarea>
                    <span class="text-[12px] text-[#737373]">Expanded paragraph shown on the Home page service row.</span>
                </div>
            </div>
        </section>

        <!-- 2. Website Navigation & Page Link -->
        <section class="admin-card p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-black/[0.08] pb-3">
                <h2 class="font-display font-semibold text-[17px] text-[#171717]">2. Website Navigation &amp; Link</h2>
                <p class="text-[13px] text-[#525252] mt-0.5">Controls how this service appears in the header dropdown menu and which page it opens.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="nav_title" class="font-semibold text-[13px] text-[#171717]">Header Menu Label *</label>
                    <input id="nav_title" name="nav_title" type="text" value="{{ old('nav_title', $service->nav_title) }}" required placeholder="e.g. Social Media" class="admin-input">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="nav_desc" class="font-semibold text-[13px] text-[#171717]">Header Menu Subtitle *</label>
                    <input id="nav_desc" name="nav_desc" type="text" value="{{ old('nav_desc', $service->nav_desc) }}" required placeholder="e.g. Reels, strategy &amp; paid social" class="admin-input">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="nav_icon" class="font-semibold text-[13px] text-[#171717]">Menu Icon Name *</label>
                    <input id="nav_icon" name="nav_icon" type="text" value="{{ old('nav_icon', $service->nav_icon) }}" required placeholder="e.g. campaign, search, ads_click" class="admin-input">
                    <span class="text-[12px] text-[#737373]">Material Symbol name (e.g. <code>campaign</code>, <code>search</code>, <code>code</code>).</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="route_name" class="font-semibold text-[13px] text-[#171717]">Destination Page *</label>
                    <select id="route_name" name="route_name" class="admin-select">
                        <option value="services.index" @selected(old('route_name', $service->route_name) === 'services.index')>All Services (/services)</option>
                        <option value="services.social" @selected(old('route_name', $service->route_name) === 'services.social')>Social Media (/services/social-media-marketing)</option>
                        <option value="services.seo" @selected(old('route_name', $service->route_name) === 'services.seo')>SEO Page (/services/seo)</option>
                        <option value="services.google-ads" @selected(old('route_name', $service->route_name) === 'services.google-ads')>Google Ads (/services/google-ads)</option>
                        <option value="services.branding" @selected(old('route_name', $service->route_name) === 'services.branding')>Branding &amp; Design (/services/branding)</option>
                        <option value="services.video" @selected(old('route_name', $service->route_name) === 'services.video')>Video Production (/services/video-production)</option>
                        <option value="services.ecommerce" @selected(old('route_name', $service->route_name) === 'services.ecommerce')>E-Commerce (/services/ecommerce)</option>
                        <option value="services.email" @selected(old('route_name', $service->route_name) === 'services.email')>Email Marketing (/services/email-marketing)</option>
                        <option value="services.dev" @selected(old('route_name', $service->route_name) === 'services.dev')>Web &amp; App Dev (/services/web-app-development)</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="slug" class="font-semibold text-[13px] text-[#171717]">System Key / Slug</label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $service->slug) }}" placeholder="Auto-generated from title" class="admin-input">
                    <span class="text-[12px] text-[#737373]">Leave blank unless matching a specific service slug.</span>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="anchor" class="font-semibold text-[13px] text-[#171717]">Section Anchor (Optional)</label>
                    <input id="anchor" name="anchor" type="text" value="{{ old('anchor', $service->anchor) }}" placeholder="Usually leave blank" class="admin-input">
                </div>
            </div>
        </section>

        <!-- 3. Highlights & Button Labels -->
        <section class="admin-card p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-black/[0.08] pb-3">
                <h2 class="font-display font-semibold text-[17px] text-[#171717]">3. Feature Highlights &amp; Action Buttons</h2>
                <p class="text-[13px] text-[#525252] mt-0.5">Tags, bullet points, and button labels displayed for this discipline.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="chips_text" class="font-semibold text-[13px] text-[#171717]">Short Tags (Comma-separated)</label>
                    <input id="chips_text" name="chips_text" type="text" value="{{ $chipsText }}" placeholder="e.g. Reels, Paid Social, Calendars" class="admin-input">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="cta_card" class="font-semibold text-[13px] text-[#171717]">Card Button Text *</label>
                        <input id="cta_card" name="cta_card" type="text" value="{{ old('cta_card', $service->cta_card) }}" required class="admin-input">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="cta_detail" class="font-semibold text-[13px] text-[#171717]">Accordion Link Text *</label>
                        <input id="cta_detail" name="cta_detail" type="text" value="{{ old('cta_detail', $service->cta_detail) }}" required class="admin-input">
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="features_text" class="font-semibold text-[13px] text-[#171717]">Bullet Features (One item per line)</label>
                <textarea id="features_text" name="features_text" rows="4" class="admin-textarea">{{ $featuresText }}</textarea>
            </div>
        </section>

        <input type="hidden" name="dot_color" value="{{ old('dot_color', $service->dot_color) }}">
        <input type="hidden" name="detail_route" value="{{ old('detail_route', $service->detail_route) }}">

        <!-- 4. Visual & Publishing -->
        <section class="admin-card p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-black/[0.08] pb-3">
                <h2 class="font-display font-semibold text-[17px] text-[#171717]">4. Visual &amp; Display Settings</h2>
                <p class="text-[13px] text-[#525252] mt-0.5">Upload an illustration and control sort order and visibility.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                <div class="md:col-span-6 flex flex-col gap-2.5">
                    <label for="image" class="font-semibold text-[13px] text-[#171717]">Service Visual</label>
                    @if ($service->image_url)
                        <img src="{{ $service->image_url }}" alt="" class="w-36 h-24 object-cover border border-black/[0.08] rounded-[8px] bg-white">
                    @endif
                    <x-admin.file-input name="image" id="image" accept=".png,.jpg,.jpeg,.webp" hint="Click “Choose file” to upload a PNG, JPG or WebP visual (max 2 MB)." />
                </div>

                <div class="md:col-span-3 flex flex-col gap-1.5">
                    <label for="sort_order" class="font-semibold text-[13px] text-[#171717]">Display Order *</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $service->sort_order) }}" required class="admin-input tabular-nums">
                    <span class="text-[12px] text-[#737373]">Smaller numbers appear first.</span>
                </div>

                <div class="md:col-span-3 md:pt-7">
                    <label class="flex items-start gap-2.5 text-[13.5px] cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active)) class="mt-0.5 rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
                        <span>
                            <strong class="block text-[#171717]">Active on Website</strong>
                            <span class="text-[12px] text-[#737373]">Uncheck to hide this service from menus and lists.</span>
                        </span>
                    </label>
                </div>
            </div>
        </section>

        <div class="flex items-center gap-3">
            <button type="submit" class="admin-btn-primary h-10 px-6 text-[14px]">
                {{ $isEdit ? 'Save Service' : 'Create Service' }}
            </button>
            <a href="{{ route('admin.services.index') }}" class="admin-btn-secondary h-10 px-5">Cancel</a>
        </div>
    </form>
</x-admin.layouts.app>

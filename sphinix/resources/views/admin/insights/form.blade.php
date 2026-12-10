@php
    $isEdit = $insight->exists;
@endphp
<x-admin.layouts.app :title="($isEdit ? 'Edit Insight' : 'New Insight') . ' — Sphinix CMS'" :heading="$isEdit ? 'Edit Insight' : 'Publish New Insight'">
    <x-slot:actions>
        @if ($isEdit && $insight->is_published)
            <a href="{{ route('insights.show', $insight->slug) }}" target="_blank" rel="noopener" class="admin-btn-secondary">View Live ↗</a>
        @endif
        <a href="{{ route('admin.insights.index') }}" class="admin-btn-secondary">← Back to Insights</a>
    </x-slot:actions>

    <form action="{{ $isEdit ? route('admin.insights.update', $insight) : route('admin.insights.store') }}"
          method="POST" enctype="multipart/form-data"
          class="flex flex-col gap-6 max-w-5xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <!-- 1. Article Content -->
        <section class="admin-card p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-black/[0.08] pb-3">
                <h2 class="font-display font-semibold text-[17px] text-[#171717]">1. Article Content</h2>
                <p class="text-[13px] text-[#525252] mt-0.5">Title, category, metadata, and article copy shown on the Insights page.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="md:col-span-2 flex flex-col gap-1.5">
                    <label for="title" class="font-semibold text-[13px] text-[#171717]">Article Title *</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $insight->title) }}" required placeholder="e.g. How to Lower Google Ads CPA for Local Businesses" class="admin-input">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="category" class="font-semibold text-[13px] text-[#171717]">Topic Category *</label>
                    <select id="category" name="category" class="admin-select">
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}" @selected(old('category', $insight->category) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                <div class="md:col-span-2 flex flex-col gap-1.5">
                    <label for="author_name" class="font-semibold text-[13px] text-[#171717]">Author Name *</label>
                    <input id="author_name" name="author_name" type="text" value="{{ old('author_name', $insight->author_name) }}" required class="admin-input">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="published_at" class="font-semibold text-[13px] text-[#171717]">Publish Date *</label>
                    <input id="published_at" name="published_at" type="date" value="{{ old('published_at', $insight->published_at?->toDateString() ?? now()->toDateString()) }}" required class="admin-input">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="read_time" class="font-semibold text-[13px] text-[#171717]">Reading Time *</label>
                    <input id="read_time" name="read_time" type="text" value="{{ old('read_time', $insight->read_time) }}" required placeholder="e.g. 4 min read" class="admin-input">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="excerpt" class="font-semibold text-[13px] text-[#171717]">Short Summary / Excerpt *</label>
                <textarea id="excerpt" name="excerpt" rows="2" required placeholder="1–2 sentences summarizing what readers will learn." class="admin-textarea">{{ old('excerpt', $insight->excerpt) }}</textarea>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="body" class="font-semibold text-[13px] text-[#171717]">Full Article Body</label>
                <textarea id="body" name="body" rows="8" placeholder="Write the article paragraphs here (leave a blank line between paragraphs)." class="admin-textarea">{{ old('body', $insight->body) }}</textarea>
            </div>
        </section>

        <!-- 2. Cover Image & Links -->
        <section class="admin-card p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-black/[0.08] pb-3">
                <h2 class="font-display font-semibold text-[17px] text-[#171717]">2. Cover Image &amp; Link Settings</h2>
                <p class="text-[13px] text-[#525252] mt-0.5">Optional cover photo and custom link overrides.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                <div class="flex flex-col gap-2.5">
                    <label for="cover_image" class="font-semibold text-[13px] text-[#171717]">Article Cover Image (Optional)</label>
                    @if ($insight->cover_image)
                        <img src="{{ $insight->cover_url }}" alt="" class="w-44 h-28 object-cover border border-black/[0.08] rounded-[8px]">
                        <label class="inline-flex items-center gap-1.5 text-[12.5px] text-[#dc2626] cursor-pointer">
                            <input type="checkbox" name="remove_cover_image" value="1"> Reset to category default image
                        </label>
                    @endif
                    <x-admin.file-input name="cover_image" id="cover_image" accept=".png,.jpg,.jpeg,.webp" hint="Click “Choose file” to upload an editorial cover (PNG, JPG, WebP — max 4 MB)." />
                </div>

                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="cover_alt" class="font-semibold text-[13px] text-[#171717]">Image Description (Alt Text)</label>
                        <input id="cover_alt" name="cover_alt" type="text" value="{{ old('cover_alt', $insight->cover_alt) }}" placeholder="Short description for accessibility &amp; SEO" class="admin-input">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="slug" class="font-semibold text-[13px] text-[#171717]">Page Link Name (Optional)</label>
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $insight->slug) }}" placeholder="Leave blank to auto-create from title" class="admin-input">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="external_url" class="font-semibold text-[13px] text-[#171717]">External Link Override (Optional)</label>
                        <input id="external_url" name="external_url" type="url" value="{{ old('external_url', $insight->external_url) }}" placeholder="Leave empty to open article on this site" class="admin-input">
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Placement & Publishing -->
        <section class="admin-card p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-black/[0.08] pb-3">
                <h2 class="font-display font-semibold text-[17px] text-[#171717]">3. Placement &amp; Publishing</h2>
                <p class="text-[13px] text-[#525252] mt-0.5">Choose whether this article is featured on the Homepage.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="cta_label" class="font-semibold text-[13px] text-[#171717]">Featured Button Label</label>
                    <input id="cta_label" name="cta_label" type="text" value="{{ old('cta_label', $insight->cta_label) }}" placeholder="Read Note" class="admin-input">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="sort_order" class="font-semibold text-[13px] text-[#171717]">Display Order *</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $insight->sort_order) }}" required class="admin-input tabular-nums">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-black/[0.08]">
                <label class="flex items-start gap-2.5 text-[13.5px] cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $insight->is_published)) class="mt-0.5 rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
                    <span>
                        <strong class="block text-[#171717]">Published</strong>
                        <span class="text-[12px] text-[#737373]">Visible on the Insights page.</span>
                    </span>
                </label>
                <label class="flex items-start gap-2.5 text-[13.5px] cursor-pointer">
                    <input type="checkbox" name="show_on_home" value="1" @checked(old('show_on_home', $insight->show_on_home)) class="mt-0.5 rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
                    <span>
                        <strong class="block text-[#171717]">Show in Home List</strong>
                        <span class="text-[12px] text-[#737373]">Include in Homepage Insights rows.</span>
                    </span>
                </label>
                <label class="flex items-start gap-2.5 text-[13.5px] cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $insight->is_featured)) class="mt-0.5 rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
                    <span>
                        <strong class="block text-[#171717]">Featured Cover Story</strong>
                        <span class="text-[12px] text-[#737373]">Highlight in the right cover card on Home.</span>
                    </span>
                </label>
            </div>
        </section>

        <div class="flex items-center gap-3">
            <button type="submit" class="admin-btn-primary h-10 px-6 text-[14px]">
                {{ $isEdit ? 'Save Insight' : 'Publish Insight' }}
            </button>
            <a href="{{ route('admin.insights.index') }}" class="admin-btn-secondary h-10 px-5">Cancel</a>
        </div>
    </form>
</x-admin.layouts.app>

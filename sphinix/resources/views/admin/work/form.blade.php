@php
    $isEdit = $project->exists;
    $selectedCategories = array_filter(explode(' ', (string) old('categories_fallback', $project->categories)));
    if (is_array(old('category_list'))) {
        $selectedCategories = old('category_list');
    }
    $activeServiceSlugs = old('service_slugs', $selectedServices ?? []);
    if (! is_array($activeServiceSlugs)) {
        $activeServiceSlugs = [];
    }
@endphp
<x-admin.layouts.app :title="($isEdit ? 'Edit Case Study' : 'New Case Study') . ' — Sphinix CMS'" :heading="$isEdit ? 'Edit Case Study: ' . $project->name : 'Add Case Study'">
    <x-slot:actions>
        @if ($isEdit && $project->is_published)
            <a href="{{ route('work.show', $project->slug) }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-[6px] border border-[#D4D0C8] bg-white text-[13.5px] font-semibold">View Live ↗</a>
        @endif
        <a href="{{ route('admin.work.index') }}" class="px-4 py-2 rounded-[6px] border border-[#D4D0C8] bg-white text-[13.5px] font-semibold">← Back to Work</a>
    </x-slot:actions>

    <form action="{{ $isEdit ? route('admin.work.update', $project) : route('admin.work.store') }}"
          method="POST" enctype="multipart/form-data"
          class="flex flex-col gap-6 max-w-5xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <!-- Step 1: Basic Project Details -->
        <section class="bg-white border border-[#E4E4E7] rounded-lg p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-[#E4E4E7] pb-3">
                <h2 class="font-display font-bold text-[17px] text-[#18181B]">1. Project Details</h2>
                <p class="text-[13px] text-[#52525B] mt-0.5">Basic information shown on the Work card and case study page.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="name" class="font-semibold text-[13px] text-[#18181B]">Client / Project Name *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $project->name) }}" required placeholder="e.g. Veer Jewellers"
                           class="h-10 px-3 rounded border border-[#D4D0C8] bg-[#F7F6F4] text-[14px]">
                    <span class="text-[12px] text-[#71717A]">Displayed as the main project title everywhere on the site.</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="industry" class="font-semibold text-[13px] text-[#18181B]">Client Industry *</label>
                    <input id="industry" name="industry" type="text" value="{{ old('industry', $project->industry) }}" required placeholder="e.g. Jewelry & Retail"
                           class="h-10 px-3 rounded border border-[#D4D0C8] bg-[#F7F6F4] text-[14px]">
                    <span class="text-[12px] text-[#71717A]">Short sector label shown above the project title.</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="services_delivered" class="font-semibold text-[13px] text-[#18181B]">Work We Did (Tagline)</label>
                    <input id="services_delivered" name="services_delivered" type="text" value="{{ old('services_delivered', $project->services_delivered) }}" placeholder="e.g. Social Media Reels, Meta Ads & Branding"
                           class="h-10 px-3 rounded border border-[#D4D0C8] bg-[#F7F6F4] text-[14px]">
                    <span class="text-[12px] text-[#71717A]">Short comma-separated summary shown on preview cards.</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="slug" class="font-semibold text-[13px] text-[#18181B]">Page Link Name (Optional)</label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $project->slug) }}" placeholder="Leave blank to generate automatically"
                           class="h-10 px-3 rounded border border-[#D4D0C8] bg-[#F7F6F4] font-jakarta text-[13.5px]">
                    <span class="text-[12px] text-[#71717A]">Creates the page link like <code>/work/veer-jewellers</code>. Leave empty if unsure.</span>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="description" class="font-semibold text-[13px] text-[#18181B]">Short Preview Description *</label>
                <input id="description" name="description" type="text" value="{{ old('description', $project->description) }}" required placeholder="e.g. Festive campaign reels, jewelry photography, and social growth for Veer Jewellers."
                       class="h-10 px-3 rounded border border-[#D4D0C8] bg-[#F7F6F4] text-[14px]">
                <span class="text-[12px] text-[#71717A]">1–2 short sentences used for preview cards and Google search snippets.</span>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="summary" class="font-semibold text-[13px] text-[#18181B]">Full Project Story *</label>
                <textarea id="summary" name="summary" rows="4" required placeholder="Describe what the client needed, what Sphinix Marketing built, and the results achieved." class="p-3 rounded border border-[#D4D0C8] bg-[#F7F6F4] text-[14px]">{{ old('summary', $project->summary) }}</textarea>
                <span class="text-[12px] text-[#71717A]">Shown inside the main overview paragraph on the case study page.</span>
            </div>
        </section>

        <!-- Step 2: Where This Project Appears -->
        <section class="bg-white border border-[#E4E4E7] rounded-lg p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-[#E4E4E7] pb-3">
                <h2 class="font-display font-bold text-[17px] text-[#18181B]">2. Where Should This Project Appear?</h2>
                <p class="text-[13px] text-[#52525B] mt-0.5">Choose which Service Pages and Work Page filters display this project.</p>
            </div>

            <div class="flex flex-col gap-2.5">
                <span class="font-semibold text-[13px] text-[#18181B]">Show on Service Pages</span>
                <p class="text-[12.5px] text-[#71717A]">Check every service page where this project should appear in the “Selected Work” showcase.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2.5 pt-1">
                    @foreach ($serviceOptions as $svcSlug => $svcLabel)
                        <label class="flex items-center gap-2.5 p-3 rounded-[8px] border border-[#E4E4E7] bg-[#FAF9F7] hover:border-[#A83300] text-[13.5px] cursor-pointer transition-colors">
                            <input type="checkbox" name="service_slugs[]" value="{{ $svcSlug }}" @checked(in_array($svcSlug, $activeServiceSlugs, true)) class="rounded border-[#D4D0C8] text-[#A83300] focus:ring-[#A83300]">
                            <span class="font-medium text-[#18181B]">{{ $svcLabel }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col gap-2.5 pt-2 border-t border-[#E4E4E7]">
                <span class="font-semibold text-[13px] text-[#18181B]">Work Page Category Filter *</span>
                <p class="text-[12.5px] text-[#71717A]">Pick at least one industry tab so visitors can filter this project on the main Work page.</p>
                <div class="flex flex-wrap gap-3 pt-1">
                    @foreach ($categoryOptions as $key => $label)
                        <label class="inline-flex items-center gap-2 px-3 py-2 rounded-[8px] border border-[#E4E4E7] bg-[#FAF9F7] text-[13.5px] cursor-pointer">
                            <input type="checkbox" name="category_list[]" value="{{ $key }}" @checked(in_array($key, $selectedCategories, true)) class="rounded border-[#D4D0C8] text-[#A83300] focus:ring-[#A83300]">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-start pt-2 border-t border-[#E4E4E7]">
                <div class="flex flex-col gap-1.5">
                    <label for="sort_order" class="font-semibold text-[13px] text-[#18181B]">Display Order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $project->sort_order) }}" required
                           class="h-10 px-3 rounded border border-[#D4D0C8] bg-[#F7F6F4] text-[14px]">
                    <span class="text-[12px] text-[#71717A]">Smaller numbers appear first (e.g. 1, 2, 3).</span>
                </div>
                <label class="flex items-start gap-2.5 text-[13.5px] pt-1 sm:pt-7 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published)) class="mt-0.5 rounded border-[#D4D0C8] text-[#A83300] focus:ring-[#A83300]">
                    <span>
                        <strong class="block text-[#18181B]">Published on Website</strong>
                        <span class="text-[12px] text-[#71717A]">Uncheck to save privately as a draft.</span>
                    </span>
                </label>
                <label class="flex items-start gap-2.5 text-[13.5px] pt-1 sm:pt-7 cursor-pointer">
                    <input type="checkbox" name="has_dot_mark" value="1" @checked(old('has_dot_mark', $project->has_dot_mark)) class="mt-0.5 rounded border-[#D4D0C8] text-[#A83300] focus:ring-[#A83300]">
                    <span>
                        <strong class="block text-[#18181B]">Orange Dot Accent</strong>
                        <span class="text-[12px] text-[#71717A]">For brand names ending in a dot (like aabo.).</span>
                    </span>
                </label>
            </div>
        </section>

        <!-- Step 3: Images & Gallery Posters -->
        <section class="bg-white border border-[#E4E4E7] rounded-lg p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-[#E4E4E7] pb-3">
                <h2 class="font-display font-bold text-[17px] text-[#18181B]">3. Images &amp; Posters</h2>
                <p class="text-[13px] text-[#52525B] mt-0.5">Upload the main project poster, optional client logo, and campaign gallery slides.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="p-4 rounded-lg border border-[#E4E4E7] bg-[#FAF9F7] flex flex-col gap-2.5">
                    <label for="cover_image" class="font-semibold text-[13px] text-[#18181B]">Main Card Poster Image {{ $isEdit ? '' : '*' }}</label>
                    <p class="text-[12px] text-[#71717A]">Vertical 3:4 poster image shown on the Work page and Service page cards (PNG/JPG/WebP, max 4 MB).</p>
                    @if ($project->cover_url)
                        <img src="{{ $project->cover_url }}" alt="" class="w-24 h-32 object-cover border border-[#E4E4E7] rounded">
                    @endif
                    <x-admin.file-input name="cover_image" id="cover_image" accept=".png,.jpg,.jpeg,.webp" hint="Click “Choose file” to upload the 3:4 cover poster (PNG, JPG, WebP — max 4 MB)." />
                </div>

                <div class="p-4 rounded-lg border border-[#E4E4E7] bg-[#FAF9F7] flex flex-col gap-2.5">
                    <label for="client_logo" class="font-semibold text-[13px] text-[#18181B]">Client Logo (Optional)</label>
                    <p class="text-[12px] text-[#71717A]">Transparent PNG or SVG logo badge shown on the case study page (max 2 MB).</p>
                    @if ($project->client_logo_url)
                        <img src="{{ $project->client_logo_url }}" alt="" class="h-12 w-auto object-contain bg-white p-1.5 border border-[#E4E4E7] rounded w-fit">
                        <label class="inline-flex items-center gap-1.5 text-[12px] text-[#BA1A1A] cursor-pointer">
                            <input type="checkbox" name="remove_client_logo" value="1"> Remove current logo
                        </label>
                    @endif
                    <x-admin.file-input name="client_logo" id="client_logo" accept=".png,.jpg,.jpeg,.webp,.svg" hint="Click “Choose file” to upload a transparent client logo (PNG/SVG — max 2 MB)." />
                </div>
            </div>

            <div class="p-4 rounded-lg border border-[#E4E4E7] bg-[#FAF9F7] flex flex-col gap-2.5">
                <label for="slides" class="font-semibold text-[13px] text-[#18181B]">Extra Gallery Slides / Posters (Optional — multiple allowed)</label>
                <p class="text-[12px] text-[#71717A]">Upload additional posters, social creatives, or screenshots displayed inside the project gallery slider.</p>
                <x-admin.file-input name="slides[]" id="slides" accept=".png,.jpg,.jpeg,.webp" :multiple="true" hint="Click “Choose file” to pick one or multiple poster images at once." />
            </div>
        </section>

        <!-- Step 4: Optional Campaign Video -->
        <section class="bg-white border border-[#E4E4E7] rounded-lg p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-[#E4E4E7] pb-3">
                <h2 class="font-display font-bold text-[17px] text-[#18181B]">4. Project Video (Optional)</h2>
                <p class="text-[13px] text-[#52525B] mt-0.5">Skip this section if the project only uses poster images.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="video_url" class="font-semibold text-[13px] text-[#18181B]">Video Link (YouTube / Vimeo / MP4)</label>
                    <input id="video_url" name="video_url" type="text" value="{{ old('video_url', $project->video_url) }}" placeholder="https://www.youtube.com/watch?v=..."
                           class="h-10 px-3 rounded border border-[#D4D0C8] bg-[#F7F6F4] text-[14px]">
                    <span class="text-[12px] text-[#71717A]">Paste a link if the campaign reel is hosted on YouTube or Vimeo.</span>
                    @if ($project->video_url)
                        <label class="inline-flex items-center gap-1.5 text-[12px] text-[#BA1A1A] pt-1 cursor-pointer">
                            <input type="checkbox" name="remove_video" value="1"> Remove attached video
                        </label>
                    @endif
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="video_file" class="font-semibold text-[13px] text-[#18181B]">Or Upload MP4 Video File (max 50 MB)</label>
                    <x-admin.file-input name="video_file" id="video_file" accept=".mp4,.webm,.mov" hint="Click “Choose file” to upload an MP4, WebM or MOV video directly." />
                </div>
            </div>

            <div class="p-4 rounded-lg border border-[#E4E4E7] bg-[#FAF9F7] flex flex-col gap-2">
                <label for="video_poster" class="font-semibold text-[13px] text-[#18181B]">Video Cover Thumbnail (Optional)</label>
                <p class="text-[12px] text-[#71717A]">Still preview photo shown before someone presses play.</p>
                @if ($project->video_poster_url)
                    <img src="{{ $project->video_poster_url }}" alt="" class="h-16 w-28 object-cover border border-[#E4E4E7] rounded">
                @endif
                <x-admin.file-input name="video_poster" id="video_poster" accept=".png,.jpg,.jpeg,.webp" hint="Click “Choose file” to upload a video thumbnail image (PNG, JPG, WebP)." />
            </div>
        </section>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-6 py-3 rounded-[6px] bg-[#A83300] hover:bg-[#18181B] text-white font-semibold text-[14.5px] transition-colors">
                {{ $isEdit ? 'Save Project Changes' : 'Create Project' }}
            </button>
            <a href="{{ route('admin.work.index') }}" class="px-5 py-3 rounded-[6px] border border-[#D4D0C8] bg-white hover:border-[#18181B] text-[14px] font-medium text-[#18181B] transition-colors">
                Cancel
            </a>
        </div>
    </form>

    @if ($isEdit && $project->slides->isNotEmpty())
        <section class="bg-white border border-[#E4E4E7] rounded-lg p-6 flex flex-col gap-4 max-w-5xl">
            <h2 class="font-display font-bold text-[17px]">Current Gallery Slides ({{ $project->slides->count() }})</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($project->slides as $slide)
                    <div class="border border-[#E4E4E7] rounded overflow-hidden flex flex-col">
                        <img src="{{ $slide->image_url }}" alt="{{ $slide->caption }}" class="w-full h-32 object-cover bg-[#F7F6F4]">
                        <div class="p-2 flex items-center justify-between gap-2 bg-white">
                            <span class="font-jakarta text-[11px] text-[#52525B] truncate">#{{ $loop->iteration }}</span>
                            <form action="{{ route('admin.work.slides.destroy', [$project, $slide]) }}" method="POST" onsubmit="return confirm('Remove this slide?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[12px] text-[#BA1A1A] hover:underline">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</x-admin.layouts.app>

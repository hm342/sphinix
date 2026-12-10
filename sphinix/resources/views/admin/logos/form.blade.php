@php
    $isEdit = $logo->exists;
@endphp
<x-admin.layouts.app :title="($isEdit ? 'Edit Logo' : 'Add Logo') . ' — Sphinix CMS'" :heading="$isEdit ? 'Edit Company Logo: ' . $logo->name : 'Add Company Logo'">
    <x-slot:actions>
        <a href="{{ route('admin.logos.index') }}" class="admin-btn-secondary">← Back to Logos</a>
    </x-slot:actions>

    <form action="{{ $isEdit ? route('admin.logos.update', $logo) : route('admin.logos.store') }}"
          method="POST" enctype="multipart/form-data"
          class="admin-card p-6 md:p-7 flex flex-col gap-6 max-w-4xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="border-b border-black/[0.08] pb-3">
            <h2 class="font-display font-semibold text-[17px] text-[#171717]">Client Logo Details</h2>
            <p class="text-[13px] text-[#525252] mt-0.5">Active logos marked for the Carousel appear automatically in the “Worked with 150+ businesses” strip.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="flex flex-col gap-1.5">
                <label for="name" class="font-semibold text-[13px] text-[#171717]">Company Name *</label>
                <input id="name" name="name" type="text" value="{{ old('name', $logo->name) }}" required placeholder="e.g. Veer Jewellers" class="admin-input">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="subtitle" class="font-semibold text-[13px] text-[#171717]">Industry / Tag</label>
                <input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $logo->subtitle) }}" placeholder="e.g. Jewelry &amp; Retail" class="admin-input">
            </div>
        </div>

        <div class="p-4 rounded-[10px] border border-black/[0.08] bg-[#FAF9F7] flex flex-col gap-3">
            <label for="logo" class="font-semibold text-[13px] text-[#171717]">Logo Image File (Optional)</label>
            @if ($logo->logo_url)
                <div class="flex flex-wrap items-center gap-4">
                    <div class="w-40 h-16 bg-white border border-black/[0.08] rounded-[8px] flex items-center justify-center p-2">
                        <img src="{{ $logo->logo_url }}" alt="{{ $logo->name }}" class="max-h-12 w-auto object-contain">
                    </div>
                    <label class="inline-flex items-center gap-2 text-[13px] text-[#dc2626] cursor-pointer">
                        <input type="checkbox" name="remove_logo" value="1">
                        <span>Remove attached logo file</span>
                    </label>
                </div>
            @endif
            <x-admin.file-input name="logo" id="logo" accept=".png,.jpg,.jpeg,.webp,.svg" hint="Click “Choose file” to attach a PNG, WebP, JPG or SVG logo (max 2 MB)." />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="flex flex-col gap-1.5">
                <label for="carousel_row" class="font-semibold text-[13px] text-[#171717]">Carousel Row *</label>
                <select id="carousel_row" name="carousel_row" class="admin-select">
                    <option value="1" @selected((int) old('carousel_row', $logo->carousel_row) === 1)>Row 1 (Left → Right)</option>
                    <option value="2" @selected((int) old('carousel_row', $logo->carousel_row) === 2)>Row 2 (Right → Left)</option>
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="case_study_slug" class="font-semibold text-[13px] text-[#171717]">Link to Case Study</label>
                <select id="case_study_slug" name="case_study_slug" class="admin-select">
                    <option value="">None</option>
                    @foreach ($caseStudies as $cs)
                        <option value="{{ $cs->slug }}" @selected(old('case_study_slug', $logo->case_study_slug) === $cs->slug)>{{ $cs->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="sort_order" class="font-semibold text-[13px] text-[#171717]">Display Order *</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $logo->sort_order) }}" required class="admin-input tabular-nums">
            </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-2 border-t border-black/[0.08]">
            <label class="inline-flex items-center gap-2 text-[13.5px] cursor-pointer">
                <input type="checkbox" name="show_in_marquee" value="1" @checked(old('show_in_marquee', $logo->show_in_marquee)) class="rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
                <span>Show in Home Carousel</span>
            </label>
            <label class="inline-flex items-center gap-2 text-[13.5px] cursor-pointer">
                <input type="checkbox" name="show_in_directory" value="1" @checked(old('show_in_directory', $logo->show_in_directory)) class="rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
                <span>Show in Work Directory</span>
            </label>
            <label class="inline-flex items-center gap-2 text-[13.5px] cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $logo->is_active)) class="rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
                <span>Active (Visible)</span>
            </label>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="admin-btn-primary h-10 px-6 text-[14px]">
                {{ $isEdit ? 'Save Logo' : 'Create Logo' }}
            </button>
            <a href="{{ route('admin.logos.index') }}" class="admin-btn-secondary h-10 px-5">Cancel</a>
        </div>
    </form>
</x-admin.layouts.app>

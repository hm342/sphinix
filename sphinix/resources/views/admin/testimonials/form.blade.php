@php
    $isEdit = $testimonial->exists;
@endphp
<x-admin.layouts.app :title="($isEdit ? 'Edit Testimonial' : 'Add Testimonial') . ' — Sphinix CMS'" :heading="$isEdit ? 'Edit Testimonial' : 'Add Client Testimonial'">
    <x-slot:actions>
        <a href="{{ route('admin.testimonials.index') }}" class="admin-btn-secondary">← Back to Testimonials</a>
    </x-slot:actions>

    <form action="{{ $isEdit ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
          method="POST" class="admin-card p-6 md:p-7 flex flex-col gap-5 max-w-4xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="border-b border-black/[0.08] pb-3">
            <h2 class="font-display font-semibold text-[17px] text-[#171717]">Client Review Details</h2>
            <p class="text-[13px] text-[#525252] mt-0.5">Active testimonials appear in the interactive Client Reviews section on the Homepage.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="flex flex-col gap-1.5">
                <label for="tab_label" class="font-semibold text-[13px] text-[#171717]">Company / Tab Name *</label>
                <input id="tab_label" name="tab_label" type="text" value="{{ old('tab_label', $testimonial->tab_label) }}" required placeholder="e.g. aabo." class="admin-input">
                <span class="text-[12px] text-[#737373]">Short label shown on the testimonial selector pill.</span>
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="rating" class="font-semibold text-[13px] text-[#171717]">Star Rating (1–5) *</label>
                <input id="rating" name="rating" type="number" min="1" max="5" value="{{ old('rating', $testimonial->rating) }}" required class="admin-input tabular-nums">
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="quote" class="font-semibold text-[13px] text-[#171717]">Client Quote *</label>
            <textarea id="quote" name="quote" rows="4" required placeholder="Paste the client's feedback quote here..." class="admin-textarea">{{ old('quote', $testimonial->quote) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="flex flex-col gap-1.5">
                <label for="author_name" class="font-semibold text-[13px] text-[#171717]">Client Name *</label>
                <input id="author_name" name="author_name" type="text" value="{{ old('author_name', $testimonial->author_name) }}" required class="admin-input">
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="author_role" class="font-semibold text-[13px] text-[#171717]">Role &amp; Company *</label>
                <input id="author_role" name="author_role" type="text" value="{{ old('author_role', $testimonial->author_role) }}" required placeholder="e.g. Founder, aabo." class="admin-input">
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="sort_order" class="font-semibold text-[13px] text-[#171717]">Display Order *</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $testimonial->sort_order) }}" required class="admin-input tabular-nums">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-[13.5px] pt-2 border-t border-black/[0.08] cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active)) class="rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
            <span>Active (Show in Homepage Client Reviews)</span>
        </label>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="admin-btn-primary h-10 px-6 text-[14px]">
                {{ $isEdit ? 'Save Testimonial' : 'Add Testimonial' }}
            </button>
            <a href="{{ route('admin.testimonials.index') }}" class="admin-btn-secondary h-10 px-5">Cancel</a>
        </div>
    </form>
</x-admin.layouts.app>

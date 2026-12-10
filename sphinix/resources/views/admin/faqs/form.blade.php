@php
    $isEdit = $faq->exists;
@endphp
<x-admin.layouts.app :title="($isEdit ? 'Edit FAQ' : 'Add FAQ') . ' — Sphinix CMS'" :heading="$isEdit ? 'Edit FAQ' : 'Add Frequently Asked Question'">
    <x-slot:actions>
        <a href="{{ route('admin.faqs.index') }}" class="admin-btn-secondary">← Back to FAQs</a>
    </x-slot:actions>

    <form action="{{ $isEdit ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}"
          method="POST" class="admin-card p-6 md:p-7 flex flex-col gap-5 max-w-4xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="border-b border-black/[0.08] pb-3">
            <h2 class="font-display font-semibold text-[17px] text-[#171717]">FAQ Question &amp; Answer</h2>
            <p class="text-[13px] text-[#525252] mt-0.5">Choose whether this FAQ appears on the Home page or Contact page.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="flex flex-col gap-1.5">
                <label for="placement" class="font-semibold text-[13px] text-[#171717]">Page Placement *</label>
                <select id="placement" name="placement" class="admin-select">
                    <option value="home" @selected(old('placement', $faq->placement) === 'home')>Home Page (Products &amp; FAQ band)</option>
                    <option value="contact" @selected(old('placement', $faq->placement) === 'contact')>Contact Page</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="sort_order" class="font-semibold text-[13px] text-[#171717]">Display Order *</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $faq->sort_order) }}" required class="admin-input tabular-nums">
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="question" class="font-semibold text-[13px] text-[#171717]">Question *</label>
            <input id="question" name="question" type="text" value="{{ old('question', $faq->question) }}" required placeholder="e.g. How soon do monthly social media retainers start?" class="admin-input">
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="answer" class="font-semibold text-[13px] text-[#171717]">Answer *</label>
            <textarea id="answer" name="answer" rows="4" required placeholder="Write a clear, helpful answer..." class="admin-textarea">{{ old('answer', $faq->answer) }}</textarea>
        </div>

        <div class="flex flex-wrap gap-6 pt-2 border-t border-black/[0.08]">
            <label class="inline-flex items-center gap-2 text-[13.5px] cursor-pointer">
                <input type="checkbox" name="is_open_by_default" value="1" @checked(old('is_open_by_default', $faq->is_open_by_default)) class="rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
                <span>Expanded by default</span>
            </label>
            <label class="inline-flex items-center gap-2 text-[13.5px] cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->is_active)) class="rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
                <span>Active on Website</span>
            </label>
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="admin-btn-primary h-10 px-6 text-[14px]">
                {{ $isEdit ? 'Save FAQ' : 'Add FAQ' }}
            </button>
            <a href="{{ route('admin.faqs.index') }}" class="admin-btn-secondary h-10 px-5">Cancel</a>
        </div>
    </form>
</x-admin.layouts.app>

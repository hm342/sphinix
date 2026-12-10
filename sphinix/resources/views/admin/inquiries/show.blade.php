<x-admin.layouts.app title="Inquiry Details — Sphinix CMS" :heading="'Inquiry from ' . $inquiry->name">
    <x-slot:actions>
        <a href="{{ route('admin.inquiries.index') }}" class="admin-btn-secondary">← Back to Inquiries</a>
    </x-slot:actions>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 admin-card p-6 md:p-7 flex flex-col gap-5">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-[14px]">
                <div>
                    <dt class="text-[12px] font-medium text-[#737373]">Full Name</dt>
                    <dd class="font-semibold text-[#171717] mt-0.5">{{ $inquiry->name }}</dd>
                </div>
                <div>
                    <dt class="text-[12px] font-medium text-[#737373]">Primary Service Needed</dt>
                    <dd class="font-semibold text-[#A83300] mt-0.5">{{ $inquiry->service }}</dd>
                </div>
                <div>
                    <dt class="text-[12px] font-medium text-[#737373]">Work Email</dt>
                    <dd class="mt-0.5"><a href="mailto:{{ $inquiry->email }}" class="font-medium text-[#171717] hover:text-[#A83300] hover:underline">{{ $inquiry->email }}</a></dd>
                </div>
                <div>
                    <dt class="text-[12px] font-medium text-[#737373]">Phone Number</dt>
                    <dd class="mt-0.5 tabular-nums"><a href="tel:{{ $inquiry->phone }}" class="font-medium text-[#171717] hover:text-[#A83300] hover:underline">{{ $inquiry->phone }}</a></dd>
                </div>
            </dl>

            <div class="pt-4 border-t border-black/[0.08] flex flex-col gap-2">
                <span class="text-[12px] font-medium text-[#737373]">Project Details &amp; Message</span>
                <p class="text-[14.5px] leading-[1.65] whitespace-pre-line text-[#171717]">
                    {{ $inquiry->message ?: 'No project message provided.' }}
                </p>
            </div>

            <div class="pt-4 border-t border-black/[0.08] text-[12px] text-[#737373] flex flex-wrap gap-4 tabular-nums">
                <span>Submitted: {{ $inquiry->created_at?->format('M j, Y H:i') }}</span>
                @if ($inquiry->ip_address)
                    <span>IP: {{ $inquiry->ip_address }}</span>
                @endif
            </div>
        </div>

        <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" class="lg:col-span-5 admin-card p-6 md:p-7 flex flex-col gap-4">
            @csrf
            @method('PATCH')
            <h2 class="font-display font-semibold text-[17px] text-[#171717]">Manage Lead Status</h2>

            <div class="flex flex-col gap-1.5">
                <label for="status" class="font-semibold text-[13px] text-[#171717]">Lead Status</label>
                <select id="status" name="status" class="admin-select">
                    @foreach ($statuses as $key => $label)
                        <option value="{{ $key }}" @selected(old('status', $inquiry->status) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="admin_notes" class="font-semibold text-[13px] text-[#171717]">Internal Team Notes</label>
                <textarea id="admin_notes" name="admin_notes" rows="5" placeholder="Add follow-up notes, call summary, or next actions..." class="admin-textarea">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
            </div>

            <button type="submit" class="admin-btn-primary h-10 px-5 text-[14px]">
                Update Inquiry
            </button>
        </form>
    </div>
</x-admin.layouts.app>

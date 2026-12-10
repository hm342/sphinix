<x-admin.layouts.app title="Contact Inquiries — Sphinix CMS" heading="Contact Inquiries">
    <form method="GET" action="{{ route('admin.inquiries.index') }}" class="flex flex-wrap items-center gap-3">
        <div class="w-44">
            <select name="status" class="admin-select bg-white">
                <option value="all" @selected($activeStatus === 'all')>All Statuses</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($activeStatus === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-72 max-w-full">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search name, email, phone, service..." class="admin-input bg-white">
        </div>
        <button type="submit" class="h-10 px-4 rounded-[8px] bg-[#171717] hover:bg-[#A83300] text-white text-[13.5px] font-semibold transition-colors">
            Filter
        </button>
        @if ($activeStatus !== 'all' || $search !== '')
            <a href="{{ route('admin.inquiries.index') }}" class="h-10 px-3 inline-flex items-center text-[13px] font-medium text-[#525252] hover:text-[#171717]">Reset</a>
        @endif
    </form>

    <div class="admin-card overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-black/[0.08] bg-[#fafafa] text-[12px] font-semibold text-[#525252]">
                    <th class="py-3 px-4">Date</th>
                    <th class="py-3 px-4">Contact</th>
                    <th class="py-3 px-4">Requested Service</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/[0.06] text-[13.5px]">
                @forelse ($inquiries as $inq)
                    <tr class="hover:bg-[#fafafa] transition-colors">
                        <td class="py-3.5 px-4 text-[12.5px] text-[#525252] tabular-nums whitespace-nowrap">{{ $inq->created_at?->format('M j, Y H:i') }}</td>
                        <td class="py-3.5 px-4">
                            <p class="font-semibold text-[#171717]">{{ $inq->name }}</p>
                            <p class="text-[12px] text-[#737373]">{{ $inq->email }} · {{ $inq->phone }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-[13px] text-[#171717]">{{ $inq->service }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $inq->status === 'new' ? 'bg-[#FFF4EE] text-[#A83300]' : ($inq->status === 'replied' ? 'bg-[#ecfdf3] text-[#15803d]' : 'bg-[#f4f4f5] text-[#525252]') }}">
                                {{ $statuses[$inq->status] ?? ucfirst($inq->status) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.inquiries.show', $inq) }}" class="text-[13px] font-semibold text-[#A83300] hover:underline mr-3">Open</a>
                            <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" class="inline" onsubmit="return confirm('Delete this inquiry?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[13px] font-medium text-[#dc2626] hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-[#737373]">No inquiries found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $inquiries->links() }}</div>
</x-admin.layouts.app>

<x-admin.layouts.app title="Newsletter Subscribers — Sphinix CMS" heading="Newsletter Subscribers">
    <x-slot:actions>
        <a href="{{ route('admin.subscribers.export') }}" class="admin-btn-secondary">
            Export CSV
        </a>
    </x-slot:actions>

    <form method="GET" action="{{ route('admin.subscribers.index') }}" class="flex flex-wrap items-center gap-3">
        <div class="w-40">
            <select name="status" class="admin-select bg-white">
                <option value="all" @selected($activeStatus === 'all')>All Statuses</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($activeStatus === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-72 max-w-full">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search email..." class="admin-input bg-white">
        </div>
        <button type="submit" class="h-10 px-4 rounded-[8px] bg-[#171717] hover:bg-[#A83300] text-white text-[13.5px] font-semibold transition-colors">
            Filter
        </button>
        @if ($activeStatus !== 'all' || $search !== '')
            <a href="{{ route('admin.subscribers.index') }}" class="h-10 px-3 inline-flex items-center text-[13px] font-medium text-[#525252] hover:text-[#171717]">Reset</a>
        @endif
    </form>

    <div class="admin-card overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-black/[0.08] bg-[#fafafa] text-[12px] font-semibold text-[#525252]">
                    <th class="py-3 px-4">Subscriber Email</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4">Subscribed On</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/[0.06] text-[13.5px]">
                @forelse ($subscribers as $sub)
                    <tr class="hover:bg-[#fafafa] transition-colors">
                        <td class="py-3.5 px-4 font-medium text-[#171717]">{{ $sub->email }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $sub->status === 'active' ? 'bg-[#ecfdf3] text-[#15803d]' : 'bg-[#f4f4f5] text-[#525252]' }}">
                                {{ $statuses[$sub->status] ?? ucfirst($sub->status) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-[12.5px] text-[#525252] tabular-nums whitespace-nowrap">
                            {{ $sub->subscribed_at?->format('M j, Y H:i') ?? $sub->created_at?->format('M j, Y H:i') }}
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <form action="{{ route('admin.subscribers.toggle', $sub) }}" method="POST" class="inline mr-3">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-[13px] font-semibold text-[#A83300] hover:underline">
                                    {{ $sub->status === 'active' ? 'Unsubscribe' : 'Reactivate' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.subscribers.destroy', $sub) }}" method="POST" class="inline" onsubmit="return confirm('Delete subscriber?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[13px] font-medium text-[#dc2626] hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center text-[#737373]">No subscribers yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $subscribers->links() }}</div>
</x-admin.layouts.app>

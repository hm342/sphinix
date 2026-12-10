<x-admin.layouts.app title="Insights & Notes — Sphinix CMS" heading="Notes & Insights">
    <x-slot:actions>
        <a href="{{ route('admin.insights.create') }}" class="admin-btn-primary">
            + Publish Insight
        </a>
    </x-slot:actions>

    <div class="admin-card overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-black/[0.08] bg-[#fafafa] text-[12px] font-semibold text-[#525252]">
                    <th class="py-3 px-4">Date</th>
                    <th class="py-3 px-4">Article Title</th>
                    <th class="py-3 px-4">Category</th>
                    <th class="py-3 px-4">Placement &amp; Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/[0.06] text-[13.5px]">
                @forelse ($insights as $insight)
                    <tr class="hover:bg-[#fafafa] transition-colors">
                        <td class="py-3.5 px-4 text-[12.5px] text-[#525252] tabular-nums whitespace-nowrap">{{ $insight->formatted_date }}</td>
                        <td class="py-3.5 px-4">
                            <p class="font-semibold text-[#171717]">{{ $insight->title }}</p>
                            <p class="text-[12px] text-[#737373]">{{ $insight->author_name }} · {{ $insight->read_time }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-[12.5px] text-[#525252]">{{ $insight->category_label }}</td>
                        <td class="py-3.5 px-4">
                            <div class="flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $insight->is_published ? 'bg-[#ecfdf3] text-[#15803d]' : 'bg-[#f4f4f5] text-[#525252]' }}">
                                    {{ $insight->is_published ? 'Published' : 'Draft' }}
                                </span>
                                @if ($insight->is_featured)
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#FFF4EE] text-[#A83300] text-[11.5px] font-medium">Featured</span>
                                @endif
                                @if ($insight->show_on_home)
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#f4f4f5] text-[#171717] text-[11.5px] font-medium">Home List</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.insights.edit', $insight) }}" class="text-[13px] font-semibold text-[#A83300] hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.insights.destroy', $insight) }}" method="POST" class="inline" onsubmit="return confirm('Delete this insight?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[13px] font-medium text-[#dc2626] hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-[#737373]">No insights published yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>

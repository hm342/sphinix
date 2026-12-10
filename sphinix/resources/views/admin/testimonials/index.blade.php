<x-admin.layouts.app title="Testimonials — Sphinix CMS" heading="Client Testimonials">
    <x-slot:actions>
        <a href="{{ route('admin.testimonials.create') }}" class="admin-btn-primary">
            + Add Testimonial
        </a>
    </x-slot:actions>

    <div class="admin-card overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-black/[0.08] bg-[#fafafa] text-[12px] font-semibold text-[#525252]">
                    <th class="py-3 px-4">Tab Label</th>
                    <th class="py-3 px-4">Client Review</th>
                    <th class="py-3 px-4">Author</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/[0.06] text-[13.5px]">
                @forelse ($testimonials as $item)
                    <tr class="hover:bg-[#fafafa] transition-colors">
                        <td class="py-3.5 px-4 font-semibold text-[#171717] whitespace-nowrap">{{ $item->tab_label }}</td>
                        <td class="py-3.5 px-4 max-w-md text-[#525252] line-clamp-2">{{ $item->quote }}</td>
                        <td class="py-3.5 px-4">
                            <p class="font-medium text-[#171717]">{{ $item->author_name }}</p>
                            <p class="text-[12px] text-[#737373]">{{ $item->author_role }}</p>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $item->is_active ? 'bg-[#ecfdf3] text-[#15803d]' : 'bg-[#f4f4f5] text-[#525252]' }}">
                                {{ $item->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.testimonials.edit', $item) }}" class="text-[13px] font-semibold text-[#A83300] hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Delete this testimonial?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[13px] font-medium text-[#dc2626] hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-[#737373]">No testimonials added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>

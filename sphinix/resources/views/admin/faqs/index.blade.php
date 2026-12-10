<x-admin.layouts.app title="FAQs — Sphinix CMS" heading="Frequently Asked Questions">
    <x-slot:actions>
        <a href="{{ route('admin.faqs.create') }}" class="admin-btn-primary">
            + Add FAQ
        </a>
    </x-slot:actions>

    <div class="admin-card overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-black/[0.08] bg-[#fafafa] text-[12px] font-semibold text-[#525252]">
                    <th class="py-3 px-4">Page Placement</th>
                    <th class="py-3 px-4">Question</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/[0.06] text-[13.5px]">
                @forelse ($faqs as $faq)
                    <tr class="hover:bg-[#fafafa] transition-colors">
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FFF4EE] text-[#A83300] text-[11.5px] font-medium">
                                {{ $faq->placement === 'home' ? 'Home Page' : 'Contact Page' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 font-medium text-[#171717]">{{ $faq->question }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $faq->is_active ? 'bg-[#ecfdf3] text-[#15803d]' : 'bg-[#f4f4f5] text-[#525252]' }}">
                                {{ $faq->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.faqs.edit', $faq) }}" class="text-[13px] font-semibold text-[#A83300] hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="inline" onsubmit="return confirm('Delete this FAQ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[13px] font-medium text-[#dc2626] hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center text-[#737373]">No FAQs added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>

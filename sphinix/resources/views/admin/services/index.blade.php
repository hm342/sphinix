<x-admin.layouts.app title="Services — Sphinix CMS" heading="Services">
    <x-slot:actions>
        <a href="{{ route('admin.services.create') }}" class="admin-btn-primary">
            + Add Service
        </a>
    </x-slot:actions>

    <div class="admin-card overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-black/[0.08] bg-[#fafafa] text-[12px] font-semibold text-[#525252]">
                    <th class="py-3 px-4">#</th>
                    <th class="py-3 px-4">Service</th>
                    <th class="py-3 px-4">Menu Label</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/[0.06] text-[13.5px]">
                @forelse ($services as $service)
                    <tr class="hover:bg-[#fafafa] transition-colors">
                        <td class="py-3.5 px-4 text-[12.5px] font-semibold text-[#A83300] tabular-nums">{{ $service->num }}</td>
                        <td class="py-3.5 px-4">
                            <p class="font-semibold text-[#171717]">{{ $service->title }}</p>
                            <p class="text-[12px] text-[#737373]">{{ $service->eyebrow }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-[13px] text-[#525252]">{{ $service->nav_title }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $service->is_active ? 'bg-[#ecfdf3] text-[#15803d]' : 'bg-[#f4f4f5] text-[#525252]' }}">
                                {{ $service->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-[13px] font-semibold text-[#A83300] hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Delete this service?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[13px] font-medium text-[#dc2626] hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-[#737373]">No services configured yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>

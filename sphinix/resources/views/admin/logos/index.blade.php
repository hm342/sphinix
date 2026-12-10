<x-admin.layouts.app title="Company Logos — Sphinix CMS" heading="Company Logos (150+ Businesses Carousel)">
    <x-slot:actions>
        <a href="{{ route('admin.logos.create') }}" class="admin-btn-primary">
            + Add Company Logo
        </a>
    </x-slot:actions>

    <p class="text-[13.5px] text-[#525252]">
        Attach a logo image (PNG, WebP, JPG, or SVG) to any client below. Active logos marked <strong>Show in Home Carousel</strong> automatically appear in the <em>“Worked with 150+ businesses.”</em> marquee on the home page.
    </p>

    <div class="admin-card overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-black/[0.08] bg-[#fafafa] text-[12px] font-semibold text-[#525252]">
                    <th class="py-3 px-4">Preview</th>
                    <th class="py-3 px-4">Company</th>
                    <th class="py-3 px-4">Carousel Row</th>
                    <th class="py-3 px-4">Placement</th>
                    <th class="py-3 px-4">Case Study</th>
                    <th class="py-3 px-4">Order</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/[0.06] text-[13.5px]">
                @forelse ($logos as $logo)
                    <tr class="hover:bg-[#fafafa] transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="w-28 h-12 rounded-[8px] border border-black/[0.08] bg-white flex items-center justify-center px-2 overflow-hidden">
                                @if ($logo->logo_url)
                                    <img src="{{ $logo->logo_url }}" alt="{{ $logo->name }}" class="max-h-9 w-auto object-contain">
                                @else
                                    <span class="text-[11.5px] text-[#737373]">Text only</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <p class="font-semibold text-[#171717]">{{ $logo->name }}</p>
                            @if ($logo->subtitle)
                                <p class="text-[12px] text-[#737373]">{{ $logo->subtitle }}</p>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-[12.5px] text-[#525252] whitespace-nowrap">
                            {{ $logo->carousel_row === 1 ? 'Row 1 (Left → Right)' : 'Row 2 (Right → Left)' }}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="flex flex-wrap gap-1.5">
                                @if (! $logo->is_active)
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#f4f4f5] text-[#525252] text-[11.5px] font-medium">Hidden</span>
                                @else
                                    @if ($logo->show_in_marquee)
                                        <span class="px-2.5 py-0.5 rounded-full bg-[#FFF4EE] text-[#A83300] text-[11.5px] font-medium">Carousel</span>
                                    @endif
                                    @if ($logo->show_in_directory)
                                        <span class="px-2.5 py-0.5 rounded-full bg-[#f4f4f5] text-[#171717] text-[11.5px] font-medium">Directory</span>
                                    @endif
                                @endif
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-[12.5px] text-[#525252]">
                            {{ $logo->case_study_slug ?: '—' }}
                        </td>
                        <td class="py-3.5 px-4 text-[12.5px] text-[#525252] tabular-nums">
                            {{ $logo->sort_order }}
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.logos.edit', $logo) }}" class="text-[13px] font-semibold text-[#A83300] hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.logos.destroy', $logo) }}" method="POST" class="inline" onsubmit="return confirm('Delete this client logo?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[13px] font-medium text-[#dc2626] hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-[#737373]">No company logos added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>

<x-admin.layouts.app title="Work & Case Studies — Sphinix CMS" heading="Work & Portfolio Case Studies">
    <x-slot:actions>
        <a href="{{ route('admin.work.create') }}" class="admin-btn-primary">
            + Add Project
        </a>
    </x-slot:actions>

    <div class="admin-card overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-black/[0.08] bg-[#fafafa] text-[12px] font-semibold text-[#525252]">
                    <th class="py-3 px-4">Cover</th>
                    <th class="py-3 px-4">Project</th>
                    <th class="py-3 px-4">Shown on Service Pages</th>
                    <th class="py-3 px-4">Work Filters</th>
                    <th class="py-3 px-4">Gallery</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/[0.06] text-[13.5px]">
                @forelse ($caseStudies as $cs)
                    @php
                        $assignedSlugs = $serviceMap[$cs->id] ?? [];
                        $catKeys = array_filter(explode(' ', (string) $cs->categories));
                    @endphp
                    <tr class="hover:bg-[#fafafa] transition-colors">
                        <td class="py-3.5 px-4">
                            @if ($cs->cover_url)
                                <img src="{{ $cs->cover_url }}" alt="{{ $cs->name }}" class="w-12 h-16 object-cover border border-black/[0.08] rounded-[6px] bg-[#F7F6F4]">
                            @else
                                <div class="w-12 h-16 rounded-[6px] border border-black/[0.08] bg-[#F7F6F4] flex items-center justify-center text-[11px] text-[#737373]">—</div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <p class="font-semibold text-[#171717]">{{ $cs->name }}</p>
                            <p class="text-[12px] text-[#737373]">{{ $cs->industry }}</p>
                        </td>
                        <td class="py-3.5 px-4">
                            @if ($assignedSlugs !== [])
                                <div class="flex flex-wrap gap-1 max-w-[260px]">
                                    @foreach ($assignedSlugs as $slug)
                                        <span class="px-2 py-0.5 rounded-full bg-[#FFF4EE] text-[#A83300] text-[11px] font-medium">
                                            {{ $serviceOptions[$slug] ?? $slug }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-[12px] text-[#737373]">Work page only</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-[12.5px] text-[#525252]">
                            {{ collect($catKeys)->map(fn ($k) => $categoryOptions[$k] ?? $k)->implode(', ') }}
                        </td>
                        <td class="py-3.5 px-4 text-[12.5px] text-[#525252] tabular-nums whitespace-nowrap">{{ $cs->slides_count }} slides</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium {{ $cs->is_published ? 'bg-[#ecfdf3] text-[#15803d]' : 'bg-[#f4f4f5] text-[#525252]' }}">
                                {{ $cs->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.work.edit', $cs) }}" class="text-[13px] font-semibold text-[#A83300] hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.work.destroy', $cs) }}" method="POST" class="inline" onsubmit="return confirm('Delete this project and all its slides?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[13px] font-medium text-[#dc2626] hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-[#737373]">No projects found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>

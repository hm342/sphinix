@props([
    'name',
    'id' => null,
    'accept' => '.png,.jpg,.jpeg,.webp',
    'multiple' => false,
    'hint' => 'Click “Choose file” to select a file from your computer.',
])
@php
    $inputId = $id ?? str_replace(['[', ']'], '', $name);
@endphp
<div class="rounded-[8px] border border-dashed border-[#C7C2B8] hover:border-[#A83300] bg-white p-3 transition-colors">
    <input id="{{ $inputId }}"
           name="{{ $name }}"
           type="file"
           accept="{{ $accept }}"
           @if($multiple) multiple @endif
           class="block w-full text-[13px] text-[#52525B] cursor-pointer
                  file:mr-3 file:py-2 file:px-4 file:rounded-[6px] file:border-0
                  file:bg-[#18181B] hover:file:bg-[#A83300] file:text-white
                  file:font-jakarta file:text-[12.5px] file:font-semibold
                  file:cursor-pointer file:transition-colors">
    @if ($hint)
        <p class="mt-2 text-[11.5px] text-[#71717A] leading-snug">{{ $hint }}</p>
    @endif
</div>

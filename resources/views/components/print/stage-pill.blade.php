@props([
    'stage' => "''",
    'size' => 'md',
])
@php($pad = $size === 'sm' ? 'px-2 py-0.5 text-[11px]' : 'px-2.5 py-1 text-xs')
{{-- `stage` is an Alpine expression resolving to a production stage id. --}}
<span x-data="{ get s() { return window.prHelpers.getStage({{ $stage }}); } }"
    class="inline-flex items-center gap-1.5 rounded-full font-medium {{ $pad }}"
    :style="`background-color: ${s.color}1f; color: ${s.color}`">
    <span class="h-1.5 w-1.5 rounded-full" :style="`background-color: ${s.color}`"></span>
    <span x-text="$t('stages.' + s.nameKey)"></span>
</span>

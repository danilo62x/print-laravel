@props([
    'current' => "''",
    'orientation' => 'horizontal',
])
{{-- Stage progress timeline. `current` is an Alpine expression resolving to a stage id. --}}
@php($stageIcons = [
    'arte' => 'palette', 'aprovacao' => 'thumbs-up', 'producao' => 'printer',
    'acabamento' => 'scissors', 'pronto' => 'package', 'entregue' => 'truck',
])
<div x-data="{
        stages: window.prHelpers.stages(),
        get currentIdx() { return window.prHelpers.stageIndex({{ $current }}); },
    }">
    @if ($orientation === 'vertical')
        <ol class="relative space-y-5 pl-2">
            <template x-for="(stage, i) in stages" :key="stage.id">
                <li class="relative flex items-start gap-3">
                    <template x-if="i < stages.length - 1">
                        <span class="absolute left-[15px] top-8 h-[calc(100%+4px)] w-0.5"
                            :style="`background-color: ${i < currentIdx ? stage.color : 'var(--tx-border)'}`"></span>
                    </template>
                    <span class="z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2"
                        :style="`border-color: ${(i < currentIdx || i === currentIdx) ? stage.color : 'var(--tx-border)'}; background-color: ${i < currentIdx ? stage.color : 'var(--tx-card-bg)'}; color: ${i < currentIdx ? '#fff' : (i === currentIdx ? stage.color : 'var(--tx-text-muted)')}`">
                        <template x-if="i < currentIdx"><x-icon name="check" :size="15" /></template>
                        <template x-if="i >= currentIdx">
                            <span class="inline-flex">
                                @foreach ($stageIcons as $sid => $icon)
                                    <span x-show="stage.id === '{{ $sid }}'"><x-icon name="{{ $icon }}" :size="15" /></span>
                                @endforeach
                            </span>
                        </template>
                    </span>
                    <div class="pt-1">
                        <p class="text-sm font-medium" :class="i === currentIdx ? 'text-heading' : 'text-body'" x-text="$t('stages.' + stage.nameKey)"></p>
                        <template x-if="i === currentIdx">
                            <p class="text-xs text-muted" x-text="$t('production.currentStage')"></p>
                        </template>
                    </div>
                </li>
            </template>
        </ol>
    @else
        <div class="flex items-center">
            <template x-for="(stage, i) in stages" :key="stage.id">
                <div class="flex flex-1 items-center last:flex-none">
                    <div class="flex flex-col items-center gap-1.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border-2"
                            :style="`border-color: ${(i < currentIdx || i === currentIdx) ? stage.color : 'var(--tx-border)'}; background-color: ${i < currentIdx ? stage.color : 'var(--tx-card-bg)'}; color: ${i < currentIdx ? '#fff' : (i === currentIdx ? stage.color : 'var(--tx-text-muted)')}`">
                            <template x-if="i < currentIdx"><x-icon name="check" :size="14" /></template>
                            <template x-if="i >= currentIdx">
                                <span class="inline-flex">
                                    @foreach ($stageIcons as $sid => $icon)
                                        <span x-show="stage.id === '{{ $sid }}'"><x-icon name="{{ $icon }}" :size="14" /></span>
                                    @endforeach
                                </span>
                            </template>
                        </span>
                        <span class="text-[11px] font-medium" :class="i === currentIdx ? 'text-heading' : 'text-muted'" x-text="$t('stages.' + stage.nameKey)"></span>
                    </div>
                    <template x-if="i < stages.length - 1">
                        <span class="mx-1 mb-5 h-0.5 flex-1" :style="`background-color: ${i < currentIdx ? stage.color : 'var(--tx-border)'}`"></span>
                    </template>
                </div>
            </template>
        </div>
    @endif
</div>

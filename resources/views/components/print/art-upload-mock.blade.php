@props([
    'value' => 'null',
    'onChange' => null,
])
{{-- Fake drag-and-drop dropzone (mirrors print/react ArtUploadMock). Reads the
     dropped/selected file name & size but never uploads. `value` is an Alpine
     expression for the initial art ({name,sizeKb,kind} | null); `onChange`, if
     given, is an Alpine expression called with the new art (or null). --}}
<div x-data="{
        art: {{ $value }},
        emit(a) { @if ($onChange) (($art) => { {{ $onChange }} })(a); @endif },
        accept(file) {
            const kind = (file.type.includes('pdf') || file.name.toLowerCase().endsWith('.pdf')) ? 'pdf' : 'image';
            this.art = { name: file.name, sizeKb: Math.max(1, Math.round(file.size / 1024)), kind };
            this.emit(this.art);
        },
        clear() { this.art = null; this.emit(null); },
        dragging: false,
    }">
    <template x-if="art">
        <div class="flex items-center gap-3 rounded-xl border border-themed bg-card-bg p-4 surface-card">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-success-50 text-success-600 dark:bg-success-500/15">
                <template x-if="art.kind === 'pdf'"><x-icon name="file-text" :size="20" /></template>
                <template x-if="art.kind !== 'pdf'"><x-icon name="file-image" :size="20" /></template>
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-medium text-heading" x-text="art.name"></p>
                <p class="text-xs text-muted"><span x-text="art.sizeKb.toLocaleString()"></span> KB · <span x-text="$t('art.received')"></span></p>
            </div>
            <button type="button" @click="clear()" class="text-gray-400 transition hover:text-error-500" :aria-label="$t('art.remove')">
                <x-icon name="trash" :size="18" />
            </button>
        </div>
    </template>
    <template x-if="!art">
        <div @dragover.prevent="dragging = true" @dragleave="dragging = false"
            @drop.prevent="dragging = false; if ($event.dataTransfer.files?.[0]) accept($event.dataTransfer.files[0])"
            @click="$refs.input.click()" role="button" tabindex="0"
            @keydown.enter="$refs.input.click()" @keydown.space.prevent="$refs.input.click()"
            class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed px-6 py-10 text-center transition"
            :class="dragging ? 'border-brand-400 bg-brand-50/60 dark:bg-brand-500/10' : 'border-themed hover:border-brand-300'">
            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                <x-icon name="upload-cloud" :size="24" />
            </span>
            <p class="mt-4 text-sm font-medium text-heading" x-text="$t('art.dropTitle')"></p>
            <p class="mt-1 text-xs text-muted" x-text="$t('art.dropHint')"></p>
            <input x-ref="input" type="file" accept="image/*,application/pdf" class="hidden"
                @change="if ($event.target.files?.[0]) accept($event.target.files[0])" />
        </div>
    </template>
</div>

@php
    $theme = $page->theme;
    $defaultButton = $theme?->button_color ?? '#000000';
    $defaultText = $theme?->text_color ?? '#ffffff';
    $hasCustom = (bool) ($link->button_color || $link->text_color || $link->text_style);
@endphp

<div x-data="linkCard(@js([
    'title' => $link->title,
    'buttonColor' => $link->button_color ?: $defaultButton,
    'textColor' => $link->text_color ?: $defaultText,
    'defaultButtonColor' => $defaultButton,
    'defaultTextColor' => $defaultText,
    'hasCustom' => $hasCustom,
]))"
     class="link-edit-card border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
    {{-- معاينة مطوية --}}
    <div x-show="!expanded"
         x-cloak
         @click="expanded = true"
         class="link-edit-card__summary flex items-center gap-3 px-3 py-3 cursor-pointer transition hover:brightness-95"
         :style="{ backgroundColor: previewButtonColor(), color: previewTextColor() }">
        <button type="button"
                @click.stop="expanded = true"
                class="link-edit-card__toggle shrink-0 rounded-lg p-1.5 hover:bg-black/10 transition"
                :aria-label="@js(__('Expand link'))">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div class="flex min-w-0 flex-1 items-center justify-center gap-2.5">
            @if ($link->presetIconKey())
                <x-link-icon :icon="$link->presetIconKey()" size="sm" class="shrink-0" />
            @elseif ($link->hasUploadedIcon())
                <img src="/storage/{{ $link->icon_or_image }}" alt="" class="h-5 w-5 shrink-0 rounded object-cover">
            @endif
            <span x-text="title" class="truncate font-semibold text-sm sm:text-base"></span>
        </div>
    </div>

    {{-- رأس عند التوسيع --}}
    <div x-show="expanded"
         x-cloak
         class="flex items-center gap-2 border-b border-gray-100 bg-gray-50 px-3 py-2">
        <button type="button"
                @click="expanded = false"
                class="link-edit-card__toggle shrink-0 rounded-lg p-1.5 text-gray-500 hover:bg-gray-200 hover:text-gray-700 transition"
                :aria-label="@js(__('Collapse link'))">
            <svg class="h-5 w-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>
        <span x-text="title" class="min-w-0 truncate text-sm font-medium text-gray-700"></span>
    </div>

    <form method="POST"
          action="{{ route('dashboard.pages.links.update', [$page, $link]) }}"
          enctype="multipart/form-data"
          x-show="expanded"
          x-cloak
          @input="syncFromForm($event)"
          class="p-4 space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label :value="__('Title')" />
                <x-text-input name="title" type="text" class="block mt-1 w-full" :value="$link->title" required />
            </div>
            <div>
                <x-input-label :value="__('URL')" />
                <x-text-input name="url" type="url" class="block mt-1 w-full" :value="$link->url" required />
            </div>
            <div class="md:col-span-2">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-sm text-gray-500">{{ __('Current icon') }}:</span>
                    @if ($link->presetIconKey())
                        <x-link-icon :icon="$link->presetIconKey()" size="sm" />
                    @elseif ($link->hasUploadedIcon())
                        <img src="/storage/{{ $link->icon_or_image }}" alt="" class="h-6 w-6 rounded object-cover">
                    @else
                        <span class="text-xs text-gray-400">{{ __('None') }}</span>
                    @endif
                </div>
                @include('dashboard.pages.partials.link-icon-picker', ['selected' => $link->presetIconKey()])
            </div>
            <div class="md:col-span-2">
                @include('dashboard.pages.partials.link-style-fields', ['link' => $link, 'page' => $page])
            </div>
            <div class="flex items-end gap-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_active" value="1" @checked($link->is_active) class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Active') }}</span>
                </label>
                <x-primary-button>{{ __('Update') }}</x-primary-button>
            </div>
        </div>
    </form>

    <form method="POST"
          action="{{ route('dashboard.pages.links.destroy', [$page, $link]) }}"
          x-show="expanded"
          x-cloak
          onsubmit="return confirm(@js(__('Delete this link?')))"
          class="px-4 pb-4">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-sm text-red-600 hover:text-red-800">{{ __('Delete Link') }}</button>
    </form>
</div>

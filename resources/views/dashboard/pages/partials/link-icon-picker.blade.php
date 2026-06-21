@props(['selected' => null, 'inputName' => 'icon_preset'])

@php
    use App\Support\LinkIcons;

    $icons = LinkIcons::all();
    $selectedKey = old($inputName, $selected);
@endphp

<div {{ $attributes->merge(['class' => 'space-y-3 w-full']) }}
     x-data="{ preset: @js($selectedKey) }">
    <div>
        <p class="text-sm font-medium text-gray-700">{{ __('Choose an icon') }}</p>
        <p class="text-xs text-gray-500 mt-0.5">{{ __('Tap an icon or upload your own image below') }}</p>
    </div>

    <input type="hidden" name="{{ $inputName }}" :value="preset || ''">

    <div class="link-icon-grid w-full">
        @foreach ($icons as $key => $meta)
            <button type="button"
                    @click="preset = preset === @js($key) ? null : @js($key)"
                    :class="preset === @js($key) ? 'link-icon-btn is-selected' : 'link-icon-btn'"
                    title="{{ __($meta['label']) }}">
                <x-link-icon :icon="$key" size="sm" />
                <span class="w-full truncate text-center text-[10px] leading-tight text-gray-500">{{ __($meta['label']) }}</span>
            </button>
        @endforeach
    </div>

    <div class="pt-2 border-t border-gray-100">
        <x-input-label :for="$inputName.'_upload'" :value="__('Custom icon (optional)')" />
        <input id="{{ $inputName }}_upload" name="icon_or_image" type="file" accept="image/*"
               @change="if ($event.target.files.length) preset = null"
               class="mt-1 block w-full text-sm text-gray-500 file:me-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100" />
        <p class="text-xs text-gray-500 mt-1">{{ __('Uploading a custom image replaces the selected icon') }}</p>
    </div>
</div>

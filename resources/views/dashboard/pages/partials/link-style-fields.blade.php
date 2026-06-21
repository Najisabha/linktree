@props(['link' => null, 'page' => null])

@php
    use App\Support\PageFonts;

    $colorInputClass = 'h-10 w-full cursor-pointer rounded-lg border border-gray-300 bg-white p-1 shadow-sm';
    $inputClass = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm';
    $hasCustom = (bool) ($link?->button_color || $link?->text_color || $link?->text_style);
    $defaultButton = $page?->theme?->button_color ?? '#000000';
    $defaultText = $page?->theme?->text_color ?? '#ffffff';
@endphp

<div class="rounded-xl border border-gray-100 bg-gray-50/60 p-4 space-y-3"
     x-data="{ customize: @js($hasCustom) }">
    <label class="inline-flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="customize_appearance" value="1" x-model="customize"
               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
        <span class="text-sm font-medium text-gray-700">{{ __('Customize this link appearance') }}</span>
    </label>

    <div x-show="customize" x-cloak class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
        <div>
            <x-input-label for="button_color_{{ $link?->id ?? 'new' }}" :value="__('Button Color')" />
            <input id="button_color_{{ $link?->id ?? 'new' }}" name="button_color" type="color"
                   value="{{ old('button_color', $link?->button_color ?? $defaultButton) }}"
                   class="{{ $colorInputClass }} mt-1" />
        </div>
        <div>
            <x-input-label for="text_color_{{ $link?->id ?? 'new' }}" :value="__('Text Color')" />
            <input id="text_color_{{ $link?->id ?? 'new' }}" name="text_color" type="color"
                   value="{{ old('text_color', $link?->text_color ?? $defaultText) }}"
                   class="{{ $colorInputClass }} mt-1" />
        </div>
        <div>
            <x-input-label for="text_style_{{ $link?->id ?? 'new' }}" :value="__('Font Family')" />
            <select id="text_style_{{ $link?->id ?? 'new' }}" name="text_style" class="{{ $inputClass }}">
                <option value="">{{ __('Page default') }}</option>
                @foreach (PageFonts::all() as $key => $font)
                    <option value="{{ $key }}" @selected(old('text_style', $link?->text_style) === $key)>{{ $font['label'] }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

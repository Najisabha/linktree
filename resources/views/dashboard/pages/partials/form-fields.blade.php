@php
    use App\Support\PageFonts;

    $page = $page ?? null;
    $inputClass = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
    $colorInputClass = 'h-11 w-full cursor-pointer rounded-lg border border-gray-300 bg-white p-1 shadow-sm';

    $gradientDirections = [
        'to-b' => __('Top to bottom'),
        'to-t' => __('Bottom to top'),
        'to-r' => __('Left to right'),
        'to-l' => __('Right to left'),
        'to-br' => __('Diagonal ↘'),
        'to-bl' => __('Diagonal ↙'),
    ];
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <x-input-label for="slug" :value="__('Slug')" />
        <x-text-input id="slug" name="slug" type="text" class="block mt-1 w-full"
                      :value="old('slug', $page?->slug)" required />
        <p class="text-xs text-gray-500 mt-1">{{ __('Your page URL:') }} {{ url('/') }}/<span id="slug-preview">{{ old('slug', $page?->slug ?: 'your-slug') }}</span></p>
        <x-input-error :messages="$errors->get('slug')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="title" :value="__('Title')" />
        <input id="title" name="title" type="text" required x-model="title"
               class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="bio" :value="__('Bio')" />
        <textarea id="bio" name="bio" rows="4" x-model="bio" class="{{ $inputClass }}"></textarea>
        <x-input-error :messages="$errors->get('bio')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="avatar" :value="__('Avatar')" />
        <input id="avatar" name="avatar" type="file" accept="image/*"
               @change="previewFile($event, 'avatarUrl')"
               class="mt-1 block w-full text-sm text-gray-500 file:me-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100" />

        <div class="mt-3 flex flex-wrap items-center gap-3">
            <span class="text-sm font-medium text-gray-700">{{ __('Avatar size') }}</span>
            <div class="size-stepper">
                <button type="button"
                        @click="decrementAvatarSize()"
                        :disabled="avatarSize <= avatarSizeMin"
                        class="size-stepper__btn"
                        aria-label="{{ __('Decrease size') }}">−</button>
                <span class="size-stepper__value" x-text="avatarSize + ' px'"></span>
                <button type="button"
                        @click="incrementAvatarSize()"
                        :disabled="avatarSize >= avatarSizeMax"
                        class="size-stepper__btn"
                        aria-label="{{ __('Increase size') }}">+</button>
            </div>
            <input type="hidden" name="avatar_size" :value="avatarSize">
        </div>

        <template x-if="avatarUrl">
            <img :src="avatarUrl" alt=""
                 class="mt-3 rounded-full object-cover ring-2 ring-indigo-100"
                 :style="{ width: avatarSize + 'px', height: avatarSize + 'px' }">
        </template>
    </div>

    <div class="md:col-span-2 rounded-xl border border-indigo-100 bg-indigo-50/30 p-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="cover_type" :value="__('Cover Type')" />
                <select id="cover_type" name="cover_type" x-model="coverType" class="{{ $inputClass }}">
                    <option value="color">{{ __('Color') }}</option>
                    <option value="gradient">{{ __('Gradient') }}</option>
                    <option value="image">{{ __('Image') }}</option>
                    <option value="video">{{ __('Video') }}</option>
                </select>
                <x-input-error :messages="$errors->get('cover_type')" class="mt-2" />
            </div>

            <div class="flex items-end">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $page?->is_active ?? true)) class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Page is active') }}</span>
                </label>
            </div>
        </div>

        <div x-show="coverType === 'color'" x-cloak class="mt-4 space-y-2">
            <x-input-label for="cover_color" :value="__('Choose cover color')" />
            <input id="cover_color" name="cover_color" type="color" x-model="coverColor" class="{{ $colorInputClass }}">
            <x-input-error :messages="$errors->get('cover_color')" class="mt-2" />
        </div>

        <div x-show="coverType === 'gradient'" x-cloak class="mt-4 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="gradient_color_1" :value="__('First color')" />
                    <input id="gradient_color_1" name="gradient_color_1" type="color" x-model="gradientColor1" class="{{ $colorInputClass }}">
                    <x-input-error :messages="$errors->get('gradient_color_1')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="gradient_color_2" :value="__('Second color')" />
                    <input id="gradient_color_2" name="gradient_color_2" type="color" x-model="gradientColor2" class="{{ $colorInputClass }}">
                    <x-input-error :messages="$errors->get('gradient_color_2')" class="mt-2" />
                </div>
            </div>
            <div>
                <x-input-label for="gradient_direction" :value="__('Gradient direction')" />
                <select id="gradient_direction" name="gradient_direction" x-model="gradientDirection" class="{{ $inputClass }}">
                    @foreach ($gradientDirections as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('gradient_direction')" class="mt-2" />
            </div>
            <div>
                <p class="text-xs font-medium text-gray-500 mb-2">{{ __('Preview') }}</p>
                <div class="h-20 rounded-xl border border-indigo-100 shadow-inner" :style="{ background: gradientPreview() }"></div>
            </div>
        </div>

        <div x-show="coverType === 'image'" x-cloak class="mt-4 space-y-2">
            <x-input-label for="cover_image" :value="__('Cover Image')" />
            <input id="cover_image" name="cover_image" type="file" accept="image/*"
                   @change="previewFile($event, 'coverImageUrl')"
                   class="mt-1 block w-full text-sm text-gray-500 file:me-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100" />
            <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
            @if ($page?->cover_type === 'image' && $page?->cover_value)
                <img src="{{ Storage::url($page->cover_value) }}" alt="" class="mt-2 h-28 w-full max-w-md rounded-xl object-cover ring-2 ring-indigo-100">
            @endif
        </div>

        <div x-show="coverType === 'video'" x-cloak class="mt-4 space-y-2">
            <x-input-label for="cover_video" :value="__('Cover Video')" />
            <input id="cover_video" name="cover_video" type="file" accept="video/mp4,video/webm,video/quicktime"
                   @change="previewFile($event, 'coverVideoUrl')"
                   class="mt-1 block w-full text-sm text-gray-500 file:me-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100" />
            <p class="text-xs text-gray-500">{{ __('Supported formats: MP4, WebM, MOV — max 50MB') }}</p>
            <x-input-error :messages="$errors->get('cover_video')" class="mt-2" />
            @if ($page?->cover_type === 'video' && $page?->cover_value)
                <video src="{{ Storage::url($page->cover_value) }}" class="mt-2 h-28 w-full max-w-md rounded-xl object-cover ring-2 ring-indigo-100" muted playsinline controls></video>
            @endif
        </div>
    </div>
</div>

<h3 class="text-lg font-medium text-gray-900 pt-4 border-t">{{ __('Theme') }}</h3>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <x-input-label for="background_color" :value="__('Background Color')" />
        <input id="background_color" name="background_color" type="color" x-model="backgroundColor" class="{{ $colorInputClass }} mt-1" />
    </div>
    <div>
        <x-input-label for="text_color" :value="__('Text Color')" />
        <input id="text_color" name="text_color" type="color" x-model="textColor" class="{{ $colorInputClass }} mt-1" />
    </div>
    <div>
        <x-input-label for="text_size" :value="__('Text Size')" />
        <input id="text_size" name="text_size" type="number" min="12" max="32" x-model.number="textSize"
               class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
    </div>
    <div>
        <x-input-label for="text_style" :value="__('Font Family')" />
        <select id="text_style" name="text_style" x-model="textStyle" class="{{ $inputClass }}">
            @foreach (PageFonts::all() as $key => $font)
                <option value="{{ $key }}" @selected(old('text_style', $page?->theme?->text_style ?? 'cairo') === $key)>{{ $font['label'] }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-end">
        <label class="inline-flex items-center">
            <input type="checkbox" name="text_bold" value="1" x-model="textBold" @checked(old('text_bold', $page?->theme?->text_bold ?? false)) class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
            <span class="ms-2 text-sm text-gray-600">{{ __('Bold text') }}</span>
        </label>
    </div>
</div>

@once
    @push('scripts')
        <script>
            document.getElementById('slug')?.addEventListener('input', (e) => {
                const preview = document.getElementById('slug-preview');
                if (preview) preview.textContent = e.target.value || 'your-slug';
            });
        </script>
    @endpush
@endonce

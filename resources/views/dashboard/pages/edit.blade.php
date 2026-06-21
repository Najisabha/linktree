@php
    $inputClass = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
    $colorInputClass = 'h-11 w-full max-w-xs cursor-pointer rounded-lg border border-gray-300 bg-white p-1 shadow-sm';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Page') }} — {{ $page->title }}
            </h2>
            <a href="{{ route('page.show', $page->slug) }}" target="_blank"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                {{ __('Preview Page') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('status') }}
                </div>
            @endif

            <div x-data="pageEditor(@js($editorConfig))" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <form id="page-edit-form" method="POST" action="{{ route('dashboard.pages.update', $page) }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            @method('PUT')
                            @include('dashboard.pages.partials.form-fields', ['page' => $page])
                            <x-primary-button>{{ __('Save Changes') }}</x-primary-button>
                        </form>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Links') }}</h3>

                        <div class="mb-6 rounded-xl border border-indigo-100 bg-indigo-50/40 p-4">
                            <x-input-label for="button_color" :value="__('Button Color')" />
                            <input id="button_color" form="page-edit-form" name="button_color" type="color"
                                   x-model="buttonColor" class="{{ $colorInputClass }} mt-1" />
                            <p class="text-xs text-gray-500 mt-1">{{ __('Default style for links without custom appearance') }}</p>
                        </div>

                        <form method="POST" action="{{ route('dashboard.pages.links.store', $page) }}" enctype="multipart/form-data" class="space-y-4 mb-8 border-b pb-8">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="link_title" :value="__('Title')" />
                                    <x-text-input id="link_title" name="title" type="text" class="block mt-1 w-full" required />
                                </div>
                                <div>
                                    <x-input-label for="link_url" :value="__('URL')" />
                                    <x-text-input id="link_url" name="url" type="url" class="block mt-1 w-full" required placeholder="https://..." />
                                </div>
                                <div class="md:col-span-2">
                                    @include('dashboard.pages.partials.link-icon-picker')
                                </div>
                                <div class="md:col-span-2">
                                    @include('dashboard.pages.partials.link-style-fields', ['page' => $page])
                                </div>
                                <div class="flex items-end">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        <span class="ms-2 text-sm text-gray-600">{{ __('Active') }}</span>
                                    </label>
                                </div>
                            </div>
                            <x-primary-button>{{ __('Add Link') }}</x-primary-button>
                        </form>

                        @if ($page->links->isEmpty())
                            <p class="text-gray-500">{{ __('No links yet.') }}</p>
                        @else
                            <div class="space-y-3">
                                @foreach ($page->links as $link)
                                    @include('dashboard.pages.partials.link-edit-card', ['link' => $link, 'page' => $page])
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-1">
                    @include('dashboard.pages.partials.page-live-preview')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

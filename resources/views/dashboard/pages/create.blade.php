@php
    $inputClass = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
    $colorInputClass = 'h-11 w-full max-w-xs cursor-pointer rounded-lg border border-gray-300 bg-white p-1 shadow-sm';
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Page') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div x-data="pageEditor(@js($editorConfig))" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <form id="page-create-form" method="POST" action="{{ route('dashboard.pages.store') }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            @include('dashboard.pages.partials.form-fields')

                            <div class="rounded-xl border border-indigo-100 bg-indigo-50/40 p-4">
                                <x-input-label for="button_color" :value="__('Button Color')" />
                                <input id="button_color" name="button_color" type="color" x-model="buttonColor" class="{{ $colorInputClass }} mt-1" />
                                <p class="text-xs text-gray-500 mt-1">{{ __('Applies to all link buttons on your page') }}</p>
                            </div>

                            <x-primary-button>{{ __('Create Page') }}</x-primary-button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    @include('dashboard.pages.partials.page-live-preview')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

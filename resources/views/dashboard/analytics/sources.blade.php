<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Traffic Sources') }} — {{ $page->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-800 mb-4 inline-block">&larr; {{ __('Back to Dashboard') }}</a>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($items->isEmpty())
                        <p class="text-gray-500">{{ __('No traffic data yet.') }}</p>
                    @else
                        <ul class="divide-y divide-gray-200">
                            @foreach ($items as $item)
                                <li class="py-3 flex justify-between">
                                    <span>{{ $item['label'] }}</span>
                                    <span class="font-semibold">{{ $item['total'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

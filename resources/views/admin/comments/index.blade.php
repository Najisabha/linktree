<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('User Comments') }}</h2>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-800">{{ __('Admin Home') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('status') }}</div>
            @endif

            @forelse ($comments as $comment)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between mb-2">
                        <p class="font-semibold">{{ $comment->user->name }}</p>
                        <span class="text-sm text-gray-500">{{ $comment->created_at->format('Y-m-d H:i') }}</span>
                    </div>
                    <p class="text-gray-700 mb-2">{{ $comment->comment }}</p>
                    <p class="text-xs text-gray-500">
                        {{ $comment->is_from_admin ? __('From Admin') : __('From User') }}
                        @if ($comment->admin) — {{ $comment->admin->name }} @endif
                    </p>

                    @if (! $comment->is_from_admin)
                        <form method="POST" action="{{ route('admin.comments.store', $comment->user) }}" class="mt-4 space-y-2 border-t pt-4">
                            @csrf
                            <x-input-label :value="__('Reply as Admin')" />
                            <textarea name="comment" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required></textarea>
                            <x-primary-button>{{ __('Send Reply') }}</x-primary-button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-500">{{ __('No comments yet.') }}</div>
            @endforelse

            <div>{{ $comments->links() }}</div>
        </div>
    </div>
</x-app-layout>

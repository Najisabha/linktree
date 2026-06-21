<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('User Requests') }}</h2>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-800">{{ __('Admin Home') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('status') }}</div>
            @endif

            @forelse ($requests as $userRequest)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-semibold">{{ $userRequest->subject }}</p>
                            <p class="text-sm text-gray-500">{{ $userRequest->user->name }} — {{ $userRequest->created_at->format('Y-m-d H:i') }}</p>
                        </div>
                        <span class="text-sm px-2 py-1 rounded bg-gray-100">{{ ucfirst($userRequest->status) }}</span>
                    </div>
                    <p class="text-gray-700 mb-4">{{ $userRequest->message }}</p>
                    <form method="POST" action="{{ route('admin.requests.update', $userRequest) }}" class="flex gap-2 items-center">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="border-gray-300 rounded-md text-sm">
                            <option value="pending" @selected($userRequest->status === 'pending')>{{ __('Pending') }}</option>
                            <option value="approved" @selected($userRequest->status === 'approved')>{{ __('Approved') }}</option>
                            <option value="rejected" @selected($userRequest->status === 'rejected')>{{ __('Rejected') }}</option>
                        </select>
                        <x-primary-button>{{ __('Update') }}</x-primary-button>
                    </form>
                </div>
            @empty
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-500">{{ __('No requests yet.') }}</div>
            @endforelse

            <div>{{ $requests->links() }}</div>
        </div>
    </div>
</x-app-layout>

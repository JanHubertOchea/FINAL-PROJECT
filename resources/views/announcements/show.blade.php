<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Announcement') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $announcement->title }}</h1>
                            <p class="text-sm text-gray-500 mt-2">
                                Posted by {{ $announcement->postedBy->name }} on {{ $announcement->created_at->format('F d, Y h:i A') }}
                            </p>
                        </div>
                        @if(auth()->user()->isAdmin())
                            <div class="flex space-x-2">
                                <a href="{{ route('announcements.edit', $announcement) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded text-sm">
                                    {{ __('Edit') }}
                                </a>
                                <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                                        {{ __('Delete') }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                    
                    <div class="prose max-w-none">
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $announcement->content }}</p>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('announcements.index') }}" class="text-indigo-600 hover:text-indigo-900">
                            ← Back to Announcements
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


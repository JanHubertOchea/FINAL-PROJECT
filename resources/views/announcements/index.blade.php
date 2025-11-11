<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Announcements') }}
            </h2>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('announcements.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    {{ __('New Announcement') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if($announcements->count() > 0)
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($announcements as $announcement)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $announcement->title }}</h3>
                                    @if(auth()->user()->isAdmin())
                                        <div class="flex space-x-2">
                                            <a href="{{ route('announcements.edit', $announcement) }}" class="text-yellow-600 hover:text-yellow-900 text-sm">Edit</a>
                                            <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-600 mb-4">{{ Str::limit($announcement->content, 150) }}</p>
                                <div class="flex justify-between items-center text-xs text-gray-500">
                                    <span>Posted by: {{ $announcement->postedBy->name }}</span>
                                    <span>{{ $announcement->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="mt-4">
                                    <a href="{{ route('announcements.show', $announcement) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Read more →</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6">
                    {{ $announcements->links() }}
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 text-center">
                        <p class="text-gray-500">No announcements found.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>


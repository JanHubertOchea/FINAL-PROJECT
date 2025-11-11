<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Assistance Request Details') }}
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
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Request Information</h3>
                            <dl class="space-y-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Request ID</dt>
                                    <dd class="mt-1 text-sm text-gray-900">#{{ $assistanceRequest->id }}</dd>
                                </div>
                                @if(auth()->user()->isAdmin())
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Resident</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $assistanceRequest->user->name }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $assistanceRequest->user->email }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Contact Number</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $assistanceRequest->user->contact_number ?? 'N/A' }}</dd>
                                    </div>
                                @endif
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Category</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $assistanceRequest->category }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                                    <dd class="mt-1">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($assistanceRequest->status === 'Pending') bg-yellow-100 text-yellow-800
                                            @elseif($assistanceRequest->status === 'In Progress') bg-blue-100 text-blue-800
                                            @elseif($assistanceRequest->status === 'Completed') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ $assistanceRequest->status }}
                                        </span>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Submitted On</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $assistanceRequest->created_at->format('F d, Y h:i A') }}</dd>
                                </div>
                            </dl>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Description</h3>
                            <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ $assistanceRequest->description }}</p>
                            
                            @if($assistanceRequest->admin_remarks)
                                <div class="mt-6">
                                    <h3 class="text-lg font-semibold mb-4">Admin Remarks</h3>
                                    <p class="text-sm text-gray-900 whitespace-pre-wrap bg-gray-50 p-4 rounded">{{ $assistanceRequest->admin_remarks }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end space-x-4">
                        <a href="{{ route('assistance-requests.index') }}" class="text-gray-600 hover:text-gray-900">
                            {{ __('Back to List') }}
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('assistance-requests.edit', $assistanceRequest) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                                {{ __('Update Status') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


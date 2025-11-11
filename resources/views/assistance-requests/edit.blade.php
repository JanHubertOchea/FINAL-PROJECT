<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update Assistance Request') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold">Request #{{ $assistanceRequest->id }}</h3>
                        <p class="text-sm text-gray-600 mt-1">Category: {{ $assistanceRequest->category }}</p>
                        <p class="text-sm text-gray-600">Resident: {{ $assistanceRequest->user->name }}</p>
                    </div>

                    <form method="POST" action="{{ route('assistance-requests.update', $assistanceRequest) }}">
                        @csrf
                        @method('PUT')

                        <!-- Status -->
                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="Pending" {{ $assistanceRequest->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="In Progress" {{ $assistanceRequest->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ $assistanceRequest->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Rejected" {{ $assistanceRequest->status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <!-- Admin Remarks -->
                        <div class="mt-4">
                            <x-input-label for="admin_remarks" :value="__('Admin Remarks / Feedback')" />
                            <textarea id="admin_remarks" name="admin_remarks" rows="6" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('admin_remarks', $assistanceRequest->admin_remarks) }}</textarea>
                            <x-input-error :messages="$errors->get('admin_remarks')" class="mt-2" />
                            <p class="mt-1 text-sm text-gray-500">Add any feedback or action taken regarding this request.</p>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('assistance-requests.show', $assistanceRequest) }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('Update Request') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


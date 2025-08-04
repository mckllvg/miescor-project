<x-filament-panels::page>
    <div class="container mx-auto px-4">
        <div class="space-y-6">
            <!-- Request Details Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Request Details</h2>
                <div class="mb-4">
                    <span class="text-sm font-bold text-gray-700">Reference Number:</span>
                    <span class="text-sm text-gray-900">{{ $this->record->reference_number }}</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Employee Name</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $this->record->user->name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $this->record->email }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Personnel Number</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $this->record->personnel_no }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Company</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $this->record->company }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Position</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $this->record->position->position ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">SAP Roles</label>
                        <div class="mt-1 flex flex-wrap gap-2">
                            @forelse ($this->sapRoles as $role)
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-200 text-gray-800 text-sm">
                                    {{ $role }}
                                </span>
                            @empty
                                <p class="text-sm text-gray-500">No roles assigned</p>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cost Center</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $this->record->costcenter_id ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">WBS</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $this->record->wbs_id ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <!-- Approval Form -->

            <div class="space-y-4">
                @if(session()->has('rejection_mode'))
                    <form wire:submit.prevent="reject" class="space-y-4">
                        <div>
                            <label for="approval_notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Rejection Reason <span class="text-red-500">*</span>
                            </label>
                            <input 
                                wire:model="data.approval_notes" 
                                id="approval_notes" 
                                type="text"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Please provide your rejection reason..."
                            />
                            @error('data.approval_notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex justify-end space-x-3 pt-4">
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                Confirm Reject
                            </button>
                            <button type="button" wire:click="cancelReject" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Cancel
                            </button>
                        </div>
                    </form>
                @else
                    <div class="flex justify-end space-x-3 pt-4">
                        <a href="{{ route('filament.admin.resources.requests.index') }}" 
                           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Cancel
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-filament-panels::page>

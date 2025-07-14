<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Request Details Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Request Details</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Employee Name</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $this->record->name }}</p>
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
                    <label class="block text-sm font-medium text-gray-700">Position</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $this->record->position->position ?? 'N/A' }}</p>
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
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Approval Decision</h2>
            
            <form wire:submit="approve" class="space-y-4">
                <div>
                    <label for="decision" class="block text-sm font-medium text-gray-700 mb-2">Decision</label>
                    <select wire:model="data.decision" id="decision" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select a decision...</option>
                        <option value="approve">Approve</option>
                        <option value="reject">Reject</option>
                    </select>
                    @error('data.decision') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="approval_notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Notes
                        @if($this->data['decision'] === 'reject')
                            <span class="text-red-500">*</span>
                        @endif
                    </label>
                    <textarea 
                        wire:model="data.approval_notes" 
                        id="approval_notes" 
                        rows="4" 
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Please provide your approval notes or rejection reason..."
                    ></textarea>
                    @error('data.approval_notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('filament.admin.resources.requests.index') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </a>
                    
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Submit Decision
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-filament-panels::page> 
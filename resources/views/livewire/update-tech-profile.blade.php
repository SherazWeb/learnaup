<div class="fixed inset-0 flex items-center justify-center z-50 bg-gray-600 bg-opacity-50" x-show="open" @click.away="open = false">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Update Technical Profile</h2>
        
        <form wire:submit.prevent="updateTechProfile">
            <div class="mb-4">
                <label for="field_of_interest" class="block text-sm font-medium text-gray-700">Field of Interest</label>
                <input type="text" wire:model="field_of_interest" id="field_of_interest" class="mt-1 block w-full p-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="skills" class="block text-sm font-medium text-gray-700">Skills</label>
                <textarea wire:model="skills" id="skills" rows="3" class="mt-1 block w-full p-2 border border-gray-300 rounded-lg"></textarea>
            </div>

            <div class="mb-4">
                <label for="experience" class="block text-sm font-medium text-gray-700">Experience</label>
                <textarea wire:model="experience" id="experience" rows="3" class="mt-1 block w-full p-2 border border-gray-300 rounded-lg"></textarea>
            </div>

            <div class="mb-4">
                <label for="links" class="block text-sm font-medium text-gray-700">Relevant Links</label>
                <input type="url" wire:model="links" id="links" class="mt-1 block w-full p-2 border border-gray-300 rounded-lg">
            </div>

            <div class="flex justify-end space-x-2">
                <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded-lg" x-on:click="open = false">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg">Update</button>
            </div>
        </form>
    </div>
</div>

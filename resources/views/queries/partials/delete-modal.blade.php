<div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-xl max-w-md mx-auto">
        <h3 class="text-lg font-semibold mb-4">Confirm Delete</h3>
        <p class="mb-6">Are you sure you want to delete this query? This action cannot be undone.</p>
        <div class="flex justify-end gap-3">
            <button wire:click="cancelDelete" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400 transition">Cancel</button>
            <button wire:click="deleteQuery({{ $queryId }})" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition" wire:loading.attr="disabled">Delete</button>
        </div>
    </div>
</div>

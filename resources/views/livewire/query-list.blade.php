<div class="container mx-auto px-4 py-6 bg-white rounded-lg shadow-md" 
     x-data="{ showForm: false }">
    
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Student Queries</h2>

        @auth
            <button 
                @click="showForm = !showForm"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-md shadow-sm transition">
                <span x-show="!showForm">+ Ask a Question</span>
                <span x-show="showForm">✖ Cancel</span>
            </button>
        @endauth
    </div>

    {{-- Ask Form (hidden until button is clicked) --}}
    @auth
        <div x-show="showForm" x-transition class="mb-6">
            @include('queries.partials.form')
        </div>
    @endauth

    {{-- Filters --}}
    @include('queries.partials.filters')

    {{-- Queries List --}}
    @include('queries.partials.list')
</div>

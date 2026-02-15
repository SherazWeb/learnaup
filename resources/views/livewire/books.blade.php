<div class="p-6">
    <!-- Header Section -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-3">Recommended Books</h1>
        <p class="text-gray-600 text-lg">Curated reading list for your academic and personal growth</p>
    </div>

    <!-- Search and Filter Bar -->
    <div class="flex flex-col md:flex-row gap-4 mb-8">
        <div class="flex-1">
            <div class="relative">
                <input type="text" wire:model.live="search" placeholder="Search books by title, author, or category..." 
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <svg class="absolute left-3 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
        <select wire:model.live="category" class="px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">All Categories</option>
            <option value="academic">Academic</option>
            <option value="programming">Programming</option>
            <option value="personal-growth">Personal Growth</option>
            <option value="fiction">Fiction</option>
            <option value="business">Business</option>
        </select>
    </div>

    <!-- Books Grid -->
    <div class="grid grid-cols-1 md:grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        @foreach($books as $book)
        <div class="rounded-2xl shadow-lg bg-cover bg-center hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 group transform hover:-translate-y-1">
            <!-- Book Cover -->
            <div style="background-image: src('{{ asset('books/atomic habits.jfif') }}'); " class="relative h-48 overflow-hidden border-2 border-red-700 bg-gradient-to-br from-blue-50 to-indigo-100">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        {{-- <img src="{{ asset('books/atomic habits.jfif') }}" class="w-16 h-20 bg-white shadow-lg rounded transform group-hover:scale-110 transition-transform duration-300 mx-auto mb-2"> --}}
                        <span class="text-xs text-gray-500 font-medium">BOOK COVER</span>
                    </div>
                </div>
                <!-- Category Badge -->
                <div class="absolute top-4 left-4">
                    <span class="px-2 py-1 bg-white/90 backdrop-blur-sm rounded text-xs font-semibold text-gray-700">
                        {{ $book['category'] }}
                    </span>
                </div>
                <!-- Rating -->
                {{-- <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm rounded-full px-2 py-1">
                    <div class="flex items-center space-x-1">
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        <span class="text-xs font-bold text-gray-700">{{ $book['rating'] }}</span>
                    </div>
                </div> --}}
            </div>

            <!-- Book Content -->
            <div class="p-6">
                <h3 class="font-bold text-xl text-gray-800 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                    {{ $book['title'] }}
                </h3>
                <p class="text-gray-600 text-sm mb-3">by {{ $book['author'] }}</p>
                
                <!-- Key Takeaways -->
                <div class="mb-4">
                    <p class="text-sm font-semibold text-gray-700 mb-2">Key Takeaways:</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        @foreach($book['key_takeaways'] as $takeaway)
                        <li class="flex items-start space-x-2">
                            <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>{{ $takeaway }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Difficulty & Pages -->
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <div class="flex items-center space-x-1">
                        <span class="font-medium">Difficulty:</span>
                        <div class="flex space-x-0.5">
                            @for($i = 1; $i <= 3; $i++)
                            <div class="w-2 h-2 rounded-full {{ $i <= $book['difficulty'] ? 'bg-blue-500' : 'bg-gray-300' }}"></div>
                            @endfor
                        </div>
                    </div>
                    <span>{{ $book['pages'] }} pages</span>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-3">
                    <button wire:click="markAsRead({{ $book['id'] }})" 
                        class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors duration-200 font-semibold text-sm">
                        Mark as Read
                    </button>
                    <button wire:click="addToWishlist({{ $book['id'] }})" 
                        class="p-2 border border-gray-300 text-gray-600 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Reading Progress -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 mb-8 border border-blue-100">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Your Reading Progress</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">{{ $readBooks }}</div>
                <p class="text-gray-600 text-sm">Books Completed</p>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-green-600 mb-2">{{ $wishlistCount }}</div>
                <p class="text-gray-600 text-sm">In Wishlist</p>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-purple-600 mb-2">{{ $readingGoal }}%</div>
                <p class="text-gray-600 text-sm">Yearly Goal</p>
            </div>
        </div>
    </div>

    <!-- Reading Tips -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Reading Tips for Students</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Set Daily Reading Time</p>
                    <p class="text-sm text-gray-600">Even 15 minutes daily can build a strong reading habit</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Take Notes</p>
                    <p class="text-sm text-gray-600">Jot down key concepts and ideas for better retention</p>
                </div>
            </div>
        </div>
    </div>
    <style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
</div>
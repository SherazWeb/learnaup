<x-layouts.app>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
        <div class="container mx-auto px-4 max-w-4xl">
            <!-- User Profile Header -->
            <div class="bg-white rounded-2xl shadow-xl p-3 mb-2 border border-gray-100">
                <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-6">
                    <!-- Profile Picture -->
                    <div class="relative">
                        <img src="{{ $user->profile_photo_url }}" alt="Profile Picture"
                            class="w-28 h-28 rounded-full object-cover border-4 border-white shadow-lg">
                        <div class="absolute -bottom-2 -right-2 bg-blue-500 rounded-full p-2 shadow-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="text-center md:text-left flex-1">
                        <!-- Username -->
                        <h1 class="text-3xl font-bold text-gray-800 mb-3">{{ $user->name }}</h1>

                        <!-- Points & Leaderboard -->
                        <div class="flex flex-wrap gap-2 items-center justify-center md:justify-start mb-3">
                            <!-- Points Badge -->
                            <div
                                class="inline-flex items-center px-3 py-1.5 rounded-full bg-yellow-100 text-yellow-800 text-sm font-medium border border-yellow-200">
                                <svg class="w-4 h-4 mr-1.5 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M10 15l-3.09 1.64.59-3.45-2.5-2.44 3.46-.5L10 7l1.54 3.25 3.46.5-2.5 2.44.59 3.45L10 15z" />
                                </svg>
                                {{ $user->points ?? 0 }} pts
                            </div>

                            <!-- Leaderboard Badge -->
                            <div
                                class="inline-flex items-center px-3 py-1.5 rounded-full bg-purple-100 text-purple-800 text-sm font-medium border border-purple-200">
                                <svg class="w-4 h-4 mr-1.5 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v8m4-4H8" />
                                </svg>
                                #{{ $leaderboardRank ?? '—' }} on Leaderboard
                            </div>
                        </div>

                        <!-- Badge for field of interest -->
                        @if ($techProfile && $techProfile->field_of_interest)
                            <div
                                class="inline-flex items-center px-3 py-1.5 rounded-full bg-blue-100 text-blue-800 text-sm font-medium border border-blue-200 mb-3">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                    </path>
                                </svg>
                                {{ ucfirst(str_replace('_', ' ', $techProfile->field_of_interest)) }}
                            </div>
                        @endif

                        @if (auth()->id() == $user->id)
                            <p class="text-gray-600 flex items-center justify-center md:justify-start mt-2">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                                {{ $user->email }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Technical Profile Details -->
            @if ($techProfile)
                <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4 mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-blue-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            </svg>
                            Technical Profile
                        </h2>

                        @if (auth()->id() == $techProfile->user->id)
                            <div class="flex flex-col sm:flex-row gap-3">
                                <!-- Share on WhatsApp -->
                                <a href="https://api.whatsapp.com/send?text={{ urlencode('Check out my technical profile on EduPlatform: ' . request()->fullUrl()) }}"
                                    target="_blank"
                                    class="inline-flex items-center justify-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-all duration-200 shadow-md hover:shadow-lg">
                                    <svg class="w-5 h-5 mr-2 fill-white" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512">
                                        <path
                                            d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" />
                                    </svg>
                                    Share Profile
                                </a>

                                <!-- Update Button -->
                                <a href="{{ route('techProfile.edit', $techProfile->id) }}"
                                    class="inline-flex items-center justify-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-all duration-200 shadow-md hover:shadow-lg">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                    Update Profile
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Academic Information -->
                        <div class="space-y-4">
                            <!-- Semester -->
                            <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
                                <div class="flex items-center mb-2">
                                    <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 14v6l9-5m-9 5l-9-5"></path>
                                    </svg>
                                    <h3 class="text-lg font-semibold text-gray-700">Current Semester</h3>
                                </div>
                                <p class="text-gray-600 ml-7">{{ $techProfile->semester }}</p>
                            </div>

                            <!-- Skills -->
                            <div class="bg-green-50 rounded-xl p-4 border border-green-100">
                                <div class="flex items-center mb-2">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                        </path>
                                    </svg>
                                    <h3 class="text-lg font-semibold text-gray-700">Skills & Expertise</h3>
                                </div>
                                <p class="text-gray-600 ml-7">{{ $techProfile->skills ?? 'No skills added yet' }}</p>
                            </div>
                        </div>

                        <!-- Professional Information -->
                        <div class="space-y-4">
                            <!-- Experience -->
                            <div class="bg-purple-50 rounded-xl p-4 border border-purple-100">
                                <div class="flex items-center mb-2">
                                    <svg class="w-5 h-5 text-purple-500 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <h3 class="text-lg font-semibold text-gray-700">Experience</h3>
                                </div>
                                <p class="text-gray-600 ml-7">
                                    {{ $techProfile->experience ?? 'No experience added yet' }}</p>
                            </div>

                            <!-- Links -->
                            <div class="bg-orange-50 rounded-xl p-4 border border-orange-100">
                                <div class="flex items-center mb-2">
                                    <svg class="w-5 h-5 text-orange-500 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                                        </path>
                                    </svg>
                                    <h3 class="text-lg font-semibold text-gray-700">Portfolio & Links</h3>
                                </div>
                                <p class="text-gray-600 ml-7">
                                    @if ($techProfile->links)
                                        <a href="{{ $techProfile->links }}" target="_blank"
                                            class="text-blue-500 hover:text-blue-600 hover:underline transition-colors duration-200 break-all">
                                            {{ $techProfile->links }}
                                        </a>
                                    @else
                                        No links provided
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-2xl shadow-xl p-8 text-center border border-gray-100">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                        </path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No Technical Profile Found</h3>
                    <p class="text-gray-600 mb-6">Set up your technical profile to showcase your skills and connect
                        with peers.</p>
                    @if (auth()->id() == $user->id)
                        <a href="{{ route('techProfile.create') }}"
                            class="inline-flex items-center px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-all duration-200 shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Create Technical Profile
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>

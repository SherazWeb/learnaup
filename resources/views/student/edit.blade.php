<x-layouts.app>
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Update Your Technical Profile</h2>
        <form method="POST" action="{{ route('techProfile.update', $techProfile->id) }}" class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
            @csrf
            @method('PUT')

            <!-- Field of Interest -->
            <div class="mb-6">
                <label for="field_of_interest" class="block text-sm font-medium text-gray-700">Field of Interest</label>
                <select id="field_of_interest" name="field_of_interest" required
                    class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 ease-in-out hover:bg-gray-100">
                    <option value="software_engineering" {{ $techProfile->field_of_interest == 'software_engineering' ? 'selected' : '' }}>Software Engineering</option>
                    <option value="web_development" {{ $techProfile->field_of_interest == 'web_development' ? 'selected' : '' }}>Web Development</option>
                    <option value="app_development" {{ $techProfile->field_of_interest == 'app_development' ? 'selected' : '' }}>Application Development</option>
                    <option value="devops_cloud_computing" {{ $techProfile->field_of_interest == 'devops_cloud_computing' ? 'selected' : '' }}>DevOps/Cloud Computing</option>
                    <option value="machine_learning" {{ $techProfile->field_of_interest == 'machine_learning' ? 'selected' : '' }}>Artificial Intelligence</option>
                    <option value="data_science" {{ $techProfile->field_of_interest == 'data_science' ? 'selected' : '' }}>Data Science</option>
                    <option value="project_management" {{ $techProfile->field_of_interest == 'project_management' ? 'selected' : '' }}>Project Management</option>
                </select>
            </div>

            <!-- Skills -->
            <div class="mb-4">
                <label for="skills" class="block text-sm font-medium text-gray-700">Skills 
                    <span class="text-gray-500 text-xs">(optional)</span>
                </label>
                <input type="text"
                    class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 ease-in-out hover:bg-gray-100"
                    id="skills" name="skills" maxlength="255" value="{{ old('skills', $techProfile->skills) }}" placeholder="Skills (e.g. JavaScript, Python, Management, Communication)">
            </div>

            <!-- Experience -->
            <div class="mb-4">
                <label for="experience" class="block text-sm font-medium text-gray-700">Experience 
                    <span class="text-gray-500 text-xs">(optional)</span>
                </label>
                <textarea
                    class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 ease-in-out hover:bg-gray-100"
                    id="experience" maxlength="500" name="experience" placeholder="Describe your experience in technical fields">{{ old('experience', $techProfile->experience) }}</textarea>
            </div>

            <!-- Links -->
            <div class="mb-6">
                <label for="links" class="block text-sm font-medium text-gray-700">Relevant Links 
                    <span class="text-gray-500 text-xs">(optional)</span>
                </label>
                <input type="url"
                    class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 ease-in-out hover:bg-gray-100"
                    id="links" name="links" value="{{ old('links', $techProfile->links) }}" placeholder="LinkedIn, GitHub, etc. (e.g., http:// or https://yourlink.com)">
            </div>

            <button type="submit"
                class="w-full py-2 px-4 bg-blue-500 text-white rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300 ease-in-out">
                Update Profile
            </button>
        </form>
    </div>
</x-layouts.app>

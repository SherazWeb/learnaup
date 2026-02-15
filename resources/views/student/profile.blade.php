<x-layouts.app>
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl font-semibold mb-6" style="color: #F59E0B;">You Need To Set up your Tech Profile !</h2>

        <form method="POST" class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
            @csrf

            <!-- Field of Interest -->
            <div class="mb-6">
                <label for="field_of_interest" class="block text-sm font-medium text-gray-700">Field of Interest</label>
                <select id="field_of_interest" name="field_of_interest" required
                    class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 ease-in-out hover:bg-gray-100">
                    <option value="software_engineering">Software Engineering</option>
                    <option value="web_development">Web Development</option>
                    <option value="app_development">Application Development</option>
                    <option value="devops_cloud_computing">Computer Science</option>
                    <option value="machine_learning">Artificial Intelligence</option>
                    <option value="data_science">Data Science</option>
                    <option value="project_management">Project Management</option>
                </select>
            </div>

            {{-- semester --}}
            <div class="mb-4">
                <label for="semester" class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
                <input type="number"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 ease-in-out hover:bg-gray-100"
                    id="semester" name="semester" min="1" max="10" placeholder="Enter 1-10"
                    oninput="validateSemester(this)">
                <p id="error-message" class="text-red-500 text-xs mt-1 hidden">Please enter a number between 1 and 10
                </p>
            </div>

            <!-- Skills -->
            <div class="mb-4">
                <label for="skills" class="block text-sm font-medium text-gray-700">Skills
                    <span class="text-gray-500 text-xs">(optional)</span>
                </label>
                <input type="text"
                    class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 ease-in-out hover:bg-gray-100"
                    id="skills" name="skills" maxlength="255"
                    placeholder="Skills (e.g. JavaScript, Python, Management, Communication)">
            </div>

            <!-- Experience -->
            <div class="mb-4">
                <label for="experience" class="block text-sm font-medium text-gray-700">Experience
                    <span class="text-gray-500 text-xs">(optional)</span>
                </label>
                <textarea
                    class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 ease-in-out hover:bg-gray-100"
                    id="experience" maxlength="500" name="experience" placeholder="Describe your experience in technical fields"></textarea>
            </div>

            <!-- General Links -->
            <div class="mb-6">
                <label for="links" class="block text-sm font-medium text-gray-700">Relevant Links
                    <span class="text-gray-500 text-xs">(optional)</span>
                </label>
                <input type="url"
                    class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 ease-in-out hover:bg-gray-100"
                    id="links" name="links"
                    placeholder="LinkedIn, GitHub, etc. (e.g., http:// or https://yourlink.com)">
            </div>

            <button type="submit"
                class="w-full py-2 px-4 bg-blue-500 text-white rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300 ease-in-out">
                Save Profile
            </button>
        </form>
    </div>

    <script>
        function validateSemester(input) {
            const errorElement = document.getElementById('error-message');
            const value = parseInt(input.value);
            
            if (isNaN(value) || value < 1 || value > 10) {
                errorElement.classList.remove('hidden');
                input.classList.add('border-red-500');
                input.classList.remove('border-gray-300');
            } else {
                errorElement.classList.add('hidden');
                input.classList.remove('border-red-500');
                input.classList.add('border-gray-300');
            }
        }
    </script>
</x-layouts.app>

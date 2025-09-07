<div x-show="forms.directorate" x-transition class="fade-in">
    <h2 id="directorate-heading">
        <button type="button" class="flex items-center rounded-lg justify-between w-full p-5 font-medium text-left
        text-gray-500
         border mb-1 border-gray-200 focus:ring-4 focus:ring-blue-200 hover:bg-blue-100"
                data-accordion-target="#directorate-content" aria-expanded="false" aria-controls="directorate-content">
                        <span class="flex items-center">
                            <i class="fas fa-building text-green-500 mr-2"></i>
                            <span>Directorates</span>
                        </span>
            <svg data-accordion-icon class="w-6 h-6 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
        </button>
    </h2>
    <div id="directorate-content" class="hidden" aria-labelledby="directorate-heading">
        <div class="form-placeholder">
            <div class="overflow-hidden">
                <div  class=" mt-0.5">
                    <div class="p-5 mt-1.5 border  border-gray-200 space-y-4 rounded-lg shadow-lg">
                        <!-- Existing Fields -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="directorate-structure"
                                       class="block mb-2 text-sm font-medium text-gray-900">Structure Type</label>
                                <select id="directorate-structure"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <option selected>Single level</option>
                                    <option>Multi-level</option>
                                </select>
                            </div>
                            <div>
                                <label for="director-title" class="block mb-2 text-sm font-medium text-gray-900">Director Title Prefix</label>
                                <input type="text" id="director-title" placeholder="e.g. Director of, Head of"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Directorate Name -->
                            <div>
                                <label for="directorate-name"
                                       class="block mb-2 text-sm font-medium text-gray-900">Directorate Name</label>
                                <input type="text" id="directorate-name" placeholder="Enter directorate name"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            </div>

                            <!-- Department Select -->
                            <div>
                                <label for="directorate-department"
                                       class="block mb-2 text-sm font-medium text-gray-900">Under Department</label>
                                <select id="directorate-department"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <!-- Dynamically populated from Department list -->
                                    <option value="">Select Department</option>
                                    <!-- Example static options -->
                                    <option value="dept1">Department 1</option>
                                    <option value="dept2">Department 2</option>
                                </select>
                            </div>

                            <!-- Number of Units -->
                            <div>
                                <label for="directorate-units"
                                       class="block mb-2 text-sm font-medium text-gray-900">Number of Units</label>
                                <input type="number" id="directorate-units" min="1" placeholder="e.g. 3"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            </div>

                            <!-- Manager Name -->
                            <div>
                                <label for="directorate-manager-name"
                                       class="block mb-2 text-sm font-medium text-gray-900">Manager Name</label>
                                <input type="text" id="directorate-manager-name" placeholder="Full name"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            </div>

                            <!-- Manager Email -->
                            <div>
                                <label for="directorate-manager-email"
                                       class="block mb-2 text-sm font-medium text-gray-900">Manager Email</label>
                                <input type="email" id="directorate-manager-email" placeholder="manager@example.com"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

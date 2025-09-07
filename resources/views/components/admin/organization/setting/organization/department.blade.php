<div x-show="forms.department" x-transition class="fade-in">
    <h2 id="department-heading">
        <button type="button" class="flex items-center rounded-lg justify-between w-full p-5 font-medium text-left text-gray-500
         border mb-1 border-gray-200 focus:ring-4 focus:ring-blue-200 hover:bg-blue-100"
                data-accordion-target="#department-content" aria-expanded="false" aria-controls="department-content">
                        <span class="flex items-center">
                            <i class="fas fa-sitemap text-purple-500 mr-2"></i>
                            <span>Departments</span>
                        </span>
            <svg data-accordion-icon class="w-6 h-6 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
        </button>
    </h2>
    <div id="department-content" class="hidden" aria-labelledby="department-heading">
        <div class="form-placeholder">
            <div class="overflow-hidden">
                <div class="" >
                    <div class="p-5 border  border-gray-200 space-y-4 rounded-lg">
                        <div class="hidden"  id="dept-number-container">
                            <label for="num-department" class="block mb-2 text-sm font-medium text-gray-900">Total Number of Departments</label>
                            <input type="number" id="num-department" name="num_department" min="1" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        </div>
                        <div class="flex justify-end">
                    <span id="department-count" class="text-sm font-medium text-gray-600">
                         0 / 0 departments
                     </span>
                        </div>
                        <div id="department-form-container"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

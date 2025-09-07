<div x-show="forms.positions" x-transition class="fade-in">
    <h2 id="positions-heading">
        <button type="button" class="flex items-center justify-between w-full p-5 font-medium text-left text-gray-500 border border-gray-200 focus:ring-4 focus:ring-blue-200 hover:bg-blue-100 rounded-b-xl" data-accordion-target="#positions-content" aria-expanded="false" aria-controls="positions-content">
                            <span class="flex items-center">
                                <i class="fas fa-user-tie text-yellow-500 mr-2"></i>
                                <span>Positions</span>
                            </span>
            <svg data-accordion-icon class="w-6 h-6 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
        </button>
    </h2>
    <div id="positions-content" class="hidden" aria-labelledby="positions-heading">
        <div class="form-placeholder">
            <div class=" overflow-hidden">
                <div  class="">
                    <div class="p-5 border rounded-lg shadow-lg border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="position-levels"
                                       class="block mb-2 text-sm font-medium text-gray-900">Position
                                    Levels</label>
                                <input type="number" id="position-levels" min="1" max="10" value="3"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            </div>
                            <div>
                                <label for="reporting-structure"
                                       class="block mb-2 text-sm font-medium text-gray-900">Reporting
                                    Structure</label>
                                <select id="reporting-structure"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <option selected>Report to team lead</option>
                                    <option>Matrix reporting</option>
                                    <option>Direct to department head</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

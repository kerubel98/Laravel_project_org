<div x-show="forms.teams" x-transition class="fade-in">
    <h2 id="teams-heading">
        <button type="button" class="flex items-center justify-between w-full p-5 font-medium text-left rounded-lg
                    text-gray-500 border mb-1 border-gray-200 focus:ring-4 focus:ring-blue-200 hover:bg-blue-100"
                data-accordion-target="#teams-content" aria-expanded="false" aria-controls="teams-content">
                        <span class="flex items-center">
                            <i class="fas fa-users text-red-500 mr-2"></i>
                            <span>Teams</span>
                        </span>
            <svg data-accordion-icon class="w-6 h-6 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
        </button>
    </h2>
    <div id="teams-content" class="hidden" aria-labelledby="teams-heading">
        <div class="form-placeholder">
            <div class=" overflow-hidden">
                <div id="" class="" >
                    <div class="p-5 border border-gray-200 rounded-lg shadow-lg">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="team-naming" class="block mb-2 text-sm font-medium text-gray-900">Naming
                                    Convention</label>
                                <select id="team-naming"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <option selected>Functional</option>
                                    <option>Project-based</option>
                                    <option>Hybrid</option>
                                </select>
                            </div>
                            <div>
                                <label for="team-lead-title"
                                       class="block mb-2 text-sm font-medium text-gray-900">Team Lead
                                    Title</label>
                                <input type="text" id="team-lead-title" placeholder="e.g. Team Lead, Supervisor"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div x-show="forms.ceo" id="ceo-container" x-transition class="fade-in overflow-y-hidden [scrollbar-width:none][-ms-overflow-style:none][-webkit-scrollbar]:hidden">
    <h2 id="ceo-heading" class="flex">
        <button type="button" id="ceo_accordion_button"
                class="flex items-center justify-between w-full p-5 font-medium text-left text-gray-500 border
                mb-1 border-gray-200 rounded-t-xl focus:ring-2 focus:ring-indigo-200 hover:bg-indigo-100"
                data-accordion-target="#ceo-content"
                aria-expanded="false"
                aria-controls="ceo-content">
            <span class="flex items-center py-1" >
                    <i class="fas fa-crown text-yellow-500 mr-2"></i>
                    <span>Executive Leadership </span>
            </span>
        </button>
    </h2>
    <div id="ceo-content" class="hidden max-h-[300px]  [scrollbar-width:none] [-ms-overflow-style:none]
    [-webkit-scrollbar]:hidden" aria-labelledby="ceo-heading">
        <div class="grid grid-cols-3 grid-rows-[auto_1fr_auto] gap-2 p-4 border rounded-lg bg-white">
            <!-- Top buttons row -->
            <div class="col-span-3 flex items-center gap-3 justify-end">
                <!-- Add Structure button -->
                <button data-modal-target="add-structure-modal" data-modal-toggle="add-structure-modal"
                        class="flex items-center gap-2 bg-gray-50 border border-gray-300 rounded-lg text-sm font-medium text-gray-900 px-3 py-2 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Structure
                </button>
                <!-- Assign User button -->
                <x-modal.button type="button" target="ceo-user" toggle="ceo-user" hide="ceo-user"
                                class="flex items-center gap-2 bg-gray-50 border border-gray-300 rounded-lg text-sm font-medium text-gray-900 px-3 py-2 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500">
                    <i class="fa fa-user-tie text-yellow-500"></i>
                    <span>Assign User</span>
                </x-modal.button>
            </div>
        </div>
    </div>
</div>
<x-modal.body id="ceo-user" hide="ceo-user" class=" z-50 overflow-y-hidden  h-screen w-full" style="max-height:
100vh;">
    <div class="flex flex-col w-full h-full  z-50 relative" >
        <h1 class="text-2xl font-bold text-center py-4">assign user to this position</h1>
        <div class="w-full flex flex-col h-full">
            <!-- Input Section -->
            <div class="relative mb-4">
                <div class="absolute end-2.5 bottom-1.5 items-center">
                    <button class="cursor-pointer" id="send_add_userCeo">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                             stroke="currentColor" class="w-6 h-6 text-gray-500 dark:text-gray-400" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                        </svg>
                    </button>
                </div>
                <label for="use-email" class="block mb-2 text-sm font-medium text-gray-900">email</label>
                <input type="email"
                       x-model="query"
                       @keyup="shearChUser"
                       id="user-email"
                       name="user-email"
                       class="bg-gray-50  border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500
                        focus:border-blue-500 block w-full p-2.5 "/>
            </div>
            <div id="user-results-alpine" class="flex-1 overflow-y-auto [scrollbar-width:none] [-ms-overflow-style:none] [-webkit-scrollbar]:hidden">
                <template x-if="loading">
                    <div class="user-item p-4 text-center text-gray-500">Loading...</div>
                </template>
                <template x-if="!loading && users.length === 0 && query.trim() !== ''">
                    <div class="user-item p-4 text-center text-gray-500">No users found.</div>
                </template>
                <template x-if="!loading && users.length === 0 && query.trim() === ''">
                    <div class="user-item p-4 text-center text-gray-500">Start typing to search...</div>
                </template>
                <template x-for="user in users" :key="user.id">
                    <div x-on:click="addCeoUser(user)" class="user-item flex items-center hover:bg-gray-100 px-6 py-4 text-gray-900 whitespace-nowrap dark:text-white cursor-pointer">
                        <img class="w-10 h-10 rounded-full" src="{{asset('images/profile-picture-3.jpg')}}" alt="User image">
                        <div class="ps-3">
                            <div class="text-base font-semibold" x-text="user.name"></div>
                            <div class="font-normal text-gray-500" x-text="user.email"></div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Fixed Button at Bottom -->
            <div class="pt-4 mt-auto sticky bottom-0 bg-white border-t border-gray-200">
                <div class="flex justify-end py-3">
                    <button id="close-user" type="button" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500" data-modal-hide="ceo-user">
                        add
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-modal.body>
<!-- Add Structure Modal -->
<!-- Add Structure Modal -->
<div id="add-structure-modal" tabindex="-1" aria-hidden="true"
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50
            justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Add Structure
                </h3>
                <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="add-structure-modal">
                    ✕
                </button>
            </div>
            <form class="p-4 md:p-5" >
                <div class="mb-4">
                    <label for="department"
                           class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Select Office to Add under CEO
                    </label>
                    <select id="office" name="office" x-model="officeForm.office"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                                   focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5
                                   dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white">
                        <option selected disabled>-- Choose one --</option>
                        <option value="Department">Department</option>
                        <option value="Directorate">Directorate</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="hierarchy_level"
                           class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Select Level
                    </label>
                    <select id="hierarchy_level" name="hierarchy_level" x-model="officeForm.level"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                                   focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5
                                   dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white">
                        <option selected disabled>-- Choose one --</option>
                        <option value="Executive_level">Executive Level</option>
                        <option value="Director_level">Director Level</option>
                        <option value="Managerial_level">Managerial Level</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="number"
                           class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Numbers
                    </label>
                    <input type="number" id="number" name="number" x-model="officeForm.number"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                                  focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5
                                  dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"/>
                </div>
                <!-- Buttons -->
                <div class="flex justify-end gap-3">
                    <button type="button"
                            data-modal-hide="add-structure-modal"
                            class="py-2 px-4 text-sm font-medium text-gray-900 bg-white border border-gray-300 rounded-lg
                                   hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-500
                                   dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600">
                        Cancel
                    </button>
                    <button type="button" id="save-office" @click="saveOffice"
                            class="text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none
                                   focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 text-center
                                   dark:bg-indigo-500 dark:hover:bg-indigo-600 dark:focus:ring-indigo-800">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Trigger button -->

{{--<x-modal.body id="ceo-position" hide="ceo-position">--}}
{{--    <form action="" id="create-position" class="w-full">--}}
{{--        @csrf--}}
{{--        <div class="flex flex-col w-full h-full justify-between space-y-10">--}}
{{--            <h1 class="text-2xl font-bold text-center">creat position</h1>--}}
{{--            <div class="w-full flex-1 self-center my-auto space-y-8">--}}
{{--                <div>--}}
{{--                    <label for="title" class="block mb-2 text-sm  font-medium text-gray-900">position Title</label>--}}
{{--                    <input type="text" id="title" name="title" class="bg-gray-50 border border-gray-300 text-gray-900--}}
{{--                     text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />--}}
{{--                </div>--}}
{{--                <div>--}}
{{--                    <label for="position-ceo" class="block mb-2 text-sm font-medium text-gray-900"> Type</label>--}}
{{--                    <select id="position-ceo" name="position-ceo"--}}
{{--                            class="bg-gray-50  border border-gray-300 text-gray-900 text-sm  rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">--}}
{{--                        <option selected value="executive">executive</option>--}}
{{--                        <option value="managerial">managerial</option>--}}
{{--                        <option value="operational">operational</option>--}}
{{--                    </select>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="mt-4 flex justify-end ">--}}
{{--                <button id="close-position" type="button" class="px-4 py-2 bg-blue-600 text-white rounded--}}
{{--                        hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500" >--}}
{{--                    create--}}
{{--                </button>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </form>--}}
{{--</x-modal.body>--}}



<!-- Middle input field -->
{{--            <div class="col-span-3 grid grid-cols-subgrid">--}}
{{--                <div class="col-span-2 col-start-1">--}}
{{--                    <label for="num-departments" class="hidden sm:block mb-2 text-sm font-medium text-gray-900">--}}
{{--                        Number of Departments under CEO--}}
{{--                    </label>--}}
{{--                    <input type="number" id="num-departments" name="num-departments" min="0" max="20"--}}
{{--                           value="{{$number_of_departments ?? 0}}" data-model="{{$id}}"--}}
{{--                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg--}}
{{--              focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"/>--}}
{{--                </div>--}}
{{--                <div class="col-span-1 flex justify-end h-fit  self-end">--}}
{{--                    <button id="close-ceo" type="button"--}}
{{--                            class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-blue-700--}}
{{--               focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-400"--}}
{{--                            @click="handelCeo({{$id}})">--}}
{{--                        Save--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            </div>--}}


<!-- Bottom save button -->





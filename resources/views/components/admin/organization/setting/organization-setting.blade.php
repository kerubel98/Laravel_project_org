<div id="organization-container" class=" w-full mx-auto space-y-2  relative  h-full">
    <div class="min-h-[400px] w-full flex justify-between"
         x-data="hierarchyBuilder(
    {{json_encode($organization->config ? $organization->config->getHierarchyChainAttribute(): null)}},
    {{json_encode ($organization->config) ?? null}})"
         x-init="init()">
        <div class="w-fit px-4  py-3 sm:w-fit flex flex-col justify-between min-h-[300px]">
            <ol class="h-full hidden sm:flex py-3  ml-1 flex-2  flex-col items-center w-fit  relative text-gray-500
            dark:text-gray-400">
                <li class="mb-10 ms-6 flex items-center px-1.5" id="hierarchy-saved">
                    <span class="absolute  flex items-center justify-center w-8 h-8 bg-green-200 rounded-full
                    -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-green-900">
                        <svg class="w-3.5 h-3.5 text-green-500 dark:text-green-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="font-medium leading-tight">Build Hierarchy follow</h3>
                        <p class="text-sm">Step details here</p>
                    </div>
                </li>
                <li  id="Ceo-completed" x-show="forms.ceo" x-transition class="mb-10 ms-6 flex items-center">
                    <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                        <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 16">
                            <path d="M18 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2ZM6.5 3a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3.014 13.021l.157-.625A3.427 3.427 0 0 1 6.5 9.571a3.426 3.426 0 0 1 3.322 2.805l.159.622-6.967.023ZM16 12h-3a1 1 0 0 1 0-2h3a1 1 0 0 1 0 2Zm0-3h-3a1 1 0 1 1 0-2h3a1 1 0 1 1 0 2Zm0-3h-3a1 1 0 1 1 0-2h3a1 1 0 1 1 0 2Z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="font-medium leading-tight">CEO / Executive Leadership</h3>
                        <p class="text-sm">Step details here</p>
                    </div>
                </li>
                <li class="mb-10 ms-6 fade-in flex items-center" id="dept-completed" x-show="forms.department" x-transition>
                    <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                        <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                            <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2Zm-3 14H5a1 1 0 0 1 0-2h8a1 1 0 0 1 0 2Zm0-4H5a1 1 0 0 1 0-2h8a1 1 0 1 1 0 2Zm0-5H5a1 1 0 0 1 0-2h2V2h4v2h2a1 1 0 1 1 0 2Z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="font-medium leading-tight">Departments</h3>
                        <p class="text-sm">Step details here</p>
                    </div>
                </li>
                <li class="mb-10 ms-6 fade-in flex items-center" id="dir-completed" x-show="forms.directorate" x-transition >
                    <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                        <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                            <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2Zm-3 14H5a1 1 0 0 1 0-2h8a1 1 0 0 1 0 2Zm0-4H5a1 1 0 0 1 0-2h8a1 1 0 1 1 0 2Zm0-5H5a1 1 0 0 1 0-2h2V2h4v2h2a1 1 0 1 1 0 2Z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="font-medium leading-tight">Directorate</h3>
                        <p class="text-sm">Step details here</p>
                    </div>
                </li>
                <li class="ms-6 fade-in" id="team-completed" x-show="forms.teams" x-transition >
                    <span class="absolute flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full -start-4 ring-4 ring-white dark:ring-gray-900 dark:bg-gray-700">
                        <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                            <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2ZM7 2h4v3H7V2Zm5.7 8.289-3.975 3.857a1 1 0 0 1-1.393 0L5.3 12.182a1.002 1.002 0 1 1 1.4-1.436l1.328 1.289 3.28-3.181a1 1 0 1 1 1.392 1.435Z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="font-medium leading-tight">Teams</h3>
                        <p class="text-sm">Step details here</p>
                    </div>
                </li>
            </ol>
            <button @click="sevConfiguration()" id="save-configuration" class="bg-indigo-500/90 mt-6 p-2
                rounded-lg mr-2
                text-white opacity-100 w-full">
                Save configuration
            </button>
        </div>
        <div class="flex w-full">
            <input class="hidden" id="organization" value="{{$organization->id}}">
            <input class="hidden" id="organizations" value="{{json_encode
            ($organization->config) ??null}}">
            <x-utility.spiner/>
            <form class="hidden">
                @csrf
            </form>
            <div class="w-full mx-auto  rounded-xl  p-6" >
                <!-- Hierarchy Selection -->
                <div class="mb-2 p-4 bg-indigo-50 rounded-lg flex flex-col w-full">
{{--                    <label for="hierarchyType" class="block text-lg font-medium text-gray-700 mb-2">Select your organization--}}
{{--                        hierarchy flow:</label>--}}
                    <select
                        id="hierarchyType"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm"
                        x-model="hierarchy"
                        @change="updateForms()">
                        <option value="ceo">CEO Only (Flat Structure)</option>
                        <option value="ceo-dept">CEO → Departments</option>
                        <option value="ceo-dir">CEO → Directorates</option>
                        <option value="ceo-dir-dept">CEO → Directorates → Departments</option>
                        <option value="ceo-dept-dir">CEO → Departments → Directorates</option>
                        <option value="ceo-dir-dept-team">CEO → Directorates → Departments → Teams</option>
                        <option value="ceo-dept-dir-team">CEO → Departments → Directorates → Teams</option>
                        <option value="ceo-dept-team">CEO → Departments  → Teams</option>
                    </select>
{{--                    <p  class="text-sm text-gray-500 mt-2">Select the structure that matches your organization. The --}}
{{--                        appropriate forms will be displayed below.</p>--}}
                </div>
                <!-- Visualization of Selected Hierarchy -->
{{--                <div class=" items-center flex justify-center w-full p-5 border border-gray-200 bg-indigo-50 rounded-lg--}}
{{--            mb-2.5"--}}
{{--                     x-html="visualizeHierarchy()"></div>--}}
                <div class="flex flex-col">
                    <div id="hierarchy-accordion" class="space-y-2 h-full" data-accordion="collapse"></div>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
        // const saveCeo = document.getElementById('close-ceo');
        // saveCeo.addEventListener('click', (event) => {
        //     event.preventDefault();
        //     // Get form data
        //     const formData = new FormData();
        //     formData.append('ceo_name', document.getElementById('ceo_name').value);
        //     formData.append('ceo_email', document.getElementById('ceo_email').value);
        //     formData.append('ceo_title', document.getElementById('ceo_title').value);
        //     formData.append('start_date', document.getElementById('start_date').value);
        //     formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        //
        //     // Save original button text and show loading state
        //     const originalText = saveCeo.innerHTML;
        //     saveCeo.innerHTML = '<span class="loading-spinner"></span> Saving...';
        //     saveCeo.disabled = true;
        //
        //     // Send request using Fetch API with .then() structure
        //     fetch('/save-ceo-configuration', {
        //         method: 'POST',
        //         body: formData,
        //         headers: {
        //             'X-Requested-With': 'XMLHttpRequest',
        //             'Accept': 'application/json'
        //         }
        //     })
        //         .then(response => {
        //             if (!response.ok) {
        //                 throw new Error('Network response was not ok');
        //             }
        //             return response.json();
        //         })
        //         .then(result => {
        //             if (result.success) {
        //                 alert('CEO configuration saved successfully!');
        //                 // Optional: Reset form or redirect
        //                 // document.getElementById('ceoForm').reset();
        //             } else {
        //                 alert('Error: ' + result.message);
        //             }
        //         })
        //         .catch(error => {
        //             console.error('Fetch error:', error);
        //             alert('An error occurred while saving the configuration.');
        //         })
        //         .finally(() => {
        //             // Restore button state
        //             saveCeo.innerHTML = originalText;
        //             saveCeo.disabled = false;
        //         });
        //});

    </script>
<script>
    const ceoHeading = document.getElementById('ceo-heading');
    const ceoContent = document.getElementById('ceo-content');
    const closeBtn = document.getElementById('close-ceo');
    const checkmark = document.getElementById('ceo-checkmark');
    const enableCheckbox = document.getElementById('enableCeo');
    if(closeBtn){
        closeBtn.addEventListener('click', () => {
            ceoContent.classList.add('hidden');
            ceoHeading.setAttribute('aria-expanded', 'false');
            checkmark.classList.remove('hidden');
            const ceoData = {
                enabled: enableCheckbox.checked,
                numDepartments: document.getElementById('num-departments').value,
            };
            localStorage.setItem('ceoConfig', JSON.stringify(ceoData));
        });
    }
    window.addEventListener('DOMContentLoaded', () => {
        const saved = localStorage.getItem('ceoConfig');
        if (saved) {
            const data = JSON.parse(saved);
            enableCheckbox.checked = data.enabled;
            document.getElementById('num-departments').value = data.numDepartments || 0;
            if (data.enabled) {
                checkmark.classList.remove('hidden');
            }
        }
    });
</script>
<script>
        // document.addEventListener('DOMContentLoaded', function () {
        //     const form = document.getElementById('orgStructureForm');
        //     const orgNameInput = document.getElementById('orgName');
        //     const orgTypeSelect = document.getElementById('orgType');
        //     const enableCeoCheckbox = document.getElementById('enableCeo');
        //     const enableDepartmentsCheckbox = document.getElementById('enableDepartments');
        //     const enableTeamsCheckbox = document.getElementById('enableTeams');
        //     const enablePositionsCheckbox = document.getElementById('enablePositions');
        //     // form.addEventListener('submit', function (e) {
        //     //     e.preventDefault();
        //     //     if (validateForm()) {
        //     //         const formData = {
        //     //             orgName: orgNameInput.value,
        //     //             orgType: orgTypeSelect.value,
        //     //             hierarchyLevels: {
        //     //                 ceoLevel: enableCeoCheckbox.checked,
        //     //                 departments: enableDepartmentsCheckbox.checked,
        //     //                 teams: enableTeamsCheckbox.checked,
        //     //                 positions: enablePositionsCheckbox.checked
        //     //             },
        //     //             approvalStructure: document.getElementById('approvalStructure').value,
        //     //             maxLevels: document.getElementById('maxLevels').value
        //     //         };
        //     //
        //     //         console.log('Form data to submit:', formData);
        //     //         alert('Organizational structure saved successfully!');
        //     //         // Here you would typically send the data to your backend
        //     //         // fetch('/api/organization-structure', {
        //     //         //     method: 'POST',
        //     //         //     headers: { 'Content-Type': 'application/json' },
        //     //         //     body: JSON.stringify(formData)
        //     //         // }).then(...)
        //     //     }
        //     // });
        //     // Cancel button
        //     // document.getElementById('cancelBtn').addEventListener('click', function () {
        //     //     if (confirm('Are you sure you want to cancel? All changes will be lost.')) {
        //     //         form.reset();
        //     //     }
        //     // });
        //
        //     // function validateForm() {
        //     //     let isValid = true;
        //     //     // Validate organization name
        //     //     // Validate organization type
        //     //     if (!orgTypeSelect.value) {
        //     //         document.getElementById('orgTypeError').textContent = 'Organization type is required';
        //     //         isValid = false;
        //     //     } else {
        //     //         document.getElementById('orgTypeError').textContent = '';
        //     //     }
        //     //     // Validate approval structure
        //     //     const approvalStructure = document.getElementById('approvalStructure').value;
        //     //     if (!approvalStructure) {
        //     //         document.getElementById('approvalStructureError').textContent = 'Approval structure is required';
        //     //         isValid = false;
        //     //     } else {
        //     //         document.getElementById('approvalStructureError').textContent = '';
        //     //     }
        //     //     return isValid;
        //     // }
        //
        // });
        let currentDepartment = 0;
        let totalDepartments = 0;
        const numDepartmentsInput = document.getElementById('num-department'); // Department accordion input
        const countLabel = document.getElementById('department-count');
        const formContainer = document.getElementById('department-form-container');
        const departmentContent = document.getElementById('dept-content');
        const ceoNumDepartmentsInput = document.getElementById('num-departments');
        const deptNumContainer = document.getElementById('dept-number-container');
        const departedHeading = document.getElementById('dept-heading')
        const checkDepartments = document.getElementById('enableDepartments')
        function updateCounter() {
            countLabel.textContent = `${currentDepartment} / ${totalDepartments} departments`;
        }
        function createDepartmentForm(index) {
            return `<x-admin.organization.setting.organization.department-form index="${index}" total="${totalDepartments}" is-last="${index - 1} === ${totalDepartments}" />`
        }
        function showDepartmentForm(index) {
            formContainer.innerHTML = createDepartmentForm(index);
            requestAnimationFrame(() => {
                const form = formContainer.firstElementChild;
                form.classList.remove('opacity-0', 'translate-y-4');
                form.classList.add('opacity-100', 'translate-y-0');
            });
            const inputs = formContainer.querySelectorAll('input');
            const nextBtn = formContainer.querySelector('.next-department-btn');

            inputs.forEach(input => {
                input.addEventListener('input', () => {
                    let allFilled = Array.from(inputs).every(inp => inp.value.trim());
                    nextBtn.disabled = !allFilled;
                });
            });

            nextBtn.addEventListener('click', () => {
                if (index  < totalDepartments) {
                    currentDepartment++;
                    showDepartmentForm(currentDepartment);
                    updateCounter();
                } else {
                    formContainer.classList.add('hidden');
                }
            });
        }

        numDepartmentsInput.addEventListener('input', function () {
            totalDepartments = parseInt(this.value) || 0;
            currentDepartment = 1;
            if (totalDepartments > 0) {
                formContainer.classList.remove('hidden');
                updateCounter();
                showDepartmentForm(currentDepartment);
            } else {
                updateCounter();
                formContainer.classList.add('hidden');
            }
        });
        function toggleDeptNumberInput() {
            const ceoNum = parseInt(ceoNumDepartmentsInput.value, 10) || 0;
            if (!isNaN(ceoNum) && ceoNum > 0) {
                deptNumContainer.classList.add('hidden');
                totalDepartments = ceoNum;
                currentDepartment = 1;
                formContainer.classList.remove('hidden');
                updateCounter();
                showDepartmentForm(currentDepartment);
            } else {
                deptNumContainer.classList.remove('hidden');
            }
        }
        function toggleCheckbox(enable) {
            const departmentCheckBox = document.getElementById('enableDepartments')
            const depButton = document.getElementById('dep-button')
            const showError = document.getElementById('dep-error');

            if (enable) {
                if (departmentCheckBox.disabled) {
                    depButton.disabled = false
                    departmentCheckBox.disabled = false;
                }
            } else {
                if (!departmentCheckBox.disabled) {
                    departmentCheckBox.disabled = true;
                    depButton.disabled = true;
                    departmentCheckBox.addEventListener('click', ()=>{
                            showError.innerHTML = 'add number of department';
                        setTimeout(() => {
                            const button = document.getElementById('ceo-button');
                            const ceoCheck = document.getElementById('enableCeo');
                            button.click();
                            ceoCheck.click();
                        }, 2000);
                    })
                }
            }
        }
        // handelHeadingCheck(departedHeading, checkDepartments, departmentContent)
        window.addEventListener('DOMContentLoaded', toggleDeptNumberInput);
        ceoNumDepartmentsInput.addEventListener('input', toggleDeptNumberInput);
</script>


{{--    2-add names to structural level<br>--}}
{{--    4-define relationships between structural levels<br>--}}
{{--    5-create basic units setting<br>--}}
{{--    6-dashboard configuration options<br>--}}
{{--    7-other resource definitions and configuration<br>--}}
{{--    8-product settings<br>--}}
{{--    9-customer settings<br>--}}
{{--    10-configure user position(creator user positions and role in the company)<br>--}}
{{--    11-create CRM unit(add CRM members) and roles<br>--}}
{{--    12-define user privileges<br>--}}
{{--    13-organization to organization relationship sting<br>--}}
{{--    14-KPI format definition<br>--}}
{{--    15-escalations and reporting settings<br>--}}
{{--    17-profile setting<br>--}}
{{--    18-service group setting<br>--}}
{{--    18-notification and messaging setting<br>--}}


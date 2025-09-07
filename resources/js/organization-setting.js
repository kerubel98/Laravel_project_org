
export function ceoSettings (){
    const ceoHeading = document.getElementById('ceo-heading');
    const ceoContent = document.getElementById('ceo-content');
    const closeBtn = document.getElementById('close-ceo');
    const checkmark = document.getElementById('ceo-checkmark');
    const enableCheckbox = document.getElementById('enableCeo');
    const ceoEdit = document.getElementById('ceo-edit')
    ceoHeading.addEventListener('click', (e) => {
        if (e.target === enableCheckbox) return;
        const expanded = ceoHeading.getAttribute('aria-expanded') === 'true';
        if (expanded) {
            ceoContent.classList.add('hidden');
            ceoHeading.setAttribute('aria-expanded', 'false');
        } else {
            ceoContent.classList.remove('hidden');
            ceoHeading.setAttribute('aria-expanded', 'true');
        }
    });
// Close button handler: hides content, shows checkmark, saves content
    closeBtn.addEventListener('click', () => {
        ceoContent.classList.add('hidden');
        ceoHeading.setAttribute('aria-expanded', 'false');
        checkmark.classList.remove('hidden');
        const ceoData = {
            enabled: enableCheckbox.checked,
            name: document.getElementById('ceo-name').value,
            email: document.getElementById('ceo-email').value,
            numDepartments: document.getElementById('num-departments').value,
            title: document.getElementById('ceo-title').value,
        };
        localStorage.setItem('ceoConfig', JSON.stringify(ceoData));
    });

    ceoEdit.addEventListener('click', ()=>{
        localStorage.clear();
    })
    window.addEventListener('DOMContentLoaded', () => {
        const saved = localStorage.getItem('ceoConfig');
        if (saved) {
            const data = JSON.parse(saved);
            enableCheckbox.checked = data.enabled;
            document.getElementById('ceo-name').value = data.name || '';
            document.getElementById('ceo-email').value = data.email || '';
            document.getElementById('num-departments').value = data.numDepartments || 0;
            document.getElementById('ceo-title').value = data.title || '';
            if (data.enabled) {
                checkmark.classList.remove('hidden');
            }
        }
    });
}

export function departmentSettings(){
    let currentDepartment = 0;
    let totalDepartments = 0;
    const numDepartmentsInput = document.getElementById('num-department'); // Department accordion input
    const countLabel = document.getElementById('department-count');
    const formContainer = document.getElementById('department-form-container');
    const completeIcon = document.getElementById('dept-complete');
    const departmentContent = document.getElementById('dept-content');
    const ceoNumDepartmentsInput = document.getElementById('num-departments');
    const deptNumContainer = document.getElementById('dept-number-container');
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
                completeIcon.classList.remove('hidden');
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
            completeIcon.classList.add('hidden');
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

    window.addEventListener('DOMContentLoaded', toggleDeptNumberInput);
    ceoNumDepartmentsInput.addEventListener('input', toggleDeptNumberInput);
}



export default function hierarchyBuilder(config, data) {
    return {
        hierarchy: 'ceo',
        officeForm:{
            Office:'department',
            level:'executive',
            number:0
        },
        conf:config,
        st:data,
        query:'',
        users:[],
        loading: false,
        debounceTimeout: null,
        hierarchyData:[],
        organization: {
            organization_id:document.getElementById('organization').value,
            crf_token:document.querySelector('input[name="_token"]').value,
        },
        forms: {
            ceo: true,
            directorate: false,
            department: false,
            teams: false,
        },
        hierarchyName: {
            ceo: {
                name: 'ceo',
                positionable_type: 'App\\Models\\Executive',
                html: `<x-admin.organization.setting.organization.ceo-form  />`
            },
            dept: {
                name: 'department',
                positionable_type: 'App\\Models\\Department',
                html: `<x-admin.organization.setting.organization.department />`
            },
            dir: {
                name: 'directorate',
                positionable_type: 'App\\Models\\Directorate',
                html: `<x-admin.organization.setting.organization.directorate />`
            },
            team: {
                name: 'teams',
                positionable_type: 'App\\Models\\Team',
                html: `<x-admin.organization.setting.organization.teams />`
            },
        },
        async init() {
            this.toggleCeo()
            await this.getHierarchyName()['ceo'];
            await this.updateForms();
            this.getConfiguration()
            setTimeout(() => {
                const selectElement = document.getElementById('hierarchyType');
                selectElement.value = this.getConfiguration()

            }, 100);


        },
        getId(index) {
            class ValueError extends Error {
                constructor(message) {
                    super(message);
                    this.name = "ValueError";
                }
            }
            try {
                const data = JSON.parse(JSON.stringify(this.conf));

                if (data && Array.isArray(data) && index >= 0 && index < data.length) {
                    return parseInt(data[index].id);
                }
                throw new ValueError('No such component');

            } catch (error) {
                if (error instanceof ValueError ) {
                    return null;
                } else {
                    console.error("Unexpected error in getId:", error);
                    throw error;
                }
            }
        },
        async getHierarchyName() {
            try {
                if(!this.getId(0)){
                    return this.getFallbackHierarchyName()
                }
                const [ceoHtml, deptHtml, dirHtml, teamHtml] = await Promise.all([
                    this.renderComponent('ceo', this.getId('0')),
                    this.renderComponent('department', this.getId('1')),
                    this.renderComponent('directorate', this.getId('2')),
                    this.renderComponent('team', this.getId('3'))
                ]);
                return {
                    ceo: {
                        name: 'ceo',
                        positionable_type: 'App\\Models\\Executive',
                        html: ceoHtml
                    },
                    dept: {
                        name: 'department',
                        positionable_type: 'App\\Models\\Department',
                        html: deptHtml
                    },
                    dir: {
                        name: 'directorate',
                        positionable_type: 'App\\Models\\Directorate',
                        html: dirHtml
                    },
                    team: {
                        name: 'teams',
                        positionable_type: 'App\\Models\\Team',
                        html: teamHtml
                    }
                };

            } catch (error) {
                if(error instanceof ValueError){
                    console.warn("Caught ValueError:", error.message);
                }
                console.error('Error in getHierarchyName:', error);
                return this.getFallbackHierarchyName();
            }
        },
        getFallbackHierarchyName() {
            // Return fallback HTML, not functions
            return {
                ceo: {
                    name: 'ceo',
                    positionable_type: 'App\\Models\\Executive',
                    html: `<x-admin.organization.setting.organization.ceo-form />`
                },
                dept: {
                    name: 'department',
                    positionable_type: 'App\\Models\\Department',
                    html: `<x-admin.organization.setting.organization.department />`
                },
                dir: {
                    name: 'directorate',
                    positionable_type: 'App\\Models\\Directorate',
                    html: `<x-admin.organization.setting.organization.directorate />`
                },
                team: {
                    name: 'teams',
                    positionable_type: 'App\\Models\\Team',
                    html: `<x-admin.organization.setting.organization.teams />`
                }
            };
        },
        async updateForms() {
            try {
                let hierarchy = this.getConfiguration();

                if(!hierarchy){
                    hierarchy = this.hierarchy
                }
                    const selected = hierarchy.split('-'); // e.g. ['ceo', 'department']
                    const hierarchyName = await this.getHierarchyName();
                    let html = '';
                    for (const select of selected) {
                        const content =  await hierarchyName[select];
                        html += content.html;
                        this.forms[content.name] = true;
                    }
                    const accordion = document.getElementById('hierarchy-accordion');
                    accordion.innerHTML = html;

                    setTimeout(() => {
                        this.resetAccordion();
                    }, 50);


            }catch (error) {
                if (error instanceof TypeError) {
                    console.log(error)
                    return null;
                } else {
                    console.error("Unexpected error in getId:", error);
                    throw error;
                }
            }

        },
        resetAccordion() {
            const accordionEl = document.getElementById('hierarchy-accordion');
            if (!accordionEl) return;
            const accordionItems = accordionEl.querySelectorAll('[data-accordion-target]');
            accordionItems.forEach(item => {
                if (!item) return;
                const targetId = item.getAttribute('data-accordion-target');
                if (!targetId) return;
                const targetEl = document.querySelector(targetId);
                if (targetEl) {
                    targetEl.classList.add('hidden');
                    item.setAttribute('aria-expanded', 'false');
                    const svg = item.querySelector('svg');
                    if (svg) {
                        svg.classList.remove('rotate-180');
                    }
                }
            });

            // Open the first visible accordion item
            const firstVisible = accordionEl.querySelector('[x-show\\:leave]') ||
                accordionEl.querySelector('[x-show]');
            // if (firstVisible) {
            //     const firstButton = firstVisible.querySelector('[data-accordion-target]');
            //     if (firstButton) {
            //         const targetId = firstButton.getAttribute('data-accordion-target');
            //         const targetEl = document.querySelector(targetId);
            //
            //         if (targetEl) {
            //             targetEl.classList.remove('hidden');
            //             firstButton.setAttribute('aria-expanded', 'true');
            //
            //             const svg = firstButton.querySelector('svg');
            //             if (svg) {
            //                 svg.classList.add('rotate-180');
            //             }
            //         }
            //     }
            // }
        },
        visualizeHierarchy() {
            const hierarchyMap = {
                'ceo': ['CEO'],
                'ceo-dept': ['CEO', 'Departments'],
                'ceo-dir': ['CEO', 'Directorates'],
                'ceo-dir-dept': ['CEO', 'Directorates', 'Departments'],
                'ceo-dept-team': ['CEO', 'Departments', 'Teams'],
                'ceo-dept-dir':['CEO', 'Departments', 'Directorates'],
                'ceo-dept-dir-team':['CEO', 'Departments', 'Directorates', 'Teams'],
                'ceo-dir-dept-team': ['CEO', 'Directorates', 'Departments', 'Teams'],
            };
            const items = hierarchyMap[this.getConfiguration()] || ['CEO'];
            let html = '';
            items.forEach((item, index) => {
                html += `<div class="p-1.5 text-white border border-gray-200 rounded-full bg-indigo-500
                    "><i class="fas
                    fa-${this
                    .getItemIcon(item)
                } text-yellow-500"></i>
                    ${item}</div>`;
                if (index < items.length - 1) {
                    html += '<div class="hierarchy-arrow"><i class="fas fa-arrow-right"></i></div>';
                }
            });
            return html;
        },
        getItemIcon(item) {
            const icons = {
                'CEO': 'crown',
                'Directorates': 'building',
                'Departments': 'sitemap',
                'Teams': 'users',
                'Positions': 'user-tie'
            };
            return icons[item] || 'building';
        },
        getConfiguration(){
            try {
                const config =  JSON.parse(JSON.stringify(this.st))
                const selectElement = document.getElementById('hierarchyType')
                const buttonConf = document.getElementById('save-configuration')
                if(config === null){
                    return this.hierarchy
                }else {
                    const structure = JSON.parse(config.structure).join('-')
                    selectElement.disabled = true;
                    buttonConf.innerHTML = 'edit configuration'
                    return structure;
                }
            } catch (error){
                if (error instanceof SyntaxError) {
                    return null;
                } else {
                    console.error("Unexpected error in getId:", error);
                    throw error;
                }
            }
        },
        getName(item){
            return this.hierarchyName[item].name
        },
        async sevConfiguration() {
            const chosenHierarchy = this.hierarchy;
            console.log('hierarchy', chosenHierarchy)
            const hierarchyData = chosenHierarchy.split('-');
            const saveButton = document.getElementById('save-configuration');
            const originalText = saveButton.textContent;
            saveButton.textContent = 'Saving...';
            saveButton.disabled = true;
            try {
                const configurationData = {
                    'organization_id':this.organization.organization_id,
                    'structure':hierarchyData,
                }
                for (const item of hierarchyData) {
                    console.log(`=== Processing ${item} ===`);
                    try {
                        const hierarchyName = this.getFallbackHierarchyName()
                        const endpoint = `${hierarchyName[item].name}/create`;
                        const hierarchyDataForm = this.hierarchyDataBuilder(item);
                        console.log('hierarchy data', hierarchyData)
                        const hierarchyId = await this.request(endpoint, hierarchyDataForm);
                        const positionFormData = this.positionDataBuild(
                            item,
                            hierarchyId.data,
                            hierarchyName[item].positionable_type
                        );
                        await this.renderComponent(hierarchyName[item].name, hierarchyId.data)
                        console.log(hierarchyId.data, 'in datata')
                        configurationData[`${hierarchyName[item].name}_id`] =hierarchyId.data
                        console.log('Position data:', Object.fromEntries(positionFormData));
                       await this.request('/position/create', positionFormData);
                        console.log(`Successfully created position for ${item}`);

                    } catch (error) {
                        console.error(`Failed to process ${item}:`, error);
                        throw new Error(`Failed at ${item} step: ${error.message}`);
                    }
                }
                console.log('configuration', configurationData)
                const hierarchSaved = await this.hierarchySave(configurationData);
                console.log('hierarchy is saved', hierarchSaved);
                await this.updateForms()
            } catch (error) {
                console.error('Error saving configuration:', error);
                alert('An error occurred while saving the configuration: ' + error.message);
            } finally {
                // Restore button state
                saveButton.textContent = originalText;
                saveButton.disabled = false;
                await this.updateForms()
            }
        },
        async hierarchySave(configurationData){
            try {
                const formData = new FormData();
                for (const [key, value] of Object.entries(configurationData)) {
                    if (Array.isArray(value)) {
                        formData.append(key, JSON.stringify(value));
                    } else {
                        formData.append(key, value);
                    }
                }
                console.log('in hiracy buled', configurationData)
                return  await this.request('configuration/save', formData)

            }catch (error) {
                console.error('Error saving configuration:', error)
                return error.message
            }
        },
        async request(endpoint, formData=null, method = 'POST') {
            try {
                 const key = this.generateCacheKey(formData)
                // const savedData = this.gateLocal(key, formData)
                // if(savedData){
                //     console.log(savedData)
                //     return savedData;
                // }
                let response = []
                const token = this.organization.crf_token
                if(formData){
                     response = await fetch(endpoint, {
                        method: method,
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json, text/html',
                            'X-CSRF-TOKEN':token
                        }
                    });
                }
                else {
                    response = await fetch(endpoint, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token
                        }
                    });
                }
                console.log('Response status:', response.status);
                const contentType = response.headers.get('content-type') || '';
                const isJson = contentType.includes('application/json');
                const isHtml = contentType.includes('text/html');
                let result;
                if (isJson) {
                    result = await response.json();
                    //console.log('API JSON Response json:', result);
                    this.saveToLocal(key, formData, result, {
                        expires: Date.now() + (5 * 60 * 1000)
                    });
                    //console.log(result.viewData)
                    this.hierarchyData[result.type] = result.viewData
                    return result;
                } else if (isHtml) {
                    result = await response.text();
                    console.log('API HTML Response html:', result);
                } else {
                    console.warn('Unknown response type:', contentType);
                    result = await response.text();
                }

            }catch (e) {
                //alert(`error in fetching ${endpoint} ${e}`)
                return e;
            }
        },
        hierarchyDataBuilder(selected) {
            const organization_id = this.organization.organization_id;
            const name = this.hierarchyName[selected].name;
            const formData = new FormData();
            formData.append('organization_id', organization_id);
            formData.append('is_enabled', 0);
            formData.append('name', name);
            return formData;
        },
        positionDataBuild(selected, hierarchyId, positionableType) {
            const organization_id = this.organization.organization_id

            let type = 'executive';
            if (selected.includes('team')) {
                type = 'managerial';
            }
            const formData = new FormData();
            formData.append('organization_id', organization_id);
            formData.append('title', this.getName(selected));
            formData.append('type', type);
            formData.append('is_enabled', true);
            formData.append('positionable_type', positionableType);
            formData.append('positionable_id', hierarchyId);

            return formData;
        },
        async renderComponent(type, id) {
            const formData = new FormData();
            formData.append('type', type);
            formData.append('id', id);
            try {
                const response = await this.request('/render-component', formData);
                if (response.success) {
                    return response.html;
                } else {
                    console.error('Failed to render component:', response);
                    return this.getFallbackComponent(type);
                }
            } catch (error) {
                console.error('Error rendering component:', error);
                return this.getFallbackComponent(type);
            }
        },
        getFallbackComponent(type) {
            // Fallback HTML for each component type
            const fallbacks =  this.getFallbackHierarchyName()
            return fallbacks[type] || '<div>Component not available</div>';
        },
        async handelCeo(id){
            const button = document.getElementById('close-ceo')
            const departmentNumber = document.getElementById('num-departments').value
            const formData = new FormData()
            const renderData = new FormData()
            formData.append('number_of_departments', departmentNumber)
            formData.append('id', id)

            renderData.append('type', 'ceo');
            renderData.append('id', id);

            const key = this.generateCacheKey(renderData)
            const response = await this.request(`update-ceo/${id}`, formData)
            if(response){
                this.saveToLocal(key, renderData, response.response, {replaced: true, renderData:formData, replacedResponse: response})
                await this.updateForms()
            }

        },
        progressMonitor(element){
            const progressIcon = document.getElementById(element)
            const  icon = progressIcon.querySelector('span')
            incon.innerHTML = `<svg class="w-3.5 h-3.5 text-green-500 dark:text-green-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
                        </svg>`;
        },
        saveToLocal(key, formData, response, options) {
            try {
                const formDataObj = formData instanceof FormData ?
                    Object.fromEntries(formData.entries()) : formData;
                const data = {
                    formData: formDataObj,
                    response: response,
                    timestamp: Date.now(),
                    expires: options.expires || Date.now() + (5 * 60 * 1000),
                    replaced:options.replaced,
                    replacedData:options.replacedData,
                    replacedResponse:options.replacedResponse
                };
                localStorage.setItem(key, JSON.stringify(data));

                return true;
            } catch (error) {
                console.error(`Could not save data to localStorage for:`, error);
                return false;
            }
        },
        gateLocal(key){
            try {
                const item = localStorage.getItem(key);
                if (!item) return null;
                const data = JSON.parse(item);
                if (data.replaced && data.replacedData) {
                    return data.replacedResponse;
                }
                return data.response;

            } catch (error) {
                console.error('Failed to get from localStorage:', error);
                return null;
            }

        },
        isCacheExpired(cachedData) {
            if (!cachedData.timestamp) return true;
            const now = Date.now();
            const cacheAge = now - cachedData.timestamp;
            const maxAge = cachedData.expires || (5 * 60 * 1000);
            return cacheAge > maxAge;
        },
        clearCache(key) {
            localStorage.removeItem(key);
        },
        generateCacheKey(formData) {
            let dataString = '';
            if (formData instanceof FormData) {
                const entries = Array.from(formData.entries());
                // console.log(entries)
                entries.sort((a, b) => a[0].localeCompare(b[0]));
                dataString = JSON.stringify(entries);
                // console.log('sorted', dataString)
            } else if (typeof formData === 'object') {
                dataString = JSON.stringify(formData);
            } else {
                dataString = String(formData);
            }
            return `${this.hashString(dataString)}`;
        },
        hashString(str) {
            // Simple hash function for cache keys
            let hash = 0;
            for (let i = 0; i < str.length; i++) {
                const char = str.charCodeAt(i);
                hash = ((hash << 5) - hash) + char;
                hash = hash & hash; // Convert to 32-bit integer
            }
            return hash.toString();
        },
        serializeFormData(formData) {
            if (!(formData instanceof FormData)) {
                return formData;
            }
            const serialized = {
                _type: 'FormData',
                entries: []
            };
            for (const [key, value] of formData.entries()) {
                    serialized.entries.push({
                        key: key,
                        type: 'string',
                        value: value
                    });
            }

            return serialized;
        },
        async shearChUser(){
            const user_email = document.getElementById('user-email');
            this.loading = true
            this.users = [];
            if(this.query.trim() === ''){
                this.loading = false
                return;
            }
            clearTimeout(this.debounceTimeout);
            this.debounceTimeout = setTimeout(async () => {
              this.users =  await this.request(`/search-users?query=${this.query}`, null, 'GET')
                this.loading = false;
            }, 300);
        },
        async addCeoUser(user){
            try {
                const user_email = document.getElementById('user-email');
                user_email.value = user;
                const formData = new FormData();

                // Safely access nested properties
                const positionData = this.hierarchyData?.ceo?.position;

                if (positionData && typeof positionData === 'object') {
                    Object.entries(positionData).forEach(([key, value]) => {
                        if (value !== undefined && value !== null) {
                            formData.append(key, value.toString());
                        }
                    });
                    formData.append('user_id', user.id)
                }
                const result = await this.request('assignPosition', formData, 'POST')

                // Debug: Check FormData contents
                console.log('FormData entries:');
                for (const [key, value] of formData.entries()) {
                    console.log(`${key}: ${value}`);
                }

                // Only make request if we have data
                if (Array.from(formData.entries()).length > 0) {
                    //const result = await this.request(`assignPosition`, formData, 'POST');
                } else {
                    console.warn('No data to submit');
                }
            } catch (error) {
                console.error('Error in addCeoUser:', error);
            }
        },
        toggleCeo(event){
            const element = event
            if (!element) {
                console.warn("ceo-container not found");
                return;
            }
            if (window.innerWidth <= 640) {
                element.classList.toggle('hidden');
            }
        },
        buildHierarchyFollow(){

        },
        saveOffice(){
            const office =  JSON.parse(JSON.stringify(this.officeForm))
            const formData = new FormData();
            Object.entries(office).forEach(([key, value]) =>{
                formData.append(key, value.toString())
            })
            console.log(Object.fromEntries(formData), Object.values(this.hierarchyData))
        }
    }
}



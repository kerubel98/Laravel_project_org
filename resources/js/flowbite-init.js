import {initFlowbite} from "flowbite";

export function initFlowbiteWithHooks() {
    // First load
    if (document.readyState === 'complete') {
        initFlowbite();
    } else {
        document.addEventListener('DOMContentLoaded', () => initFlowbite());
    }
}
initFlowbiteWithHooks();

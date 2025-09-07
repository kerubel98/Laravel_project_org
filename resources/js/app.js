import './bootstrap';
import 'flowbite';
import { initFlowbiteWithHooks } from './flowbite-init';
import hierarchyBuilder from './organizationstting.js';


initFlowbiteWithHooks();

Alpine.data('hierarchyBuilder', hierarchyBuilder)






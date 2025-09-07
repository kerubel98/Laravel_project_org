@props([
    'index' => 0,        // display index (1-based)
    'arrayIndex' => 0,   // zero-based for input names
    'total' => 1,
    'isLast' => false
])
<div class="p-4 border border-gray-200 rounded-lg bg-gray-50 space-y-4 relative transform transition duration-300 ease-out opacity-0 translate-y-4 department-form">
    <span class="absolute top-2 right-3 text-sm font-semibold text-gray-600 counter">
        {{ $index }} / {{ $total }}
    </span>
    <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Department Name</label>
        <input type="text" name="departments[{{ $arrayIndex }}][name]" placeholder="e.g. HR" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 department-name">
    </div>
    <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Manager Name</label>
        <input type="text" name="departments[{{ $arrayIndex }}][manager]" placeholder="e.g. John Doe" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 department-manager">
    </div>
    <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Manager Email</label>
        <input type="email" name="departments[{{ $arrayIndex }}][email]" placeholder="e.g. john@example.com" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg  focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 department-email">
    </div>

    <div class="flex justify-between">
        <button type="button" class="prev-department-btn px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200
        rounded-lg  hover:bg-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-300" style="visibility: {{ $index === 1 ? 'hidden' : 'visible' }}">
            ← Previous
        </button>
        <button type="button" class="next-department-btn flex items-center px-4 py-2 text-sm font-medium text-white
                 bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 disabled:opacity-50"
                disabled>
            {{ $isLast ? 'Finish' : '+ Add Department' }}
        </button>
    </div>
</div>

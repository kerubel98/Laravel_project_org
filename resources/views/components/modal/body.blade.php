<div id="{{$id}}" tabindex="-1" class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-hidden
h-screen  max-h-full" aria-hidden="true" {{$attributes}}>
    <div class="relative w-full max-w-lg max-h-full bg-white rounded-lg shadow-lg my-auto h-screen flex flex-col items-center justify-center">
        <div class=" dark:bg-gray-700">
            <div class="flex items-center justify-between p-1 rounded-t dark:border-gray-600 absolute top-0 right-0 ">
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="{{$hide}}">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
        </div>
        <div class="p-2 md:p-5 flex w-full h-full items-center">
            {{$slot}}
        </div>
    </div>
</div>


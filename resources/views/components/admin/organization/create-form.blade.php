<form class="flex flex-col space-y-4 w-full h-full justify-center px-5" action="/organization/create" method="post" enctype="multipart/form-data">
    @csrf
    <div class="flex w-full ">
        <div class="flex items-center justify-between h-16 w-16 self-center" data-tooltip-target="tooltip-default">
            <label for="dropzone-file" class="flex flex-col items-center justify-center w-full  border-2 border-gray-300  rounded-lg cursor-pointer bg-gray-50  dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                <div class="flex flex-col items-center justify-center pt-5 pb-6 mx-w-32">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <input id="dropzone-file" type="file" class="hidden" name="logo"/>
            </label>
            <div id="tooltip-default" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg shadow-xs opacity-0 tooltip">
                Your Logo
                <div class="tooltip-arrow" data-popper-arrow></div>
            </div>
        </div>
        <div class="flex-1 px-3 self-end">
            <div class="flex items-end max-w-lg mx-auto">
                <div class="relative w-full self-center">
                    <input type="text" name="name" class="border-0 focus:border-b border-b-indigo-400 focus:outline-none focus:ring-0 focus:border-b-indigo-700 px-3 text-xl font-light w-full py-5" placeholder="Name Your Organization" />
                </div>
            </div>
        </div>
    </div>
    <div>
        <div class="w-full mb-4 border border-gray-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:border-gray-600">
            <div class="px-4 py-2 bg-white rounded-t-lg dark:bg-gray-800">
                <label for="comment" class="sr-only">Wright Short description</label>
                <textarea id="comment" rows="3" name="description" class="w-full px-0 text-sm text-gray-900 bg-white border-0 dark:bg-gray-800 focus:ring-0 dark:text-white dark:placeholder-gray-400" placeholder="Write short description of your organization"></textarea>
            </div>
        </div>
    </div>
    <div class="flex self-end items-center p-4 md:p-5 space-x-3 rtl:space-x-reverse   rounded-b dark:border-gray-600">
        <button  type="submit" class="text-white bg-indigo-500 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Creat</button>
    </div>
</form>

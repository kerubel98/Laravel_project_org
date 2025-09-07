<div class="w-full flex flex-row-reverse py-2 px-1.5 justify-between max-w-[230px] bg-white border border-gray-200
rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700" {{$attributes}}>
        <div class="flex justify-end">
            <x-livewire.admin.utility.menu.menu-button skidding="90" distance="30" position="bottom" :toggle="$toggle"
                                                       :id="$id"
                                                       buttonIcon='<svg
            class=w-5 h-5"
            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 3">
            <path d="M2 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Zm6.041 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM14 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Z"/>
            </svg>' />
            <div id="{{$toggle}}" class="z-10  hidden text-base list-none bg-white divide-y divide-gray-100
            rounded-lg shadow-sm w-44 dark:bg-gray-700">
                <ul class="py-2" aria-labelledby="{{$id}}">
                    <li>
                        <a href='organization/edit/{{$name->id}}' class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">Edit</a>
                    </li>
                    <li>
                        <a href='organization/export/{{$name->id}}' class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">Export Data</a>
                    </li>
                    <li>
                        <a href='organization/Delete/{{$name->id}}'  class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">Delete</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="flex items-center space-x-2" >
            <img class="w-10 h-10  rounded-full shadow-lg" src="{{asset('images/profile-picture-3.jpg')}}" alt="Bonnie image"/>
            <h5 class="mb-1 text-sm text-center font-medium text-gray-900 dark:text-white">{{$name->name}}</h5>
        </div>
</div>


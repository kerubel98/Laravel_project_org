<div class="flex flex-col w-full px-6 space-y-8">
    <div id="accordion-collapse-{{$owners->id}}" data-accordion="collapse-{{$owners->id}}" class="space-y-5 mt-10">
        <h2 id="accordion-collapse-heading-owner-{{$owners->id}}" class="font-bold">
            <button type="button" class="flex items-center space-x-2" data-accordion-target="#accordion-collapse-owner-body-{{$owners->id}}" aria-expanded="true" aria-controls="accordion-collapse-owner-body-{{$owners->id}}">
                <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                </svg>
                <span>Owner</span>
                <span>({{$owners->owner()->count()}})</span>
            </button>
        </h2>
        <div id="accordion-collapse-owner-body-{{$owners->id}}" class="hidden" aria-labelledby="accordion-collapse-heading-owner-{{$owners->id}}">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="p-4">
                        Name
                    </th>
                    <th scope="col" class="p-4">
                        Role
                    </th>
                </tr>
                </thead>
                <tbody class="w-full">
                <tr class="bg-white w-full border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 group">
                    <th scope="row" class="flex items-center group-hover:bg-gray-100 px-6 py-4 text-gray-900 whitespace-nowrap dark:text-white">
                        <img class="w-10 h-10 rounded-full" src="{{asset('images/profile-picture-1.jpg')}}" alt="Jese image">
                        <div class="ps-3">
                            <div class="text-base font-semibold">{{$owners->owner->name}}</div>
                            <div class="font-normal text-gray-500">{{$owners->owner->email}}</div>
                        </div>
                    </th>
                    <td class="w-4 p-4 group-hover:bg-gray-100">
                        owner
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <h2 id="accordion-collapse-heading-1" class="font-bold">
            <button type="button" class="flex items-center space-x-2" data-accordion-target="#accordion-collapse-body-1" aria-expanded="true" aria-controls="accordion-collapse-body-1">
                <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                </svg>
                <span>Members</span>
        <span>({{$users->count()}})</span>
            </button>
        </h2>
        <div id="accordion-collapse-body-1" class="hidden" aria-labelledby="accordion-collapse-heading-1">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="p-2">
                        Name
                    </th>
                    <th scope="col" class="p-2">
                        Role
                    </th>
                </tr>
                </thead>
                <tbody class="w-full">
                @foreach($users as $user)
                    <tr class="bg-white w-full border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 group">
                        <th scope="row" class="flex items-center px-6 py-4 text-gray-900 whitespace-nowrap dark:text-white group-hover:bg-gray-100">
                            <img class="w-10 h-10 rounded-full" src="{{asset('images/profile-picture-1.jpg')}}" alt="Jese image">
                            <div class="ps-3">
                                <div class="text-base font-semibold">{{$user->user->name}}</div>
                                <div class="font-normal text-gray-500">{{$user->user->email}}</div>
                            </div>
                        </th>
                        <td class="w-4 p-4 group-hover:bg-gray-100">
                            {{$user->role->name}}
                        </td>
                    </tr>
                @endforeach

                </tbody>
            </table>
        </div>
        <h2 id="accordion-collapse-heading-3" class="font-bold">
            <button type="button" class="flex items-center space-x-2" data-accordion-target="#accordion-collapse-body-3" aria-expanded="true" aria-controls="accordion-collapse-body-3">
                <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
                </svg>
                <span>Customers</span>
                <span>()</span>
            </button>
        </h2>
        <div id="accordion-collapse-body-3" class="hidden" aria-labelledby="accordion-collapse-heading-3">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="p-2">
                        Name
                    </th>
                    <th scope="col" class="p-2">
                        Role
                    </th>
                    <th scope="col" class="p-2">
                        From Organization
                    </th>
                </tr>
                </thead>
                <tbody class="w-full">
                @foreach($users as $user)
                    <tr class="bg-white w-full border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 group">
                        <th scope="row" class="flex items-center px-6 py-4 text-gray-900 whitespace-nowrap dark:text-white group-hover:bg-gray-100">
                            <img class="w-10 h-10 rounded-full" src="{{asset('images/profile-picture-1.jpg')}}" alt="Jese image">
                            <div class="ps-3">
                                <div class="text-base font-semibold">{{$user->user->name}}</div>
                                <div class="font-normal text-gray-500">{{$user->user->email}}</div>
                            </div>
                        </th>
                        <td class="w-4 p-4 group-hover:bg-gray-100">
                            {{$user->role->name}}
                        </td>
                        <td class="w-4 p-4 group-hover:bg-gray-100">
                            {{$user->organization()->name}}
                        </td>
                    </tr>
                @endforeach

                </tbody>
            </table>
        </div>
    </div>
</div>

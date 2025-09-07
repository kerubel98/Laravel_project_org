<div class="flex justify-between  items-center text-white" {{$attributes}}>
    <div class="flex space-x-2">
        <div class="px-2 flex gap-4 items-center">
            <img src="https://picsum.photos/40" class="object-contain rounded-full shadow-xl logo-image">
            <span class="font-bold">{{$organization->getInitialsAttribute()}}</span>
        </div>
        <div class="flex items-center space-x-4 py-2.5 ">
            @foreach($headerButtons as $button)
                <x-admin.organization.button-open  :tab="$button['tab']" :buttonName="$button['buttonName']"/>
            @endforeach
        </div>
    </div>
    <div  class="px-2 ">
        <div class="flex gap-3 px-2 items-center">
            <div  class="w-full rounded-full text-white">
                <x-modal.button class="group" target="addUser-{{$organization->id}}" toggle="addUser-{{$organization->id}}" {{$attributes}}>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-white group-hover:text-blue-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        <circle cx="17" cy="19" r="6" fill="#000" stroke="none" class="bg-indigo-500"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16v6m-3-3h6" stroke="#fff" stroke-width="2"/>
                    </svg>
                </x-modal.button>
            </div>
            <div  class="w-full rounded-full text-white">
                <button class="group"  @click="showContent('settings')">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-white group-hover:text-blue-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </button>
            </div>

        </div>
    </div>
</div>


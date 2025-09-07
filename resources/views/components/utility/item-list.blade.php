<div class="relative hidden rounded-r-x sm:hidden md:flex flex-col  mt-10 sm:w-full max-w-[250px] h-screen
overflow-y-auto space-y-10 ">
    <div class="sticky top-0 flex justify-between px-3 w-full bg-[#ebebeb]">
        {{$heading}}
        <div class="flex gap-1.5 text-black">
            <x-modal.button target="{{$heading}}" toggle="{{$heading}}" class="text-white bg-indigo-500 text-center rounded-full hover:bg-indigo-800 focus:ring-2 focus:ring-blue-300 font-medium text-sm px-2.5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </x-modal.button>
        </div>
    </div>
    <div class="flex flex-col items-center justify-center px-2 mt-6 space-y-4">
        {{$slot}}
    </div>
</div>
@if($heading === 'Organization')
    <x-modal.body id="{{$heading}}" hide="{{$heading}}">
        <x-admin.organization.create-form/>
    </x-modal.body>
@endif


<div class="flex flex-col space-y-2 relative " x-data="{ {{$dataVariable}}: '{{$defaultButton ?? null}}' }">
    <div class="flex items-center py-2 rounded-t-xl bg-indigo-500 px-1.5 sticky top-0 z-10">
        <div class="border-gray-200 px-1.5 border border-t-0 rounded-xl text-white flex py-4 w-full space-x-2">
            <button class="px-2 flex gap-4 items-center "@click="showSettings = false; activeContent = 'dashboard';" >
                <img src="https://picsum.photos/40" class="object-contain rounded-full shadow-xl logo-image">
                <span class="font-bold" >{{$name->getInitialsAttribute()}}</span>
            </button>
            <div class="flex items-center space-x-2 py-2">
                @foreach($buttonList as $button)
                    <x-utility.alpin.button :activeTab="$dataVariable" :tabName="$button['tabName']" :buttonName="$button['buttonName']"/>
                @endforeach
            </div>
        </div>
    </div>
    {{$slot}}
</div>


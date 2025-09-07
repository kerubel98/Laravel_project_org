<div class="">
    <button id="{{$id}}"
            data-dropdown-toggle="{{$toggle}}"
            data-dropdown-offset-distance="{{$distance}}"
            data-dropdown-offset-skidding="{{$skidding}}"
            data-dropdown-placement="{{$position}}"
            class="inline-flex items-center p-1 text-sm font-medium text-center text-gray-900 rounded-lg hover:bg-gray-100 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50 dark:bg-gray-800 dark:hover:bg-gray-700 dark:focus:ring-gray-600 group"  type="button">
        @if($buttonIcon)
            {!!$buttonIcon  !!}
        @elseif($image ?? false)
                <img class="w-6 h-6 rounded-full" src="{{$image}}" alt="user photo">
        @endif
    </button>
</div>

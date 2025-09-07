<li>
<a href="{{ $href }}" class="{{$itemStyle ?? 'flex w-full gap-4 px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white items-center group'}}">
        @if($icon)
            <span class="[&>svg]:group-hover:text-indigo-600 [&>svg]:dark:hover:bg-gray-500/20">
            {!! $icon !!}
            </span>
        @endif
        <span class="font-semibold font-sans place-content-baseline">{{$name}}</span>
    </a>
</li>

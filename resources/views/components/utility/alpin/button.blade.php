<button @click="{{$activeTab}} = {{$activeTab}} === '{{$tabName}}' ? '{{$tabName}}' : '{{$tabName}}'"
        class="text-sm font-light hover:underline hover:underline-offset-[29px] decoration-indigo-500"
        :class="{'underline underline-offset-[29px] decoration-indigo-500 font-bold': activeTab === '{{$tabName}}'}"
>
    @if($buttonIcon)
        {!! $buttonIcon !!}
    @endif
    @if($buttonName)
        {{$buttonName}}
    @endif
</button>

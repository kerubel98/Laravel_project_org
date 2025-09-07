@props(
['class'=>'text-white bg-indigo-500 text-center hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800']
)
<button
    data-modal-target="{{$target}}"
    data-modal-toggle="{{$toggle}}"
    {{$attributes->merge(
        [
            'class'=>$class
        ]
    )}}
>
    {{$slot}}
</button>

@php
    use Illuminate\Support\Js;
    $navigations = [
        ['tab'=>2, 'buttonName'=>'dashboard'],
        ['tab'=>3, 'buttonName'=>'units'],
        ['tab'=>4, 'buttonName'=>'employs'],
    ];
    $orgSelected = $organizations->first() ?? null
@endphp
<x-layouts.app title="organization" :organizations="$organizations">
    @csrf
    @if($organizations->isNotEmpty())
        <x-utility.item-list heading="Organization">
            @foreach($organizations as $org)
                <div class="w-full" type="button">
                    <x-utility.organization-card :name="$org" toggle="{{'toggle'.$org->id}}" id="{{'buttonId'.$org->id}}" value="{{$org}}" onclick="handleClick({{Js::from($org)}}, {{Js::from($navigations)}})" />
                </div>
            @endforeach
        </x-utility.item-list>
    @endif
    @if($organizations->isEmpty())
        <x-content>
            <x-admin.organization.create/>
        </x-content>
    @else
        <x-content>
            <div id="badge-container" class="">
                <x-admin.organization.show :organization="$orgSelected" :navigations="$navigations"/>
            </div>
        </x-content>
    @endif
</x-layouts.app>
@if(session('created'))
    <div class="absolute top-12 right-11 p-5 border bg-green-400 rounded-xl text-center text-white animate-bounce-fade">
        {{session('created')}}
    </div>
@endif
<script>
    function handleClick(org, nav) {
        let token;
        token = document.querySelector('input[name="_token"]').value;
        const formData = {
            organization: org,
            navigations:nav,
            _token:token
        };
        fetch(`/organization-show`, {
            type: 'post',
            method:'post',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify(formData)
        }).then(response => {
            if (!response.ok)
                throw new Error('Network response was not ok');
            return response.text();
        }).then(data => {
                document.getElementById('badge-container').innerHTML = data;
            })
    }

</script>

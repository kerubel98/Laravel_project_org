
<div class="w-full">
    <x-livewire.admin.utility.menu.menu-button :id="$id" :toggle="$toggle" :buttonIcon="$manuIcon" :image="$image"/>
    <div id="{{$toggle}}" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-lg w-44 dark:bg-gray-700 dark:divide-gray-600">
       <x-livewire.admin.utility.menu.menu-list :id="$id" :menus="$menus"/>
    </div>
</div>



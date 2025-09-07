<div class="w-full">
    <x-livewire.admin.utility.menu.menu-button
        :id="$id"
        :toggle="$toggle"
        :buttonIcon="$menuIcon"
        :image="$image"
        :distance="$distance"
        :skidding="$skidding"
        :position="$position"/>
    <div id="{{$toggle}}" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-lg w-44 dark:bg-gray-700 dark:divide-gray-600">
        <x-livewire.admin.utility.menu.menu-list
            :id="$id"
            :menus="$menus"
            :listStyle="$listStyle"
            :itmStyle="$itemStyle"
        />
    </div>
</div>

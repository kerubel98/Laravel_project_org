<ul class="{{$listStyle ?? 'py-2 text-sm text-gray-700 dark:text-gray-200 bg-gray-50 rounded-xl'}}" aria-labelledby="{{$id}}">
    @foreach($menus as $menu)
        <x-livewire.admin.utility.menu.menu-item
            :href="$menu['link']"
            :name="$menu['name']"
            :icon="$menu['icon'] ?? ''"
            :key="$menu['name'].$loop->index" />
    @endforeach
</ul>

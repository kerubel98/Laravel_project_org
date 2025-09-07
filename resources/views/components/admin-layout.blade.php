<x-livewire.admin.partials.side-nav/>
<div class="w-full flex flex-col gap-1.5 relative ">
        <x-livewire.admin.partials.top-nav/>
        <main class="flex w-full mt-6 gap-1 pr-1.5">
            {{ $slot }}
        </main>
</div>



<div class=" w-full h-full rounded-xl flex justify-between items-center px-2 gap-8">
    <div class="max-w-80 flex flex-col space-y-8 px-8">
        <h1 class="text-black text-2xl font-bold">Build your Organization</h1>
        <p class="text-sm ">Bring your community together in one place to plan events, stay organised and get more done.</p>
        <x-modal.button>Creat your Own</x-modal.button>
    </div>
    <div class="h-full flex items-center">
        <img src="https://picsum.photos/600/400" class="object-cover w-full h-96 rounded-lg items-center">
    </div>
</div>
<x-modal.body>
    <x-admin.organization.create-form/>
</x-modal.body>

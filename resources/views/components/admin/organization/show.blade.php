@php
$buttons = [
    ['tabName'=>'organization', 'buttonName'=>'organization'],
    ['tabName'=>'unit', 'buttonName'=>'unit'],
    ['tabName'=>'user', 'buttonName'=>'User'],
    ['tabName'=>'mailbox', 'buttonName'=>'mailbox'],
    ['tabName'=>'service', 'buttonName'=>'service'],
    ['tabName'=>'customers', 'buttonName'=>'customer'],
];
@endphp

<div class="relative">
    <div  x-data="{
            activeContent: 'dashboard',
            showSettings: false,
              showContent(content) {
                if (content === 'settings') {
                  this.showSettings = true;
                  this.activeContent = null;
                } else {
                  this.showSettings = false;
                  this.activeContent = content;
                }
              }
            }">
        <div class="flex flex-col bg-indigo-500/90 py-2 px-1.5 sticky top-0 z-10 " x-show="!showSettings" >
            <div class="py-4 space-y-4  border-gray-200 top-0 z-10 border border-t-0 rounded-xl px-3 text-white">
                <x-admin.organization.header-open :headerButtons="$navigations" :organization="$organization"/>
            </div>
        </div>
        <x-admin.organization.pages.dashborad/>
        <x-admin.organization.pages.unit :units="$organization->ownedGroups"/>
        <x-admin.organization.pages.employ/>
        <x-admin.organization.pages.settings
            :name="$organization"
            :link="$navigations"
            :buttonList="$buttons"
            dataVariable="activeTab"
            defaultButton="organization"/>
    </div>
    <x-modal.body id="addUser-{{$organization->id}}" hide="addUser-{{$organization->id}}">
        <div class="p-4 md:p-5 w-full h-full">
            <form class="space-y-4 flex flex-col justify-between h-full" action="#">

                <div class="space-y-10">
                    <div>
                        <h1 class="font-bold text-2xl">Invite Members to your organization</h1>
                        <p>type email or name of the individual you went to add</p>
                    </div>
                    <div>
                        <input type="email" name="email" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="name@company.com" required />
                    </div>
                </div>
                <button type="submit" class="w-65 text-white bg-indigo-500 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 self-end">invite</button>
            </form>
        </div>
    </x-modal.body>
</div>


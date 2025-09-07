<div x-show="showSettings" x-transition>
    <x-admin.organization.setting
        :name="$organization"
        :link="$link"
        :buttonList="$buttonList"
        :dataVariable="$dataVariable"
        :defaultButton="$defaultButton"
    >
        <x-utility.alpin.display-content dataVariable="activeTab" tab="user" class="w-full p-2">
            <x-admin.organization.setting.user-setting :users="$organization->memberships" :owners="$organization" />
        </x-utility.alpin.display-content>
        <x-utility.alpin.display-content dataVariable="activeTab" tab="mailbox">
            <x-admin.organization.setting.mailbox-setting :users="$organization->memberships" :org="$organization"/>
        </x-utility.alpin.display-content>
        <x-utility.alpin.display-content dataVariable="activeTab" tab="service">
            <span class="text-black"> mailbox setting</span>
        </x-utility.alpin.display-content>
        <x-utility.alpin.display-content dataVariable="activeTab" tab="organization">
            <x-admin.organization.setting.organization-setting :organization="$organization"/>
        </x-utility.alpin.display-content>
        <x-utility.alpin.display-content dataVariable="activeTab" tab="unit">
            <x-admin.organization.setting.unit-setting/>
        </x-utility.alpin.display-content>
    </x-admin.organization.setting>
</div>

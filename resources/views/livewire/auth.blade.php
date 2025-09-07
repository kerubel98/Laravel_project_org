<div class="py-12 w-full">
    <div class="min-w-[500px] mx-auto sm:px-6 lg:px-8 flex justify-center">
        <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg w-[450px] rounded-xl">
            <div class="p-6 bg-white border-b border-gray-200 rounded-xl flex flex-col">
                @if($showRegister)
                    @livewire('auth-register')
                    <button wire:click="showLoginForm" class="text-indigo-600 mt-4">
                        Already have an account? Login
                    </button>
                @else
                    @livewire('auth-login')
                    <button wire:click="showRegisterForm" class="text-indigo-600 mt-4">
                        Need an account? Register
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>


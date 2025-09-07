
<div class="flex flex-col justify-center items-center w-full p-3 space-y-5">
    <div class="w-52 flex justify-center flex-col items-center">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-32 text-center">
        @if($emailSubmitted)
            <span class="text-xl text-center mt-5">Welcome, {{ $emailToDisplay }}</span>
        @else
            <span class="text-xl text-center mt-5">Sign In</span>
        @endif
    </div>

    <form wire:submit.prevent="{{ $emailSubmitted ? 'login' : 'submitEmail' }}" class="max-w-sm mx-auto w-full mt-3 flex flex-col space-y-3">
        @if($emailSubmitted)
            <div class="mb-5">
                <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your password</label>
                <input
                    wire:model="password"
                    type="password"
                    id="password"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    required
                />
                <a href="#" class="text-sm text-indigo-600">forget password ?</a>
            </div>
            <div class="items-start mb-5">
                <div class="flex items-center h-5">
                    <input
                        wire:model="remember"
                        id="remember"
                        type="checkbox"
                        class="w-4 h-4 border border-gray-300 rounded-sm bg-gray-50 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800"
                    />
                </div>
                <label for="remember" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Remember me</label>
            </div>
            <button type="submit" class="text-white bg-indigo-500 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Sign In
            </button>
        @else
            <div class="mb-5 space-y-2">
                <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your email</label>
                <input
                    wire:model="email"
                    type="email"
                    id="email"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-gray-700 dark:border-indigo-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="name@flowbite.com"
                    required
                />
                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="text-white bg-indigo-500 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                {{$buttontext}}
            </button>
        @endif
    </form>
</div>

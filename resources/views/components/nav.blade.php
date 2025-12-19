<nav class="bg-white shadow-lg border-gray-200 dark:bg-gray-900">
    <div class="max-w-screen-xl flex flex-wrap items-center mx-auto p-4">
        <div class="flex items-center">
            <div class="mr-2">
                <x-drawer>
                <li class="my-2 cursor-pointer font-semibold">
                        <a href="{{route('home')}}">
                            Home
                        </a>
                    </li>
                    {{ $slot }}
                </x-drawer>
            </div>
            <span class="text-xl font-semibold dark:text-white">
                {{ Auth::user()->levelUser }}
            </span>
            <div class="mx-auto"></div>
            <button type="button" class="flex text-sm bg-gray-800 rounded-full md:me-0 focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600" id="dropdownDefaultButton" data-dropdown-toggle="dropdown">
                <img class="w-8 h-8 rounded-full" src="/image/{{ Auth::user()->image }}" alt="user photo">
            </button>
            <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">
            <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownDefaultButton">
                <li>
                    <a href="/" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Dashboard</a>
                </li>
                <li>
                    <a href="{{route('actionlogout')}}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Sign out</a>
                </li>
            </ul>
        </div>
        </div>
    </div>
</nav>
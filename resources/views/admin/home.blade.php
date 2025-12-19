<x-layout>
    <x-slot:title>admin</x-slot:title> 
    <nav class="bg-white shadow-lg border-gray-200 dark:bg-gray-900">
        <div class="max-w-screen-xl flex flex-wrap items-center mx-auto p-4">
            <div class="flex items-center">
                <div class="mr-2">
                    <x-drawer>
                        <li class="my-2 cursor-pointer font-semibold">
                            <a href="{{route('admin')}}">
                                Home
                            </a>
                        </li>
                        @foreach ($navItems as $nav)
                            <li class="my-2 cursor-pointer font-semibold">
                                <a href="{{$nav['path']}}">
                                    {{$nav['text']}}
                                </a>
                            </li>
                        @endforeach
                    </x-drawer>
                </div>
                <span class="text-xl font-semibold dark:text-white capitalize">
                    {{ Auth::user()->levelUser }}
                </span>
                <div class="mx-auto"></div>
                <button type="button" class="flex text-sm bg-gray-800 rounded-full md:me-0 focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600" id="dropdownDefaultButton" data-dropdown-toggle="dropdown">
                    <img class="w-8 h-8 rounded-full" src="/image/{{ Auth::user()->image }}" alt="user photo">
                </button>
                <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">
                <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownDefaultButton">
                    <li>
                        <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Dashboard</a>
                    </li>
                    <li>
                        <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Settings</a>
                    </li>
                    <li>
                        <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Earnings</a>
                    </li>
                    <li>
                        <a href="{{route('actionlogout')}}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Sign out</a>
                    </li>
                </ul>
            </div>
            </div>
        </div>
    </nav>
    <div class="m-3">
        <div class="mx-3">
            <p class="text-justify">
                Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sunt soluta eaque reprehenderit aspernatur deserunt quas, impedit at asperiores placeat, eveniet cumque numquam libero mollitia voluptate maiores vero dolores ex sed, tenetur praesentium iusto! Perspiciatis amet nulla ad consectetur ipsum maiores quis impedit ratione? Necessitatibus nostrum voluptatum animi eius soluta et dolor eveniet esse accusantium est maiores autem numquam tempore ullam, cupiditate molestiae odio adipisci temporibus possimus labore porro! Facilis tempora nisi adipisci eligendi! Possimus voluptatem odit accusantium voluptate ex, fuga quod reiciendis quaerat recusandae dignissimos cumque quas tenetur inventore laudantium quidem a explicabo ipsam consequuntur nostrum, magnam adipisci. Pariatur, commodi?
            </p>
        </div>
    </div>
</x-layout>
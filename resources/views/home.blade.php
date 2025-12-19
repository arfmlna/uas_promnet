<x-layout>
<x-slot:title>mahasiswa</x-slot:title>
    <x-nav>
        @foreach ($navItems as $nav)
            <li class="my-2 cursor-pointer font-semibold">
                <a href="{{$nav['path']}}">
                    {{$nav['text']}}
                </a>
            </li>
        @endforeach
    </x-nav>
    <div class="m-3">
        <div class="mx-3">
            <div class="h-[70vh] w-[90vw] flex items-center justify-center">
                <h1 class="text-4xl text-center uppercase my-4 font-extrabold from-black to-slate-500 bg-clip-text text-transparent bg-gradient-to-tr gradien">
                    Welcome - {{Auth::user()->name}}
                </h1>
            </div>
        </div>
    </div>
</x-layout>
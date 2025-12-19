<x-layout>
    <x-slot:title>Detail Lokasi</x-slot:title>
        <!-- <input type="hidden" id="latitudeku" value="{{$data->latitude}}">
        <input type="hidden" id="longitudeku" value="{{$data->longitude}}"> -->
        <!-- <div id="lokasiku" class="w-screen h-screen"></div> -->
        <embed class="w-screen h-screen" src="http://maps.google.com/maps?q={{$data->latitude}},{{$data->longitude}}&z=90&output=embed"></embed>
</x-layout>

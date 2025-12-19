<x-layout>
    <x-slot:title>{{ Auth::user()->levelUser }}</x-slot:title>
    <div class="m-3">
        <div class="mx-3">
        <div class="flex justify-center items-center w-full" style="height: calc(100vh - 100px);">
            <div class="w-full mx-auto bg-white p-6 rounded-lg shadow-md"> 
                <div class="font-semibold p-5 flex justify-between">
                    <h1 style="font-size: 25px;">Detail Nilai Mahasiswa</h1>
                    <button class="px-3 py-1 rounded-md" id="savePdf" style="background-color: green;">save</button>
                </div>
                @foreach ($users as $user) 
                <div class="mb-6 p-4 border border-gray-200 rounded-lg bg-gray-50"> 
                    <h2 class="text-xl font-bold text-gray-800 my-10" style="margin: 10px 0px;">
                        {{ $user->mahasiswa ? $user->mahasiswa->name : 'Mahasiswa tidak ditemukan' }}
                    </h2> 
                    <table>
                        <tr class="text-gray-600">
                            <td style="width: 200px;"><strong>NIM</strong></td>
                            <td>: {{ $user->mahasiswa ? $user->mahasiswa->no_identitas : '-' }}</td>
                        </tr>
                        <tr class="text-gray-600">
                            <td style="width: 200px;"><strong>DPM</strong></td> 
                            <td>: {{ $user->dpm ? $user->dpm->name : 'DPM tidak ditemukan' }}</td>
                        </tr> 
                        <tr class="text-gray-600">
                            <td style="width: 200px;"><strong>Nilai</strong></td> 
                            <td>: {{ $user->nilai }}</td>
                        </tr> 
                        <tr class="text-gray-600">
                            <td style="width: 200px;"><strong>Feedback</strong></td> 
                            <td>: {{ $user->umpan_balik }}</td>
                        </tr> 
                    </table> 
                @endforeach 
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('savePdf').addEventListener('click', () => {
            window.print()
        })
    </script>
</x-layout>
<x-layout>
    <x-slot:title>{{ Auth::user()->levelUser }}</x-slot:title>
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
        <div class="mx-3 mt-12">
            <!-- Modal toggle -->
            <button data-modal-target="default-modal" data-modal-toggle="default-modal" class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-5" type="button" onclick="openModal('create')">
                <i class="fa-solid fa-plus fa-beat"></i>
            </button>            
        
            <!-- create modal -->
            <div id="default-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative p-4 w-full max-w-6xl max-h-full">
                    <!-- Modal content -->
                    <form method="post" action="" id="formResume" class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <!-- Modal header -->
                        @csrf {{ csrf_field() }} 
                        <div id="methodPlaceholder"></div>
                        <div id="inputHidden"></div>
                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                Pembayaran
                            </h3>
                            <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="default-modal">
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <!-- Modal body -->
                        <div class="p-4 md:p-5 space-y-4">
                            <div id="labelMhs">
                                <label for="mhs" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Mahasiswa</label>
                                <select id="mhs" name="mhs" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">                                
                                    <option selected>Selected</option>
                                    @foreach ($user as $user)
                                        @if ($user->levelUser == "mahasiswa")
                                            <option value="{{$user->id}}">{{$user->name}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div id="labelPeriode">
                                <label for="periode" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Periode</label>
                                <select id="periode" name="periode" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">                                
                                    <option selected>Selected</option>
                                    @foreach ($periode as $periode)
                                        @if ($periode->status == true)
                                            <option value="{{$periode->id}}">{{$periode->name}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div id="labelRekening">
                                <label for="rekening" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Rekening</label>
                                <select id="rekening" name="rekening" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">                                
                                    <option selected>Selected</option>
                                    @foreach ($rekening as $rekening)
                                        @if (!$rekening->nomor_rekening == "")
                                            <option value="{{$rekening->id}}">{{$rekening->nomor_rekening}} - {{$rekening->user->name}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="">
                                <label for="pembayaran" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah Pembayaran</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 start-0 top-0 flex items-center ps-3.5 pointer-events-none">
                                        <i class="fa-solid fa-file-invoice fa-flip"></i>
                                        </div>
                                        <input type="number" id="pembayaran" name="pembayaran" class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 cursor-not-allowed" placeholder="Masukan Jumlah Pembayaran..." value="1000000" readonly/>
                                    </div>
                                    {{$errors->first('pembayaran')}}
                            </div>
                        </div>
                        <!-- Modal footer -->
                        <div class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                            <button data-modal-hide="default-modal" type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
                            <button data-modal-hide="default-modal" type="reset" class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">Reset</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- table -->
            <table id="export-table">
                    <thead>
                        <tr>
                            <th>
                                <span class="flex items-center">
                                    No
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                    </svg>
                                </span>
                            </th>
                            <th>
                                <span class="flex items-center">
                                    Name
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                    </svg>
                                </span>
                            </th>
                            <th>
                                <span class="flex items-center">
                                    Periode
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                    </svg>
                                </span>
                            </th>                            
                            <th>
                                <span class="flex items-center">
                                    No. Rekening
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                    </svg>
                                </span>
                            </th>                            
                            <th>
                                <span class="flex items-center">
                                    Jumlah Pembayaran
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                    </svg>
                                </span>
                            </th>                            
                            <th data-type="date" data-format="YYYY/DD/MM">
                                <span class="flex items-center">
                                    Tanggal Pembayaran
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                    </svg>
                                </span>
                            </th>
                            <th>
                                <span class="flex items-center">
                                    Status
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                    </svg>
                                </span>
                            </th>
                            <th data-type="date" data-format="YYYY/DD/MM">
                                <span class="flex items-center">
                                Created
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                    </svg>
                                </span>
                            </th>
                            <th data-type="date" data-format="YYYY/DD/MM">
                                <span class="flex items-center">
                                Updated
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                    </svg>
                                </span>
                            </th>
                            <th>
                                <span class="flex items-center">
                                    Action
                                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                                    </svg>
                                </span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $counter = 1;
                        @endphp
                        @foreach ($data as $data)  
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 cursor-pointer">
                            <td class="font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $counter++ }}
                            </td>
                            <td class="font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $data->user->name }}
                            </td>
                            <td class="font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $data->periode->name }}
                            </td>
                            <td class="font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $data->rekening->nomor_rekening }}
                            </td>
                            <td class="font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $data->jml_pembayaran }}
                            </td>
                            <td>{{ $data->tanggal_pembayaran }}</td>
                            <td class="font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                <form action="{{route('pembayaran.changeStatus', $data->id)}}" id="changeStatus" method="post">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="changeId" value="{{$data->id}}" hidden>
                                    <select onchange="this.form.submit()" id="status" name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-32 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                        <option value="1" {{$data->status ? 'selected' : ''}}>
                                            Lunas
                                        </option>
                                        <option value="0" {{!$data->status ? 'selected' : ''}}>
                                            Belum Lunas
                                        </option>
                                    </select>
                                </form>
                            </td>
                            <td>{{ $data->created_at }}</td>
                            <td>{{ $data->updated_at }}</td>
                            <td>
                                <button id="dropdownDefaultButton-{{$data->id}}" data-dropdown-toggle="dropdown-{{$data->id}}" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" type="button">Act</button>
                                <div id="dropdown-{{$data->id}}" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">
                                    <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownDefaultButton-{{$data->id}}">
                                        <li>
                                            <button id="default-modal" data-modal-target="default-modal" data-modal-toggle="default-modal" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white" type="button"  data-user-id="{{$data->id}}" onclick="openModal('edit', '{{$data->id}}')">
                                                <i class="fa-solid fa-pen-to-square fa-beat-fade"></i> 
                                                Edit
                                            </button>
                                        </li>
                                        <li>
                                            <form action="{{route('pembayaran.delete', $data->id)}}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                    <i class="fa-solid fa-trash fa-shake"></i>
                                                    Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
            </table>
            <!-- table end -->

        </div>
    </div>
    <script>
        const form = document.getElementById('formResume')
        const inputHidden = document.getElementById('inputHidden')
        var input = document.createElement('input');
        var methodPlaceholder = document.getElementById('methodPlaceholder')
        input.id = 'edit_id'; 
        input.name = 'edit_id';
        input.hidden = true;
        
        function openModal(action, id = null){
            id = parseInt(id)
            if (action == 'edit') {
                form.action = "{{route('pembayaran.edit', "+ id +")}}"
                methodPlaceholder.innerHTML = '@method("PUT")'
                inputHidden.appendChild(input)
                fetch(`/pembayaran_specific/${id}`)
                .then(response => response.json()) 
                .then(data => { 
                    document.getElementById('edit_id').value = data.id
                });
            } else if (action == 'create') {
                form.action = "{{route('pembayaran.create')}}"
                methodPlaceholder.innerHTML = '@method("POST")'
                if (document.getElementById('edit_id')) { 
                    document.getElementById('edit_id').remove();
                    }
                }
            }
    </script>
</x-layout>
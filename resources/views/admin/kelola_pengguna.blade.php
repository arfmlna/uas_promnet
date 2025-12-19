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
                <span class="text-xl font-semibold dark:text-white">
                    {{ Auth::user()->levelUser }}
                </span>
                <div class="mx-auto"></div>
                <button type="button" class="flex text-sm bg-gray-800 rounded-full md:me-0 focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600" id="dropdownDefaultButton" data-dropdown-toggle="dropdown">
                    <img class="w-8 h-8 rounded-full" src="/image/{{Auth::user()->image}}" alt="user photo">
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
        <div class="mx-3 mt-10">
            <!-- modal create -->
            <!-- Modal toggle -->
            <button data-modal-target="createModal" data-modal-toggle="createModal" class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-7" type="button">
                <i class="fa-solid fa-plus fa-beat"></i>
            </button>
            <!-- Modal toggle end-->
            <!-- Main modal -->
            <div id="createModal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative p-4 w-full max-w-md max-h-full">
                    <!-- Modal content -->
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <!-- Modal header -->
                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                Tambah Pengguna 
                            </h3>
                            <button type="button" class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="createModal">
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <!-- Modal body -->
                        <div class="p-4 md:p-5">
                            <form class="space-y-4" action="{{route('kelola_pengguna')}}" method="post" enctype="multipart/form-data">
                                @csrf {{ csrf_field() }}
                                <div>
                                    <label for="no_identitas" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">No. Identitas</label>
                                    <input type="no_identitas" name="no_identitas" id="no_identitas" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="XXXXXXXXXXX" required />
                                    <x-errorText>{{$errors->first('no_identitas')}}</x-errorText>
                                </div>
                                <div>
                                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name</label>
                                    <input type="name" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="Jane Doe" required />
                                    <x-errorText>{{$errors->first('name')}}</x-errorText>
                                </div>
                                <div>
                                    <label for="username" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Username</label>
                                    <input type="username" name="username" id="username" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="Jhon" required />
                                    <x-errorText>{{$errors->first('username')}}</x-errorText>
                                </div>
                                <div>                                    
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="file_input">Upload file</label>
                                    <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" aria-describedby="file_input_help" id="file_input" type="file" name="imageUser">
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_help">SVG, PNG, JPG (MAX. 2mb).</p>
                                    <x-errorText>{{$errors->first('imageUser')}}</x-errorText>
                                </div>
                                <div>
                                    <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your email</label>
                                    <input type="email" name="email" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="name@company.com" required />
                                    <x-errorText>{{$errors->first('email')}}</x-errorText>
                                </div>
                                <div>
                                    <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your password</label>
                                    <input type="password" name="password" id="password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" required />
                                    <x-errorText>{{$errors->first('password')}}</x-errorText>
                                </div>
                                <div>
                                <label for="countries" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Select an option</label>
                                <select name="levelUser" id="countries" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    <option selected value="mahasiswa">Mahasiswa</option>
                                    <option value="gpl">GPL</option>
                                    <option value="panitia plp">Panitia PLP</option>
                                    <option value="dpl">DPL</option>
                                    <option value="wakasek">Wakasek</option>
                                    <option value="dekan">Dekan</option>
                                    <option value="ketua prodi">Ketua Prodi</option>
                                    <option value="admin">Admin</option>
                                </select>
                                <x-errorText>{{$errors->first('levelUser')}}</x-errorText>
                                </div>
                                <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div> 
            <!-- Main modal end -->
            <!-- modal create end -->

            <!-- modal edit -->
            <!-- @if (request()->routeIs('kelola_pengguna')) -->
            <div id="editModal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative p-4 w-full max-w-md max-h-full">
                    <!-- Modal content -->
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <!-- Modal header -->
                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                Edit Pengguna 
                            </h3>
                            <button type="button" class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="editModal">
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <!-- Modal body -->
                        <div class="p-4 md:p-5">
                            <form class="space-y-4" action="{{route('kelola_pengguna.update')}}" method="post" enctype="multipart/form-data">
                                @csrf {{ csrf_field() }}
                                @method('PUT')
                                <input type="number" name="edit_id" id="edit_id" hidden>
                                <div>
                                    <label for="edit_no_identitas" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">No. Identitas</label>
                                    <input type="edit_no_identitas" name="edit_no_identitas" id="edit_no_identitas" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="XXXXXXXXXXX" required />
                                    <x-errorText>{{$errors->first('edit_no_identitas')}}</x-errorText>
                                </div>
                                <div>
                                    <label for="edit_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name</label>
                                    <input type="edit_name" name="edit_name" id="edit_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="Jane Doe" required />
                                    <x-errorText>{{$errors->first('edit_name')}}</x-errorText>
                                </div>
                                <div>
                                    <label for="edit_username" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Username</label>
                                    <input type="edit_username" name="edit_username" id="edit_username" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="Jhon" required />
                                    <x-errorText>{{$errors->first('edit_username')}}</x-errorText>
                                </div>
                                <div>                                    
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="edit_imageUser">Upload file</label>
                                    <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" aria-describedby="file_input_help" id="edit_imageUser" type="file" name="edit_imageUser">
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_help">SVG, PNG, JPG (MAX. 2mb).</p>
                                    <x-errorText>{{$errors->first('edit_imageUser')}}</x-errorText>
                                </div>
                                <div>
                                    <label for="edit_email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your email</label>
                                    <input type="edit_email" name="edit_email" id="edit_email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="name@company.com" required />
                                    <x-errorText>{{$errors->first('edit_email')}}</x-errorText>
                                </div>
                                <div>
                                    <label for="edit_password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your password</label>
                                    <input type="password" name="edit_password" id="edit_password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" required />
                                    <x-errorText>{{$errors->first('edit_password')}}</x-errorText>
                                </div>
                                <div>
                                <label for="edit_levelUser" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Select an option</label>
                                <select name="edit_levelUser" id="edit_levelUser" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    <option value="mahasiswa">Mahasiswa</option>
                                    <option value="gpl">GPL</option>
                                    <option value="panitia plp">Panitia PLP</option>
                                    <option value="dpl">DPL</option>
                                    <option value="wakasek">Wakasek</option>
                                    <option value="dekan">Dekan</option>
                                    <option value="ketua prodi">Ketua Prodi</option>
                                    <option value="admin">Admin</option>
                                </select>
                                <x-errorText>{{$errors->first('edit_levelUser')}}</x-errorText>
                                </div>
                                <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div> 
            <!-- @endif -->
            <!-- modal edit end -->
            <!-- table -->
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg p-5">
                <table id="export-table" class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                Username/Email
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Name
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Role
                            </th>
                            <th scope="col" class="px-6 py-3 text-center">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $users)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <th scope="row" class="flex items-center px-6 py-4 text-gray-900 whitespace-nowrap dark:text-white">
                                    <img class="w-10 h-10 rounded-full" src="image/{{$users->image}}" alt="Jese image">
                                    <div class="ps-3">
                                        <div class="text-base font-semibold">{{$users->username}}</div>
                                        <div class="font-normal text-gray-500">{{$users->email}}</div>
                                    </div>  
                                </th>
                                <td class="px-6 py-4">
                                    {{$users->name}}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        {{$users->levelUser}}
                                    </div>
                                </td>
                                <td class="px-6 py-4 flex gap-2 justify-center">
                                    <button id="btnEditModal" data-modal-target="editModal" data-modal-toggle="editModal" class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mb-7" type="button"  data-user-id="{{$users->id}}" onclick="openModal('{{ $users->id }}')">
                                        <i class="fa-solid fa-pen-to-square fa-fade"></i>
                                    </button>
                                    <form action="{{route('kelola_pengguna.delete', $users->id)}}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-10 block py-2.5 px-5 bg-red-600 text-white rounded-md">
                                            <i class="fa-solid fa-trash fa-shake"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!--  -->
            <!-- table end -->
             <script>
                function openModal(id){
                    id = parseInt(id)
                    fetch(`/userSpecification/${id}`)
                        .then(response => response.json()) 
                        .then(data => { 
                            document.getElementById('edit_id').value = data.id
                            document.getElementById('edit_no_identitas').value = data.no_identitas; 
                            document.getElementById('edit_name').value = data.name; 
                            document.getElementById('edit_username').value = data.username; 
                            // document.getElementById('edit_imageUser').value = data.imageUser; 
                            document.getElementById('edit_email').value = data.email; 
                            // document.getElementById('edit_password').value = data.password; 
                            // document.getElementById('edit_LevelUser').value = data.levelUser; 
                    });
                }
             </script>
        </div>
    </div>
</x-layout>
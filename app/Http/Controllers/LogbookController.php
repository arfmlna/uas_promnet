<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogbookController extends Controller
{
    public $data = [];
    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;

        if ($levelUser == "admin") {
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.admin'));
            $Logbook = Logbook::with('user')->get();
        } 
        elseif($levelUser == "ketua prodi"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.kaprodi'));
            $Logbook = Logbook::with('user')->get();
        } 
        elseif($levelUser == "dekan"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.dekan'));
            $Logbook = Logbook::with('user')->get();
        } 
        elseif($levelUser == "wakasek"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.wakasek'));
            $Logbook = Logbook::with('user')->get();
        } 
        elseif($levelUser == "dpl"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.dpl'));
            $Logbook = Logbook::with('user')->get();
        } 
        elseif($levelUser == "panitia plp"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.panitia plp'));
            $Logbook = Logbook::with('user')->get();
        } 
        elseif($levelUser == "gpl"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.gpl'));
            $Logbook = Logbook::with('user')->get();
        } 
        elseif($levelUser == "mahasiswa"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.mahasiswa'));
            $Logbook = Logbook::where('user_id', Auth::user()->id)->get();
        } else {
            return view('login');
        }

        $this->data['logbook'] = $Logbook;
        return view('logbook', $this->data);
    }

    public function specific($id)
    {
        $Logbook = Logbook::find($id);
        return Response()->json($Logbook);   
    }

    public function show($id)
    {
        $Logbook = Logbook::find($id);
        $this->data['data'] = $Logbook;
        return view('text_detail', $this->data);
    }

    public function create(Request $request)
    {
        try {
            $validateData = $request->validate([
                'judul' => 'required|string|max:255', 
                'inputResume' => 'required|string'
            ]);

            Logbook::create([
                'judul' => $validateData['judul'],
                'deskripsi' => $validateData['inputResume'],
                'user_id' => Auth::user()->id,
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di Tambahkan');
            return redirect()->route('logbook');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di Tambahkan');
            return redirect()->route('logbook');
        }
    }

    public function edit(Request $request)
    {
        try {
            $Logbook = Logbook::find($request->input('edit_id'));
            
            $validateData = $request->validate([
                'judul' => 'required|string|max:255', 
                'inputResume' => 'required|string'
            ]);

            $Logbook->update([
                'judul' => $validateData['judul'],
                'deskripsi' => $validateData['inputResume'],
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di edit');
            return redirect()->route('logbook');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di edit');
            return redirect()->route('logbook');
        }
    }

    public function changeStatus(Request $request)
    {
        try {
            $Logbook = Logbook::find($request->input('changeId'));
            $validasiData = $request->validate([
                "status" => "required|boolean"
            ]);
            $Logbook->update([
                "validasi" => $validasiData['status']
            ]);
            sweetalert()->addSuccess('Status berhasil diubah');
            return redirect()->route('logbook');
        } catch (\Throwable $th) {
            sweetalert()->addError('Status gagal diubah');
            return redirect()->route('logbook');
        }
    }

    public function delete($id)
    {
        try {
            $Logbook = Logbook::find($id);
            $Logbook->delete();
            sweetalert()->addSuccess('Data berhasil dihapus');
            return redirect()->route('logbook');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal dihapus');
            return redirect()->route('logbook');
        }
    }
}

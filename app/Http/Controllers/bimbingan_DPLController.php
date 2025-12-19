<?php

namespace App\Http\Controllers;

use App\Models\BimbinganDpl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class bimbingan_DPLController extends Controller
{
    public $data = [];
    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;

        if($levelUser == "dpl"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.dpl'));
            $DPL = BimbinganDpl::with('user')->get();
        } elseif($levelUser == "mahasiswa"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.mahasiswa'));
            $DPL = BimbinganDpl::where('user_id', Auth::user()->id)->get();
        } else {
            return view('login');
        }

        $this->data['DPL'] = $DPL;
        return view('bimbingan_dpl', $this->data);
    }

    public function specific($id)
    {
        $DPL = BimbinganDpl::find($id);
        return Response()->json($DPL);   
    }

    public function show($id)
    {
        $DPL = BimbinganDpl::find($id);
        $this->data['data'] = $DPL;
        return view('text_detail', $this->data);
    }

    public function create(Request $request)
    {
        try {
            $validateData = $request->validate([
                'judul' => 'required|string|max:255', 
                'inputResume' => 'required|string'
            ]);

            BimbinganDpl::create([
                'judul' => $validateData['judul'],
                'deskripsi' => $validateData['inputResume'],
                'user_id' => Auth::user()->id,
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di Tambahkan');
            return redirect()->route('bimbingan_dpl');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di Tambahkan');
            return redirect()->route('bimbingan_dpl');
        }
    }

    public function edit(Request $request)
    {
        try {
            $DPL = BimbinganDpl::find($request->input('edit_id'));
            
            $validateData = $request->validate([
                'judul' => 'required|string|max:255', 
                'inputResume' => 'required|string'
            ]);

            $DPL->update([
                'judul' => $validateData['judul'],
                'deskripsi' => $validateData['inputResume'],
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di edit');
            return redirect()->route('bimbingan_dpl');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di edit');
            return redirect()->route('bimbingan_dpl');
        }
    }

    public function changeStatus(Request $request)
    {
        try {
            $DPL = BimbinganDpl::find($request->input('changeId'));
            
            $validasiData = $request->validate([
                "status" => "required|boolean"
            ]);
            $DPL->update([
                "validasi" => $validasiData['status']
            ]);
            sweetalert()->addSuccess('Status berhasil diubah');
            return redirect()->route('bimbingan_dpl');
        } catch (\Throwable $th) {
            sweetalert()->addError('Status gagal diubah');
            return redirect()->route('bimbingan_dpl');
        }
    }

    public function delete($id)
    {
        try {
            $DPL = BimbinganDpl::find($id);
            $DPL->delete();
            sweetalert()->addSuccess('Data berhasil dihapus');
            return redirect()->route('bimbingan_dpl');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal dihapus');
            return redirect()->route('bimbingan_dpl');
        }
    }
}

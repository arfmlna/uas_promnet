<?php

namespace App\Http\Controllers;

use App\Models\BimbinganGPL;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class bimbingan_GPLController extends Controller
{
    public $data = [];
    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;

        if($levelUser == "gpl"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.gpl'));
            $GPL = BimbinganGPL::with('user')->get();
        } elseif($levelUser == "mahasiswa"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.mahasiswa'));
            $GPL = BimbinganGPL::where('user_id', Auth::user()->id)->get();
        } else {
            return view('login');
        }

        $this->data['GPL'] = $GPL;
        return view('bimbingan_gpl', $this->data);
    }

    public function specific($id)
    {
        $GPL = BimbinganGPL::find($id);
        return Response()->json($GPL);   
    }

    public function show($id)
    {
        $GPL = BimbinganGPL::find($id);
        $this->data['data'] = $GPL;
        return view('text_detail', $this->data);
    }

    public function create(Request $request)
    {
        try {
            $validateData = $request->validate([
                'judul' => 'required|string|max:255', 
                'inputResume' => 'required|string'
            ]);

            BimbinganGPL::create([
                'judul' => $validateData['judul'],
                'deskripsi' => $validateData['inputResume'],
                'user_id' => Auth::user()->id,
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di Tambahkan');
            return redirect()->route('bimbingan_gpl');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di Tambahkan');
            return redirect()->route('bimbingan_gpl');
        }
    }

    public function edit(Request $request)
    {
        try {
            $GPL = BimbinganGPL::find($request->input('edit_id'));
            
            $validateData = $request->validate([
                'judul' => 'required|string|max:255', 
                'inputResume' => 'required|string'
            ]);

            $GPL->update([
                'judul' => $validateData['judul'],
                'deskripsi' => $validateData['inputResume'],
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di edit');
            return redirect()->route('bimbingan_gpl');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di edit');
            return redirect()->route('bimbingan_gpl');
        }
    }

    public function changeStatus(Request $request)
    {
        try {
            $GPL = BimbinganGPL::find($request->input('changeId'));
            $validasiData = $request->validate([
                "status" => "required|boolean"
            ]);
            $GPL->update([
                "validasi" => $validasiData['status']
            ]);
            sweetalert()->addSuccess('Status berhasil diubah');
            return redirect()->route('bimbingan_gpl');
        } catch (\Throwable $th) {
            sweetalert()->addError('Status gagal diubah');
            return redirect()->route('bimbingan_gpl');
        }
    }

    public function delete($id)
    {
        try {
            $GPL = BimbinganGPL::find($id);
            $GPL->delete();
            sweetalert()->addSuccess('Data berhasil dihapus');
            return redirect()->route('bimbingan_gpl');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal dihapus');
            return redirect()->route('bimbingan_gpl');
        }
    }
}

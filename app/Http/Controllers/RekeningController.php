<?php

namespace App\Http\Controllers;

use App\Models\Rekening;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekeningController extends Controller
{
    public $data = [];
    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;

        if($levelUser == "gpl"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.gpl'));
            $data = Rekening::with('user')->get();
            $user = User::where('levelUser', 'mahasiswa')->get();
        } elseif($levelUser == "wakasek"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.wakasek'));
            $data = Rekening::with('user')->get();
            $user = User::where('levelUser', 'mahasiswa')->get();
        } else {
            return view('login');
        }

        $this->data['data'] = $data;
        $this->data['user'] = $user;
        return view('rekening', $this->data);
    }

    public function specific($id)
    {
        $data = Rekening::find($id);
        return Response()->json($data);   
    }

    public function create(Request $request)
    {
        try {

            $validateData = $request->validate([
                'mhs' => 'required|numeric',
                'rekening' => 'required|numeric',
            ]);

            Rekening::create([
                'user_id' => $validateData['mhs'],
                'nomor_rekening' => $validateData['rekening'],
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di Tambahkan');
            return redirect()->route('rekening');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di Tambahkan');
            return redirect()->route('rekening');
        }
    }

    public function edit(Request $request)
    {
        try {
            $rekening = Rekening::find($request->input('edit_id'));

            $validateData = $request->validate([
                'rekening' => 'required|numeric',
            ]);

            $rekening->update([
                'nomor_rekening' => $validateData['rekening'],
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di edit');
            return redirect()->route('rekening');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di edit');
            return redirect()->route('rekening');
        }
    }

    public function delete($id)
    {
        try {
            $periode = Rekening::find($id);
            $periode->delete();
            sweetalert()->addSuccess('Data berhasil dihapus');
            return redirect()->route('rekening');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal dihapus');
            return redirect()->route('rekening');
        }
    }
}

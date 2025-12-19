<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LokasiController extends Controller
{
    public $data = [];
    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;

        if($levelUser == "panitia plp"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.panitia plp'));
            $data = Location::all();
            $periode = Periode::all();
        } elseif($levelUser == "mahasiswa"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.mahasiswa'));
            $data = Location::all();
            $periode = Periode::all();
        } else {
            return view('login');
        }

        $this->data['periode'] = $periode;
        $this->data['data'] = $data;
        return view('lokasi', $this->data);
    }

    public function specific($id)
    {
        $data = Location::find($id);
        return Response()->json($data);   
    }

    public function show($id)
    {
        $lokasi = Location::find($id);
        $this->data['data'] = $lokasi;
        return view('detailLokasi', $this->data);
    }

    public function create(Request $request)
    {
        try {

            $validateData = $request->validate([
                'periode' => 'required|exists:periodes,id',
                'address' => 'required|string|max:255',
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);
        
            Location::create([
                'user_id' => Auth::user()->id,
                'periode_id' => (int) $validateData['periode'],
                'address' => $validateData['address'],
                'latitude' => $validateData['latitude'],
                'longitude' => $validateData['longitude'],
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di Tambahkan');
            return redirect()->route('lokasi');
        } catch (\Exception $th) {
            sweetalert()->addError('Data gagal Di Tambahkan');
            return redirect()->route('lokasi');
        }
    }

    public function edit(Request $request)
    {
        try {

            $location = Location::find($request->input('edit_id'));

            $validateData = $request->validate([
                'periode' => 'required|exists:periodes,id',
                'address' => 'required|string|max:255',
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);

            $location->update([
                'user_id' => Auth::user()->id,
                'periode_id' => (int) $validateData['periode'],
                'address' => $validateData['address'],
                'latitude' => $validateData['latitude'],
                'longitude' => $validateData['longitude'],
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di edit');
            return redirect()->route('lokasi');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di edit');
            return redirect()->route('lokasi');
        }
    }

    public function changeStatus(Request $request)
    {
        try {
            $lokasi = Location::find($request->input('changeId'));
            
            $validasiData = $request->validate([
                "status" => "required|boolean"
            ]);
            
            $lokasi->update([
                "status" => $validasiData['status'],
            ]);
            
            sweetalert()->addSuccess('Status berhasil diubah');
            return redirect()->route('lokasi');
        } catch (\Throwable $th) {
            sweetalert()->addError('Status gagal diubah');
            return redirect()->route('lokasi');
        }
    }

    public function delete($id)
    {
        try {
            $lokasi = Location::find($id);
            $lokasi->delete();
            sweetalert()->addSuccess('Data berhasil dihapus');
            return redirect()->route('lokasi');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal dihapus');
            return redirect()->route('lokasi');
        }
    }
}

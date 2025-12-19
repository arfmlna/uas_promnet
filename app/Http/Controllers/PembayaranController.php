<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Periode;
use App\Models\Rekening;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public $data = [];
    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;

        if($levelUser == "panitia plp"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.panitia plp'));
            $data = Pembayaran::all();
            $users = User::all();
            $periode = Periode::all();
            $rekening = Rekening::all();
        } else {
            return view('login');
        }

        $this->data['data'] = $data;
        $this->data['user'] = $users;
        $this->data['periode'] = $periode;
        $this->data['rekening'] = $rekening;
        return view('pembayaran', $this->data);
    }

    public function specific($id)
    {
        $data = Pembayaran::find($id);
        return Response()->json($data);   
    }

    public function create(Request $request)
    {
        try {

            $validateData = $request->validate([
                'mhs' => 'required|numeric',
                'periode' => 'required|numeric',
                'rekening' => 'required|numeric',
                'pembayaran' => 'required|numeric',
            ]);

            Pembayaran::create([
                'user_id' => (int) $validateData['mhs'],
                'periode_id' => (int) $validateData['periode'],
                'rekening_id' => (int) $validateData['rekening'],
                'jml_pembayaran' => (int) $validateData['pembayaran'],
                'tanggal_pembayaran' => date("Y-m-d"),
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di Tambahkan');
            return redirect()->route('pembayaran');
        } catch (\Exception $th) {
            sweetalert()->addError('Data gagal Di Tambahkan');
            return redirect()->route('pembayaran');
        }
    }

    public function edit(Request $request)
    {
        try {
            $pembayaran = Pembayaran::find($request->input('edit_id'));
            $validateData = $request->validate([
                'mhs' => 'required|numeric',
                'periode' => 'required|numeric',
                'rekening' => 'required|numeric',
                'pembayaran' => 'required|numeric',
            ]);

            $pembayaran->update([
                'user_id' => (int) $validateData['mhs'],
                'periode_id' => (int) $validateData['periode'],
                'rekening_id' => (int) $validateData['rekening'],
                'jml_pembayaran' => (int) $validateData['pembayaran'],
                'tanggal_pembayaran' => date("Y-m-d"),
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di edit');
            return redirect()->route('pembayaran');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di edit');
            return redirect()->route('pembayaran');
        }
    }

    public function changeStatus(Request $request)
    {
        try {
            $pembayaran = Pembayaran::find($request->input('changeId'));
            $validasiData = $request->validate([
                "status" => "required|boolean"
            ]);
            if ($pembayaran->rekening->nomor_rekening !== "") {    
                $pembayaran->update([
                    "status" => $validasiData['status']
                ]);
                sweetalert()->addSuccess('Status berhasil diubah');
                return redirect()->route('pembayaran');
            } else {
                sweetalert()->addSuccess('No Rekening Tidak Ada');
                return redirect()->route('pembayaran');
            }
        } catch (\Throwable $th) {
            sweetalert()->addError('Status gagal diubah');
            return redirect()->route('pembayaran');
        }
    }

    public function delete($id)
    {
        try {
            $pembayaran = Rekening::find($id);
            $pembayaran->delete();
            sweetalert()->addSuccess('Data berhasil dihapus');
            return redirect()->route('pembayaran');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal dihapus');
            return redirect()->route('pembayaran');
        }
    }

}

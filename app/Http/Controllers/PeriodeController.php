<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeriodeController extends Controller
{
    public $data = [];
    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;

        if($levelUser == "panitia plp"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.panitia plp'));
            $data = Periode::all();
        } else {
            return view('login');
        }

        $this->data['data'] = $data;
        return view('periode', $this->data);
    }

    public function specific($id)
    {
        $data = Periode::find($id);
        return Response()->json($data);   
    }

    public function create(Request $request)
    {
        try {
            $validateData = $request->validate([
                'name' => 'required|string|max:255',
                'start_date' => 'required|date_format:Y-m-d',
                'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
            ]);

            Periode::create([
                'name' => $validateData['name'],
                'start_date' => $validateData['start_date'],
                'end_date' => $validateData['end_date'],
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di Tambahkan');
            return redirect()->route('periode');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di Tambahkan');
            return redirect()->route('periode');
        }
    }

    public function edit(Request $request)
    {
        try {
            $periode = Periode::find($request->input('edit_id'));

            $validateData = $request->validate([
                'name' => 'required|string|max:255',
                'start_date' => 'required|date_format:Y-m-d',
                'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
            ]);

            $periode->update([
                'name' => $validateData['name'],
                'start_date' => $validateData['start_date'],
                'end_date' => $validateData['end_date'],
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di edit');
            return redirect()->route('periode');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di edit');
            return redirect()->route('periode');
        }
    }

    public function changeStatus(Request $request)
    {
        try {
            $periode = Periode::find($request->input('changeId'));
            $validasiData = $request->validate([
                "status" => "required|boolean"
            ]);
            
            $periode->update([
                "status" => $validasiData['status']
            ]);
            sweetalert()->addSuccess('Status berhasil diubah');
            return redirect()->route('periode');
        } catch (\Throwable $th) {
            sweetalert()->addError('Status gagal diubah');
            return redirect()->route('periode');
        }
    }

    public function delete($id)
    {
        try {
            $periode = Periode::find($id);
            $periode->delete();
            sweetalert()->addSuccess('Data berhasil dihapus');
            return redirect()->route('periode');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal dihapus');
            return redirect()->route('periode');
        }
    }
}

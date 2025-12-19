<?php

namespace App\Http\Controllers;

use App\Models\Timelines;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimelineController extends Controller
{
    public $data = [];
    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;

        if($levelUser == "panitia plp"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.panitia plp'));
            $timeline = Timelines::all();
        } else {
            return view('login');
        }

        $this->data['timeline'] = $timeline;
        return view('timeline', $this->data);
    }

    public function specific($id)
    {
        $timeline = Timelines::find($id);
        return Response()->json($timeline);   
    }

    public function create(Request $request)
    {
        try {
            $validateData = $request->validate([
                'tanggal' => 'required|date_format:Y-m-d',
                'waktu' => 'required|date_format:H:i',
                'judul' => 'required|string|max:255', 
                'inputResume' => 'required|string',
            ]);

            Timelines::create([
                'title' => $validateData['judul'],
                'description' => $validateData['inputResume'],
                'event_time' => $validateData['waktu'],
                'event_date' => $validateData['tanggal'],
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di Tambahkan');
            return redirect()->route('timeline');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di Tambahkan');
            return redirect()->route('timeline');
        }
    }

    public function edit(Request $request)
    {
        try {
            $timeline = Timelines::find($request->input('edit_id'));

            $validateData = $request->validate([
                'tanggal' => 'required|date_format:Y-m-d',
                'waktu' => 'required|date_format:H:i:s',
                'judul' => 'required|string|max:255', 
                'inputResume' => 'required|string'
            ]);

            $timeline->update([
                'title' => $validateData['judul'],
                'description' => $validateData['inputResume'],
                'event_time' => $validateData['waktu'],
                'event_date' => $validateData['tanggal'],
            ]);
            
            sweetalert()->addSuccess('Data berhasil Di edit');
            return redirect()->route('timeline');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal Di edit');
            return redirect()->route('timeline');
        }
    }

    public function delete($id)
    {
        try {
            $timeline = Timelines::find($id);
            $timeline->delete();
            sweetalert()->addSuccess('Data berhasil dihapus');
            return redirect()->route('timeline');
        } catch (\Throwable $th) {
            sweetalert()->addError('Data gagal dihapus');
            return redirect()->route('timeline');
        }
    }
}

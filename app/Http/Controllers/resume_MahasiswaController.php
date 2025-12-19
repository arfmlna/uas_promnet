<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class resume_MahasiswaController extends Controller
{
    public $data = [];
    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;

        if($levelUser == "mahasiswa"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.mahasiswa'));
            $resume = Resume::where('name', Auth::user()->name)->get();
        } else {
            return view('login');
        }

        $this->data['resume'] = $resume;
        return view('resume_mahasiswa', $this->data);
    }
    
    public function show($id)
    {
        $resume = Resume::find($id);
        $this->data['data'] = $resume;
        return view('text_detail', $this->data);
    }

    public function create(Request $request)
    {
        try {
            $validateData = $request->validate([
                'judul' => 'required|string|max:255', 
                'inputResume' => 'required|string'
            ]);

            Resume::create([
                'name' => Auth::user()->name,
                'judul' => $validateData['judul'],
                'deskripsi' => $validateData['inputResume']
            ]);
            
            sweetalert()->addSuccess('resume anda berhasil Di Tambahkan');
            return redirect()->route('resume_mahasiswa');
        } catch (\Throwable $th) {
            sweetalert()->addError('resume anda gagal Di Tambahkan');
            return redirect()->route('resume_mahasiswa');
        }
    }

    public function specific($id)
    {
        $Nilai = Resume::find($id);
        return Response()->json($Nilai);   
    }

    public function edit(Request $request)
    {
        try {
            $resume = Resume::find($request->input('edit_id'));
            $validateData = $request->validate([
                'id' => 'require|numeric',
                'judul' => 'required|string|max:255', 
                'inputResume' => 'required|string',
            ]);
            
            $resume->update([
                'name' => Auth::user()->name,
                'judul' => $validateData['judul'],
                'deskripsi' => $validateData['inputResume']
            ]);
            
            sweetalert()->addSuccess('resume anda berhasil Di edit');
            return redirect()->route('resume_mahasiswa');
        } catch (\Throwable $th) {
            sweetalert()->addError('resume anda gagal Di edit');
            return redirect()->route('resume_mahasiswa');
        }
    }

    public function delete($id)
    {
        try {
            $resume = Resume::find($id);
            $resume->delete();
            sweetalert()->addSuccess('resume anda berhasil Di hapus');
            return redirect()->route('resume_mahasiswa');
        } catch (\Throwable $th) {
            sweetalert()->addError('resume anda gagal Di hapus');
            return redirect()->route('resume_mahasiswa');
        }

    }
}

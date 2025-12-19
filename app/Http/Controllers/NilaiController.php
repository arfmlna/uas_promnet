<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Exception;

class NilaiController extends Controller
{
    public $data = [];
    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;

        if ($levelUser == "admin") {
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.admin'));
            $users = Nilai::with('mahasiswa', 'dpm')->get();
        } 
        elseif($levelUser == "ketua prodi"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.kaprodi'));
            $users = Nilai::with('mahasiswa', 'dpm')->get();
        } 
        elseif($levelUser == "dekan"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.dekan'));
            $users = Nilai::with('mahasiswa', 'dpm')->get();
        } 
        elseif($levelUser == "wakasek"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.wakasek'));
            $users = Nilai::with('mahasiswa', 'dpm')->get();
        } 
        elseif($levelUser == "panitia plp"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.panitia plp'));
            $users = Nilai::with('mahasiswa', 'dpm')->get();
        } 
        elseif($levelUser == "gpl"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.gpl'));
            $users = Nilai::with('mahasiswa', 'dpm')->get();
        } 
        elseif($levelUser == "dpl"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.dpl'));
            $mahasiswaUsers = User::where('levelUser', 'mahasiswa')->get();
            $users = Nilai::with('mahasiswa', 'dpm')->whereIn('mahasiswa_id', $mahasiswaUsers->pluck('id'))->get();
            $this->data['user'] = $mahasiswaUsers;
            $this->data['edit_user'] = $mahasiswaUsers;
        } elseif($levelUser == "mahasiswa"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.mahasiswa'));
            $mahasiswaUsers = User::where('id', Auth::user()->id)->get();
            $users = Nilai::with('mahasiswa', 'dpm')->whereIn('mahasiswa_id', $mahasiswaUsers->pluck('id'))->get();
        } else {
            return view('login');
        }

        $this->data['users'] = $users;
        return view('nilai', $this->data);
    }

    public function detail($id)
    {
        $levelUser = Auth::user()->levelUser;
        if ($levelUser == "admin") {
            $users = Nilai::with('mahasiswa', 'dpm')->get();
        } elseif($levelUser == "dpl"){
            $mahasiswaUsers = User::where('id', $id)->get();
            $users = Nilai::with('mahasiswa', 'dpm')->whereIn('mahasiswa_id', $mahasiswaUsers->pluck('id'))->get();
            $this->data['users'] = $users;
            return view('detailNilai', $this->data);
        } elseif($levelUser == "mahasiswa"){
            $mahasiswaUsers = User::where('levelUser', 'mahasiswa')->get();
            $users = Nilai::with('mahasiswa', 'dpm')->whereIn('mahasiswa_id', $mahasiswaUsers->pluck('id'))->get();
        } else {
            return view('login');
        }

        $this->data['users'] = $users;
        return view('detailNilai', $this->data);
    }    

    public function specNilai($id)
    {
        $Nilai = Nilai::find($id);
        return Response()->json($Nilai);   
    }

    public function create(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'mahasiswa' => 'required|exists:users,id',
                'nilai' => 'required|integer|min:0|max:100', 
                'umpan_balik' => 'nullable|string'
            ]);
            
            Nilai::create([ 
                'mahasiswa_id' => $validatedData['mahasiswa'], 
                'dpl_id' => Auth::id(),
                'nilai' => $validatedData['nilai'], 
                'umpan_balik' => $validatedData['umpan_balik'],
            ]);

            sweetalert()->addSuccess('Nilai terisi');
            return redirect()->route('nilai');
            
        } catch (Exception $e) {
            sweetalert()->addError('Gagal mengisi nilai');
            return redirect()->back()->withInput();
        }
    }

    public function update(Request $request)
    {
        try {
            $nilai = Nilai::find($request->input('edit_id'));
            $validatedData = $request->validate([
                'edit_id' => 'required|numeric',
                'edit_mahasiswa' => 'required|exists:users,id',
                'edit_nilai' => 'required|integer|min:0|max:100', 
                'edit_umpan_balik' => 'nullable|string'
            ]);
            
            $nilai->update([ 
                'mahasiswa_id' => $validatedData['edit_mahasiswa'], 
                'dpl_id' => Auth::id(),
                'nilai' => $validatedData['edit_nilai'], 
                'umpan_balik' => $validatedData['edit_umpan_balik'],
            ]);

            sweetalert()->addSuccess('Nilai terisi');
            return redirect()->route('nilai');
            
        } catch (Exception $e) {
            sweetalert()->addError('Gagal mengisi nilai');
            return redirect()->back()->withInput();
        }
    }
}

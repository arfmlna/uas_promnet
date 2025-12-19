<?php

namespace App\Http\Controllers;

use App\Models\KelolaDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use FFI\Exception;
use Vish4395\LaravelFileViewer\LaravelFileViewer;

class Kelola_DokumenController extends Controller
{
    public $data = [];

    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;
        if ($levelUser == "panitia plp") {
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.panitia plp'));
            $dokumen = KelolaDokumen::all();
            $this->data['dokumen'] = $dokumen;
            return view('kelola_dokumen', $this->data);
        } else {
            return view('login');
        }
    }

    public function specDoc($id)
    {
        $kelolaDokumen = KelolaDokumen::find($id);
        return Response()->json($kelolaDokumen);
    }

    public function show($id)
    {
        $document = KelolaDokumen::findOrFail($id);
        $filePath = public_path('dokumen\\'). $document->file_path;
        return response()->file($filePath);
    }

    public function create(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'title' => 'required|string|max:255', 
                'description' => 'nullable|string', 
                'file_input' => 'required|file|mimes:pdf,doc,docx|max:2048',
            ]);
    
            if ($request->hasFile('file_input')) { 
                $file = $request->file('file_input');
                $fileName = time().'.'.$file->hashName();
                $file->move(public_path('dokumen'), $fileName); 
                $validatedData['file_input'] = $fileName; 
                
                KelolaDokumen::create([ 
                    'title' => $validatedData['title'], 
                    'description' => $validatedData['description'], 
                    'file_path' => $validatedData['file_input'], 
                    'uploaded_by' => Auth::id(),
                ]);
                sweetalert()->addSuccess('Dokumen berhasil di tambahkan');
                return redirect()->route('kelola_dokumen');
            } else {
                sweetalert()->addError('Gagal upload dokumen');
                return redirect()->back()->withInput();
            }
        } catch (Exception $e) {
            sweetalert()->addError('Gagal upload dokumen');
            return redirect()->back()->withInput();
        }
        
    }

    public function update(Request $request)
    {
        try {
            $dokumen = KelolaDokumen::find($request->input('edit_id'));

            $validatedData = $request->validate([
                'edit_id' => 'required|numeric',
                'edit_title' => 'required|string|max:255', 
                'edit_description' => 'required|string', 
                'edit_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            ]);

            if ($request->hasFile('edit_file')) { 
                $file = $request->file('edit_file');
                $fileName = time().'.'.$file->hashName();
                $file->move(public_path('dokumen'), $fileName); 
                $validatedData['edit_file'] = $fileName; 
                if (file_exists('dokumen/' . $dokumen->file_path)) {
                    unlink('dokumen/' . $dokumen->file_path); 
                }
                
                $dokumen->update([
                    'title' => $validatedData['edit_title'], 
                    'description' => $validatedData['edit_description'], 
                    'file_path' => $validatedData['edit_file'],
                ]);
                sweetalert()->addSuccess('Dokumen berhasil di tambahkan');
                return redirect()->route('kelola_dokumen');
            } else {
                $dokumen->update([ 
                    'title' => $validatedData['edit_title'], 
                    'description' => $validatedData['edit_description'], 
                ]);
                sweetalert()->addSuccess('Data berhasil di edit tanpa merubah file');
                return redirect()->route('kelola_dokumen');
            }
        } catch (Exception $e) {
            sweetalert()->addError('Gagal upload dokumen');
            return redirect()->back()->withInput();
        }   
    }

    public function delete($id)
    {
        try { 
            $document = kelolaDokumen::find($id); 
            if (file_exists('dokumen/' . $document->file_path)) {
                unlink('dokumen/' . $document->file_path); 
                $document->delete(); 
                sweetalert()->addSuccess('Item berhasil dihapus'); 
                return redirect()->route('kelola_dokumen'); 
            } else {
                sweetalert()->addError('Path Items Tidak ada'); 
                return redirect()->route('kelola_dokumen'); 
            }
        } catch (Exception $e) { 
            sweetalert()->addError('Gagal menghapus item: ' . $e->getMessage()); 
            return redirect()->route('kelola_dokumen'); 
        }
    }
}

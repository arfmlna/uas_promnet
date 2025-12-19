<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Periode;
use App\Models\Rekening;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash as FacadesHash;
use FFI\Exception;

class Kelola_PenggunaController extends Controller
{
    public $data = [];
    public function index()
    {
        $this->data['navItems'] = config('navitems.global');
        $levelUser = Auth::user()->levelUser;
        if ($levelUser == "admin") {
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.admin'));
            $users = User::all();
            $this->data['users'] = $users;
            return view('admin.kelola_pengguna', $this->data);
        } else {
            return view('login');
        }
    }

    public function userSpecification(User $user)
    {
        return response()->json($user);
    }

    public function createUser(Request $request)
    {
        try {
            $validatedData = $request->validate([ 
                'no_identitas' => 'required|string|min:8|unique:users,no_identitas', 
                'name' => 'required|string|max:255', 
                'username' => 'required|string|max:255', 
                'imageUser' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
                'email' => 'required|string|email|max:255',
                'password' => 'required|string|min:8', 
                'levelUser' => 'required|string',
            ]);
    
            if ($request->hasFile('imageUser')) { 
                $image = $request->file('imageUser');
                $fileName = time().'.'.$image->hashName();
                $image->move(public_path('image'), $fileName); 
                $validatedData['imageUser'] = $fileName; 
            } else {
                $validatedData['imageUser'] = "no_image.jpg"; 
            }
    
            $user = User::create([ 
                'no_identitas' => $validatedData['no_identitas'], 
                'name' => $validatedData['name'], 
                'username' => $validatedData['username'], 
                'image' => $validatedData['imageUser'], 
                'email' => $validatedData['email'], 
                'password' => FacadesHash::make($validatedData['password']), 
                'levelUser' => $validatedData['levelUser'],
            ]);

            if ($user->levelUser == 'mahasiswa') {
                $rekening = Rekening::create([
                    'user_id' => $user->id,
                    'nomor_rekening' => "",
                ]);

                $paymentExists = Pembayaran::where('user_id', $user->id)->exists();

                if (!$paymentExists) {

                    $currentPeriod = Periode::where('status', true)->first();

                    Pembayaran::create([
                        'user_id' => $user->id,
                        'periode_id' => $currentPeriod ? $currentPeriod->id : null,
                        'rekening_id' => $rekening->id,
                        'jml_pembayaran' => 1000000,
                        'tanggal_pembayaran' => date("Y-m-d"),
                        'status' => false,
                    ]);
                }

            }

            sweetalert()->addSuccess('User Baru Berhasil Di Tambahkan');
            return redirect()->route('kelola_pengguna');
        } catch (Exception $e) {
            sweetalert()->addError('Gagal Membuat User Baru');
            return redirect()->back()->withInput();
        }
        
    }

    public function update(Request $request)
    {
        try {
            $user = User::find($request->input('edit_id'));

            $validatedData = $request->validate([ 
                'edit_id' => 'required|numeric',
                'edit_no_identitas' => 'required|string|min:8|unique:users,no_identitas,' . $user->id, 
                'edit_name' => 'required|string|max:255', 
                'edit_username' => 'required|string|max:255' . $user->id, 
                'edit_imageUser' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
                'edit_email' => 'required|string|email|max:255' . $user->id,
                'edit_password' => 'required|string|min:3', 
                'edit_levelUser' => 'required|string',
            ]);

            if ($request->hasFile('edit_imageUser')) {
                $image = $request->file('edit_imageUser');
                $fileName = time().'.'.$image->hashName(); 
                $image->move(public_path('image'), $fileName); 
                $validatedData['edit_imageUser'] = $fileName;
                if (file_exists('image/' . $user->image)) {
                    unlink('image/' . $user->image); 
                }
            } else {
                $validatedData['edit_imageUser'] = "no_image.jpg";
            }
            
            if ($request->input('edit_password')) { 
                $validatedData['password'] = FacadesHash::make($request->input('edit_password')); 
            }

            $user->update([
                'no_identitas' => $validatedData['edit_no_identitas'],
                'name' => $validatedData['edit_name'], 
                'username' => $validatedData['edit_username'], 
                'image' => $validatedData['edit_imageUser'], 
                'email' => $validatedData['edit_email'],
                'password' => $validatedData['edit_password'], 
                'levelUser' => $validatedData['edit_levelUser'],
            ]);

            sweetalert()->addSuccess('User Baru Berhasil Di Tambahkan');
            return redirect()->route('kelola_pengguna');
        } catch (Exception $e) {
            sweetalert()->addError('Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function delete($id)
    {
        try { 
            $user = User::find($id); 
            $user->delete(); 
            sweetalert()->addSuccess('Item berhasil dihapus'); 
            return redirect()->route('kelola_pengguna'); 
        } catch (Exception $e) { 
            sweetalert()->addError('Gagal menghapus item: ' . $e->getMessage()); 
            return redirect()->route('kelola_pengguna'); 
        }
    }
}

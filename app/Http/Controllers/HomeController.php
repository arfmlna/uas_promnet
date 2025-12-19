<?php
  
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
  
class HomeController extends Controller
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
            return view('admin.home', $this->data);
        } 
        elseif($levelUser == "ketua prodi"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.kaprodi'));
            return view('home', $this->data);
        }
        elseif($levelUser == "dekan"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.dekan'));
            return view('home', $this->data);
        }
        elseif($levelUser == "wakasek"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.wakasek'));
            return view('home', $this->data);
        }
        elseif($levelUser == "dpl"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.dpl'));
            return view('home', $this->data);
        } 
        elseif($levelUser == "panitia plp"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.panitia plp'));
            return view('home', $this->data);
        } 
        elseif($levelUser == "gpl"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.gpl'));
            return view('home', $this->data);
        }
        elseif($levelUser == "mahasiswa"){
            $this->data['navItems'] = array_merge($this->data['navItems'], config('navitems.mahasiswa'));
            return view('home', $this->data);
        }else {
            return view('login');
        }
    }
}
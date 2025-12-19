<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilais'; 

    protected $fillable = [ 
        'mahasiswa_id', 
        'dpl_id', 
        'nilai', 
        'umpan_balik', 
    ]; 

    public function mahasiswa() { 
        return $this->belongsTo(User::class, 'mahasiswa_id'); 
    } 
    
    public function dpm() { 
        return $this->belongsTo(User::class, 'dpl_id'); 
    }
}

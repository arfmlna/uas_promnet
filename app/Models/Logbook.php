<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    use HasFactory;

    protected $table = 'logbooks'; 
    
    protected $fillable = [ 
        'judul', 
        'deskripsi', 
        'user_id', 
        'validasi', 
    ]; 

    public function user() { 
        return $this->belongsTo(User::class); 
    }
}

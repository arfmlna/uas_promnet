<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rekening extends Model
{
    use HasFactory;

    protected $table = "rekenings";

    protected $fillable = [ 
        'user_id', 
        'nomor_rekening', 
    ]; 

    public function user() { 
        return $this->belongsTo(User::class); 
    }
}

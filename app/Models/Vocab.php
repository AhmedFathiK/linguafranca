<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Vocab extends Model
{
    use HasFactory;    
    protected $casts = ['vocab' => 'json'];
    public function dictionary(){
        return $this->belongsTo(Dictionary::class, "dictionary_id");
    }
    public function creator(){
        return $this->belongsTo(User::class, "creator_id");
    }
}

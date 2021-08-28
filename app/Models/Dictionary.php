<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dictionary extends Model
{
    use HasFactory;
    protected $table = "dictionaries";
    public function vocab(){
        return $this->hasMany(Vocab::class, "dictionary_id")->orderBy("id", "ASC");
    }

}

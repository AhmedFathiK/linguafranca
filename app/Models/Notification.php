<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    public function getDataAttribute($value){
        return json_decode($value);
    }

    public function setDataAttribute($value){
        $this->attributes['data'] = json_encode($value);
    }

}

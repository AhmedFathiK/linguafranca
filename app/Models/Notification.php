<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $appends = ['time_elapsed'];

    public function sender(){
        return $this->belongsTo(User::class, "sender_id");
    }

    public function getTimeElapsedAttribute(){
        return  time_elapsed_string($this->attributes['created_at']);
    }

    public function getDataAttribute($value){
        return json_decode($value);
    }

    public function setDataAttribute($value){
        $this->attributes['data'] = json_encode($value);
    }

}

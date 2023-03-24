<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;
    public function course(){
        return $this->belongsTo(Course::class);
    }

    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_user(){
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getCreatedAtAttribute($value){
        return date("d-M-Y", strtotime($value));
    }

    public function getUpdatedAtAttribute($value){
        return date("d-M-Y", strtotime($value));
    }
}

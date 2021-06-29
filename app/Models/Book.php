<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function updated_user(){
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function course(){
        return $this->belongsTo(Course::class);
    }
    
    public function getCreatedAtAttribute($value){
        return date("d-M-Y", strtotime($value));
    }

    public function getUpdatedAtAttribute($value){
        return date("d-M-Y", strtotime($value));
    }
    
    public function delete_all(){
        
        $this->delete();
    }
}

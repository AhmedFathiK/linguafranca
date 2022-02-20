<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentsReport extends Model
{
    use HasFactory;
    public function course(){
        return $this->belongsTo(Course::class);
    }
    public function group(){
        return $this->belongsTo(Group::class)->withDefault(function () {
             
            $group = new group();
            $group->id = "";
            $group->name = "";
            return $group;
        });
    }
    public function level(){
        return $this->belongsTo(Level::class);
    }
    public function student(){
        return $this->belongsTo(User::class, "student_id");
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
    public function updated_user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function getUpdatedAtAttribute($value)
    {
        return date("d M, Y", strtotime($value));
    }
    public function getCreatedAtAttribute($value)
    {
        return date("d M, Y", strtotime($value));
    }
    
}

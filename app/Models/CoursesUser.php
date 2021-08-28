<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoursesUser extends Model
{
    use HasFactory;
    public function course(){
        return $this->belongsTo(Course::class)->with("levels")->with("groups");
    }
    public function creator(){
        return $this->belongsTo(User::class, "creator_id");
    }
    public function updated_user(){
        return $this->belongsTo(User::class, "updated_by");
    }
    public function level(){
        return $this->belongsTo(Level::class);
    }
    public function max_level(){
        return $this->belongsTo(Level::class, "max_user_level");
    }
    public function group(){
        return $this->belongsTo(Group::class)->with("instructor")->with("level")->withDefault(function () {
            $group = new group();
            $group->id = "";
            $group->name = "";
            return $group;
        });;
    }

    public function student(){
        return $this->belongsTo(User::class, "user_id");
    }
    public function voucher(){
        return $this->belongsTo(Voucher::class);
    }
    
}

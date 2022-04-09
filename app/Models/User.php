<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'surname',
        'password',
        'email',
        'role',
        'timezone',
        'avatar',
        'language',
        'learning_time',
        'suspended',
        'availability'
    ];
    protected $appends = ['fullname'];

    public function role(){
        return $this->belongsTo(Role::class);
    }
    public function courses(){
        return $this->hasMany(Course::class,'creator_id','id')->orderBy("id", "ASC");
    }
    public function quizzes(){
        return $this->hasMany(Quiz::class,'creator_id','id')->orderBy("id", "ASC");
    }
    public function questions(){
        return $this->hasMany(Question::class,'creator_id','id')->orderBy("id", "ASC");
    }    
    public function lessons(){
        return $this->hasMany(Lesson::class,'creator_id','id')->orderBy("id", "ASC");
    }
    public function vocab(){
        return $this->hasMany(Vocab::class,'creator_id','id')->orderBy("id", "ASC");
    }
    public function tags(){
        return $this->hasMany(Tag::class,'creator_id','id')->orderBy("id", "ASC");
    }
    public function sessions(){
        return $this->hasMany(GroupsTimeline::class,'instructor_id')->orderBy("id", "ASC");
    }
    public function notifications(){
        return $this->hasMany(Notification::class,'receiver_id')->where("viewed", 1)->with("sender")->orderBy("id", "ASC")->limit(50);
    }
    /**
     * Capitalize user's name.
     *
     * @return string
     */
    public function getFirstNameAttribute($value)
    {
        return ucwords($value);
    }
    /**
     * Capitalize user's name.
     *
     * @return string
     */
    public function getSurnameAttribute($value)
    {
        return ucwords($value);
    }

    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->surname}";
    }    

    public function setSwitchableBranchesAttribute($value)
    {
        $this->attributes['switchable_branches'] = json_encode($value);
    }
    public function getSwitchableBranchesAttribute($value)
    {
        $value =  json_decode($value);
        if(is_array($value)){
            return $value;
        }
        return [];
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupsTimeline extends Model
{
    use HasFactory;
    protected $table = 'groups_timelines';
    public function group()
    {
        return $this->belongsTo(Group::class);
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updated_user()
    {
        return $this->belongsTo(User::class, 'updated_by'); 
    }
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
    public function level()
    {
        return $this->belongsTo(Level::class);
    }
    public function groupday()
    {
        return $this->belongsTo(GroupsDay::class, 'group_day_id');
    }
    public function attendance()
    {
        return $this->hasMany(Attendance::class, 'session_id')->orderBy("id", "ASC");
    }
    public function getDayAttribute($value)
    {
        return date("d-m-Y", strtotime($value));
    }
    public function getTimeFromAttribute($value)
    {
        return date("H:i", strtotime($value));
    }
    public function getTimeToAttribute($value)
    {
        return date("H:i", strtotime($value));
    }
    public function setTimeFromAttribute($value)
    {
        $this->attributes['time_from'] = date("Y-m-d H:i:s", strtotime($value));
    }
    public function setTimeToAttribute($value)
    {
        $this->attributes['time_to'] = date("Y-m-d H:i:s", strtotime($value));
    }
    /**
     * delete all the related info
     */
    public function delete_all(){
        $this->attendance()->delete();
        $this->delete();
    }
}

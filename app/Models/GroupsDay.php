<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupsDay extends Model
{
    use HasFactory;
    protected $table = 'groups_days';
    public function Group()
    {
        return $this->belongsTo(Group::class);
    }
    public function timeline()
    {
        return $this->hasManyThrough(GroupsTimeline::class, Group::class, "id", "group_id", "ahmed", "id");
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function getTimeFromAttribute($value)
    {
        return date("H:i", strtotime($value));
    }
    public function setTimeFromAttribute($value)
    {
        $this->attributes['time_from'] = date("Y-m-d H:i:s", strtotime($value));
    }
    public function getTimeToAttribute($value)
    {
        return date("H:i", strtotime($value));
    }
    public function setTimeToAttribute($value)
    {
        $this->attributes['time_to'] = date("Y-m-d H:i:s", strtotime($value));
    }
    public function getCreatedAtAttribute($value)
    {
        return date("d-M-Y", strtotime($value));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupsTimelines extends Model
{
    use HasFactory;
    protected $table = 'groups_timelines';
    public function Group()
    {
        return $this->belongsTo(Group::class);
    }
    
}

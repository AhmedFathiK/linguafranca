<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupsPost extends Model
{
    use HasFactory;
    protected $fillable = [
        'group_id',
        'post_text',
        'image',
        'sticky',
        'allow_comments',
        'creator_id',
        'updated_by'
    ];

    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function updated_user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function comments()
    {
        return $this->hasMany(GroupsPostsComment::class, 'post_id');
    }
}

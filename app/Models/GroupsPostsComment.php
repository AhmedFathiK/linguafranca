<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupsPostsComment extends Model
{
    use HasFactory;
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
    public function updated_user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getMentionsAttribute($value)
    {
        return json_decode($value);
    }

    public function setMentionsAttribute($value)
    {
        $this->attributes['mentions'] = json_encode($value);
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent');
    }

    public function replies()
    {
        return $this->hasMany(self::class, "parent");
    }

    public function users_liked()
    {
        return $this->hasMany(GroupsPostsCommentsLikes::class, "comment_id");
    }
    
    protected static function booted()
    { 
        //delete all related replies on deleting a comment
        static::deleting(function ($comment) {
            //loop through replies to delete their children
            //if I deleted the collection of replies without loop, only the first nested level will be deleted ("on deleting" doesn't work with such a mass deletion so I have to loop)
            $comment->replies->each(function ($reply) {
                $reply->delete();
            });
            //delete related likes
            $comment->users_liked->each(function ($user_liked)
            {
                $user_liked->delete();
            });

        });
    }
}

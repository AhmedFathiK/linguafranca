<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadsFollowUp extends Model
{
    use HasFactory;
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function getCreatedAtAttribute($value)
    {
        return date("Y-m-d H:i:s", strtotime($value));
    }
}

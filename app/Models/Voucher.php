<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    public function course(){
        return $this->belongsTo(Course::class);
    }
    public function targeted_user(){
        return $this->belongsTo(User::class, "targeted_user");
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
    public function updated_user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}

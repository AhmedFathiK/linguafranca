<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use HasFactory;
    public function student()
    {
        return $this->hasOne(User::class, 'id', 'student_id');
    }
    public function course()
    {
        return $this->hasOne(Course::class, 'id', 'course_id');
    }
    public function creator()
    {
        return $this->hasOne(User::class, 'id', 'creator_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $appends = ['fullname'];

    public function sales_employee()
    {
        return $this->belongsTo(User::class, 'sales_employee_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
    
    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getStateAttribute($value)
    {
        return ucwords(str_replace("_", " ", $value));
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

    public function getUpdatedAtAttribute($value)
    {
        return date("d M, Y", strtotime($value));
    }
    public function getCreatedAtAttribute($value)
    {
        return date("d M, Y", strtotime($value));
    }
}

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
    
    public function follow_ups()
    {
        return $this->hasMany(LeadsFollowUp::class, 'lead_id');
    }

    public function setCoursesIdsAttribute($value)
    {
        $this->attributes["courses_ids"] =  json_encode($value);
    }

    public function getCoursesIdsAttribute($value)
    {
        $value = json_decode($value);
        if(is_array($value)){
            return $value;
        }
        return [];
    }

    public function getCoursesAttribute()
    {
        return Course::select("id", "name")->whereIn("id", $this->courses_ids)->get();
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
        return date("Y-m-d H:i", strtotime($value));
    }
}

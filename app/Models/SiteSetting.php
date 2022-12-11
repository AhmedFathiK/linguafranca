<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;
    protected $table = "site_settings";

    public function setAllowRegisterAttribute($value)
    {
        //to avoid null data from the checkbox field
        if (!$value){
            $this->attributes['allow_register'] = 0;
        }else{
            $this->attributes['allow_register'] = 1;
        }
    }

    public function instructors_role(){
        return $this->hasOne(Role::class, "id", "instructors_role_id")->select('id','name');
    }
    public function students_role(){
        return $this->hasOne(Role::class, "id", "students_role_id")->select('id','name');
    }
    public function sales_managers_role(){
        return $this->hasOne(Role::class, "id", "sales_managers_role_id")->select('id','name');
    }
    
    public function sales_employees_role(){
        return $this->hasOne(Role::class, "id", "sales_employees_role_id")->select('id','name');
    }
}

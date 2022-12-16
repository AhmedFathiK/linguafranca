<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'name', 'permissions'
    ];

    public function users(){
        return $this->hasMany(User::class)->orderBy("id", "ASC");
    }
    
    public function getPermissionsAttribute($value)
    {
        return json_decode($value);
    }    
    
    public function setPermissionsAttribute($value)
    {
        $this->attributes['permissions'] = json_encode($value);
    }

}

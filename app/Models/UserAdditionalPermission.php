<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAdditionalPermission extends Model
{
    use HasFactory;
    protected $table = "users_additional_permissions";
    protected $fillable = [
        'user_id', 'permissions'
    ];
    public function getPermissionsAttribute($value)
    {
        return json_decode($value);
    }
    
    public function setPermissionsAttribute($value)
    {
        $this->attributes['permissions'] = json_encode($value);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}

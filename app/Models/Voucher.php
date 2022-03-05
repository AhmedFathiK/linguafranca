<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;
    protected $appends = ['valid'];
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
    public function getValidAttribute()
    {
        switch ($this->type) {
            case 'max_usage':
                //check if the voucher reached max usage times
                if ($this->max_usage != 0 and $this->max_usage > $this->times_used){
                    return true;
                }
            break;
            case 'expiry_date':
                //check expiry date
                if (strtotime($this->expiry_date) >= strtotime(date('Y-m-d H:i:s'))){
                    return true;
                }
            break;
            case 'permenant':
                return true;
            break;
            default:
                return false;
            break;
        }
        return false;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinancialTransaction extends Model
{
    use HasFactory;
    use SoftDeletes;
    public function receipt(){
        return $this->belongsTo(Receipt::class);
    }
    public function getCreatedAtAttribute($value)
    {
        return date("Y-m-d H:i:s", strtotime($value));
    }
    public function getTypeAttribute($value)
    {
        return ucfirst($value);
    }
}

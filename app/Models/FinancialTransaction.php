<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialTransaction extends Model
{
    use HasFactory;
    public function receipt(){
        return $this->belongsTo(receipt::class);
    }
    public function getCreatedAtAttribute($value)
    {
        return date("d-m-Y H:i:s", strtotime($value));
    }
    public function getTypeAttribute($value)
    {
        return ucfirst($value);
    }
}

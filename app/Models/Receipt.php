<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receipt extends Model
{
    use HasFactory;
    use SoftDeletes;
    public function student()
    {
        return $this->belongsTo(User::class,  'student_id');
    }
    
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
    
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucher_code', "code");
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function updated_user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function transaction()
    {
        return $this->hasOne(FinancialTransaction::class, 'receipt_id');
    }

    public function getUpdatedAtAttribute($value)
    {
        return date("d M, Y", strtotime($value));
    }

    public function getCreatedAtAttribute($value)
    {
        return date("d M, Y", strtotime($value));
    }

    public function delete_all()
    {
        $this->transaction()->delete;
    }
}

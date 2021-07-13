<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;
    public function category()
    {
        return $this->belongsTo(ExpensesCategory::class, 'category_id');
    }
    
    public function transaction()
    {
        return $this->hasOne(FinancialTransaction::class, 'expense_id');
    } 
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function updated_user()
    {
        return $this->belongsTo(User::class, 'updated_by'); 
    }

    public function getCreatedAtAttribute($value){
        return date("d-M-Y", strtotime($value));
    }

    public function getUpdatedAtAttribute($value){
        return date("d-M-Y", strtotime($value));
    }
    
    public function delete_all(){
        $this->transaction()->delete();
        $this->delete();
    }
}

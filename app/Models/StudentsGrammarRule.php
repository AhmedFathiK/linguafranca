<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentsGrammarRule extends Model
{
    use HasFactory;
    public function grammar()
    {
        return $this->belongsTo(GrammarRule::class, "rule_id");
    }
}

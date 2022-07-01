<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrammarRule extends Model
{
    use HasFactory;

    public function dictionary()
    {
        return $this->belongsTo(Dictionary::class);
    }
    
    public function main_rule()
    {
        return $this->belongsTo(GrammarRule::class, "sub_rule_to", "id")->withDefault(function () {
            $rule = new GrammarRule();
            $rule->name = "Main Rules";
            return $rule;
        });
    }

    
}

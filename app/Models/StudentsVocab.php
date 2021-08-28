<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentsVocab extends Model
{
    use HasFactory;
    public function vocab()
    {
        return $this->belongsTo(Vocab::class, "word_id");
    }
}

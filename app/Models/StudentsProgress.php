<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentsProgress extends Model
{
    use HasFactory;
    protected $table = "students_progress_over_time";
}

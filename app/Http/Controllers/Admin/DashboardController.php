<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function getStatistics(){
        return view('cp.dashboard');

    }
}

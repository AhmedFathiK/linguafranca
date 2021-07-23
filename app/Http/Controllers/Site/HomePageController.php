<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    /**
     * Display the main page for logged in and visitors.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        if (session()->has('user')) {
            return  view('home');
        }else{
            return view('welcome');
        }
        
    }
}

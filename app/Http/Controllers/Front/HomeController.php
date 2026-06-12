<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;    
use Illuminate\Http\Request;

class HomeController extends Controller
{
    
    public function __construct(){}

    public function home()
    {
        return view('front.home');
    }
    
    public function privacy()
    {
        return view('front.privacy');
    }

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function index()
    {
        return view('home.index'); // Assuming you have a welcome view for the homepage
    }
}

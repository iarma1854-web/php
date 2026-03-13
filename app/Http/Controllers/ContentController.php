<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function index()
    {
  
        return "Welcome to the Premium Section! Your account is active.";
    }

    public function dashboard()
    {
        return "Your Control Panel / Dashboard.";
    }
}
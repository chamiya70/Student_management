<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Admincontroller extends Controller
{
    public function dashboard()
    {
        return view('admin-dashboard');
    }

    public function about()
    {
        return view('about');
    }

    public function student_form()
    {
        return view('student-form');
    }
}


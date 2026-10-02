<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class StudentController extends Controller
    {public function Student()
    {
        return view('student_form');
    }

    public function store(Request $request)
    {
        dd($request->all());
    }
}

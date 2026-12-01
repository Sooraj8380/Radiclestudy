<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function keralastate()
    {
        return view('user.courses.keralastate');
    }

    public function cbse()
    {
        return view('user.courses.cbse');
    }

    public function gcse()
    {
        return view('user.courses.gcse');
    }

    public function igcse()
    {
        return view('user.courses.igcse');
    }

    public function languages()
    {
        return view('user.courses.languages');
    }
}

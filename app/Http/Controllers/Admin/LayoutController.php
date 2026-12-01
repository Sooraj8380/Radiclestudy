<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LayoutController extends Controller
{
    public function admin_index()
    {
        return view('admin.layout');
    }

    public function faculty_index()
    {
        return view('faculty.layout');
    }

    public function student_index()
    {
        return view('students.layout');
    }
}

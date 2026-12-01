<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Curriculum;
use App\Models\Gallery;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get()->unique('subject_name');
        $reviews = Review::active()->latest()->get();

        return view('user.index', compact('curriculums', 'grades', 'subjects', 'reviews'));
    }

    public function about()
    {
        return view('user.about');
    }

   

    public function gallery()
    {
        $photos = Gallery::where('type', 'photo')->orderBy('updated_at', 'desc')->get();
        $videos = Gallery::where('type', 'video')->orderBy('updated_at', 'desc')->get();

        return view('user.gallery', compact('photos', 'videos'));
    }

    public function founder()
    {
        return view('user.founder');
    }

    public function userlayout()
    {
        return view('user.layout');
    }
}

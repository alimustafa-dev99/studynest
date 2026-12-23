<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;


class HomeController extends Controller
{
    public function index()
    {
        $courses = Course::with('instructor')->latest()->get();

        return view('home', compact('courses'));
    }

    public function studentPage(){
        return view('roles.student');
    }

    public function instructorPage() {
        return view('roles.instructor');
    }

    public function adminPage(){
        return view('roles.admin');

    }

}
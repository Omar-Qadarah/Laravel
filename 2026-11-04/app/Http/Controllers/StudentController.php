<?php

namespace App\Http\Controllers;

class StudentController extends Controller
{
    public function index()
    {
        $title = 'Student Information';
        $courses = ['PHP', 'Laravel', 'React'];
        $student = (object) ['name' => 'Omar', 'age' => 22];

        return view('student', compact('title', 'courses', 'student'));
    }
}

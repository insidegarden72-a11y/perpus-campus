<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Book;
use App\Models\Category;
use App\Models\Extracurricular;
use App\Models\Grade;
use App\Models\LessonMaterial;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;

class SchoolController extends Controller
{
    public function index()
    {
        return view('school.dashboard', [
            'students' => Student::count(),
            'teachers' => Teacher::count(),
            'subjects' => Subject::count(),
            'materials' => LessonMaterial::count(),
            'attendances' => Attendance::count(),
            'grades' => Grade::count(),
            'extracurriculars' => Extracurricular::count(),
            'books' => Book::count(),
            'categories' => Category::count(),
        ]);
    }
}

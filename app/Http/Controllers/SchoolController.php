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
use Illuminate\Support\Facades\Schema;

class SchoolController extends Controller
{
    public function index()
    {
        $hasStudentsTable = Schema::hasTable('students');
        $hasTeachersTable = Schema::hasTable('teachers');
        $hasSubjectsTable = Schema::hasTable('subjects');
        $hasMaterialsTable = Schema::hasTable('lesson_materials');
        $hasAttendancesTable = Schema::hasTable('attendances');
        $hasGradesTable = Schema::hasTable('grades');
        $hasExtracurricularsTable = Schema::hasTable('extracurriculars');
        $hasBooksTable = Schema::hasTable('books');
        $hasCategoriesTable = Schema::hasTable('categories');

        $latestBooks = $hasBooksTable
            ? Book::with('category')->latest('id')->get()
            : collect();

        return view('school.dashboard', [
            'students' => $hasStudentsTable ? Student::count() : 0,
            'teachers' => $hasTeachersTable ? Teacher::count() : 0,
            'subjects' => $hasSubjectsTable ? Subject::count() : 0,
            'materials' => $hasMaterialsTable ? LessonMaterial::count() : 0,
            'attendances' => $hasAttendancesTable ? Attendance::count() : 0,
            'grades' => $hasGradesTable ? Grade::count() : 0,
            'extracurriculars' => $hasExtracurricularsTable ? Extracurricular::count() : 0,
            'books' => $hasBooksTable ? Book::count() : 0,
            'categories' => $hasCategoriesTable ? Category::count() : 0,
            'latestBooks' => $latestBooks,
        ]);
    }
}

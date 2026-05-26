<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::with(['student', 'subject'])->latest()->get();

        return view('school.grades.index', compact('grades'));
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('school.grades.create', compact('students', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'type' => 'required|string|max:100',
            'score' => 'required|numeric|min:0|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        Grade::create($request->only(['student_id', 'subject_id', 'type', 'score', 'note']));

        return redirect()->route('grades.index')->with('success', 'Nilai siswa berhasil ditambahkan.');
    }

    public function edit(Grade $grade)
    {
        $students = Student::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('school.grades.edit', compact('grade', 'students', 'subjects'));
    }

    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'type' => 'required|string|max:100',
            'score' => 'required|numeric|min:0|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        $grade->update($request->only(['student_id', 'subject_id', 'type', 'score', 'note']));

        return redirect()->route('grades.index')->with('success', 'Nilai siswa berhasil diperbarui.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();

        return redirect()->route('grades.index')->with('success', 'Nilai siswa berhasil dihapus.');
    }
}

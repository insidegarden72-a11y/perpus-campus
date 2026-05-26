<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with(['student', 'subject'])->latest()->get();

        return view('school.attendances.index', compact('attendances'));
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('school.attendances.create', compact('students', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,alfa',
            'note' => 'nullable|string|max:500',
        ]);

        Attendance::create($request->only(['student_id', 'subject_id', 'date', 'status', 'note']));

        return redirect()->route('attendances.index')->with('success', 'Rekam kehadiran berhasil ditambahkan.');
    }

    public function edit(Attendance $attendance)
    {
        $students = Student::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('school.attendances.edit', compact('attendance', 'students', 'subjects'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,alfa',
            'note' => 'nullable|string|max:500',
        ]);

        $attendance->update($request->only(['student_id', 'subject_id', 'date', 'status', 'note']));

        return redirect()->route('attendances.index')->with('success', 'Rekam kehadiran berhasil diperbarui.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()->route('attendances.index')->with('success', 'Rekam kehadiran berhasil dihapus.');
    }
}

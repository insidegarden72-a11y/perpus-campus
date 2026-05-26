<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\Student;
use Illuminate\Http\Request;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $clubs = Extracurricular::withCount('students')->orderBy('name')->get();

        return view('school.extracurriculars.index', ['clubs' => $clubs]);
    }

    public function create()
    {
        return view('school.extracurriculars.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'coach' => 'nullable|string|max:255',
            'schedule' => 'nullable|string|max:255',
        ]);

        Extracurricular::create($request->only(['name', 'coach', 'schedule']));

        return redirect()->route('extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    public function edit(Extracurricular $extracurricular)
    {
        return view('school.extracurriculars.edit', ['club' => $extracurricular]);
    }

    public function update(Request $request, Extracurricular $extracurricular)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'coach' => 'nullable|string|max:255',
            'schedule' => 'nullable|string|max:255',
        ]);

        $extracurricular->update($request->only(['name', 'coach', 'schedule']));

        return redirect()->route('extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil diperbarui.');
    }

    public function destroy(Extracurricular $extracurricular)
    {
        $extracurricular->delete();

        return redirect()->route('extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }
}

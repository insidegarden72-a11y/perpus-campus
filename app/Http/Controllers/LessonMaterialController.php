<?php

namespace App\Http\Controllers;

use App\Models\LessonMaterial;
use App\Models\Subject;
use Illuminate\Http\Request;

class LessonMaterialController extends Controller
{
    public function index()
    {
        $materials = LessonMaterial::with('subject')->orderBy('published_at', 'desc')->get();

        return view('school.materials.index', compact('materials'));
    }

    public function create()
    {
        $subjects = Subject::orderBy('name')->get();

        return view('school.materials.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string|max:2000',
            'published_at' => 'nullable|date',
        ]);

        LessonMaterial::create($request->only(['subject_id', 'title', 'content', 'published_at']));

        return redirect()->route('materials.index')->with('success', 'Materi pelajaran berhasil ditambahkan.');
    }

    public function edit(LessonMaterial $material)
    {
        $subjects = Subject::orderBy('name')->get();

        return view('school.materials.edit', compact('material', 'subjects'));
    }

    public function update(Request $request, LessonMaterial $material)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string|max:2000',
            'published_at' => 'nullable|date',
        ]);

        $material->update($request->only(['subject_id', 'title', 'content', 'published_at']));

        return redirect()->route('materials.index')->with('success', 'Materi pelajaran berhasil diperbarui.');
    }

    public function destroy(LessonMaterial $material)
    {
        $material->delete();

        return redirect()->route('materials.index')->with('success', 'Materi pelajaran berhasil dihapus.');
    }
}

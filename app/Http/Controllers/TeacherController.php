<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::orderBy('tid')->paginate(10);
        return view('teachers.index', compact('teachers'));
    }

    public function show(int $id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('teachers.show', compact('teacher'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'tel' => 'required'
        ]);

        Teacher::create($request->all());

        return redirect()
            ->route('teachers.index')
            ->with('success', 'Teacher added.');
    }

    public function edit(int $id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, int $id)
    {
        $teacher = Teacher::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'tel' => 'required'
        ]);

        $teacher->update($request->all());

        return redirect()
            ->route('teachers.index')
            ->with('success', 'Teacher updated.');
    }

    public function destroy(int $id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();

        return redirect()
            ->route('teachers.index')
            ->with('success', 'Teacher deleted.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    // Show all teachers
    public function index()
    {
        $teachers = Teacher::all();

        return view('teachers.index', compact('teachers'));
    }

    // Show the form to create a teacher
    public function create()
    {
        $users = User::all();

        return view('teachers.create', compact('users'));
    }

    // Save a new teacher
    public function store(Request $request)
    {
        Teacher::create($request->all());

        return redirect()->route('teachers.index');
    }

    // Show a specific teacher
    public function show(string $id)
    {
        $teacher = Teacher::find($id);

        return view('teachers.show', compact('teacher'));
    }

    // Show the form to edit a teacher
    public function edit(string $id)
    {
        $teacher = Teacher::find($id);
        $users = User::all();

        return view('teachers.edit', compact('teacher', 'users'));
    }

    // Update a teacher
    public function update(Request $request, string $id)
    {
        $teacher = Teacher::find($id);

        $teacher->update($request->all());

        return redirect()->route('teachers.index');
    }

    // Delete a teacher
    public function destroy(string $id)
    {
        $teacher = Teacher::find($id);

        $teacher->delete();

        return redirect()->route('teachers.index');
    }
}

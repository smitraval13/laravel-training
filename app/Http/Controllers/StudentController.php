<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::latest()->get();
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:2|max:50',
            'last_name'  => 'required|min:2|max:50',
            'address'    => 'required|min:10',
            'email'      => 'required|email|unique:students,email',
            'dob'        => 'required|date',
            'category'   => 'required',
            'gender'     => 'required',
            'course'     => 'required|min:2|max:100',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
                        ->with('success', 'Student added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.create', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'first_name' => 'required|min:2|max:50',
            'last_name'  => 'required|min:2|max:50',
            'address'    => 'required|min:10',
            'email'      => 'required|email|unique:students,email,' . $student->id,
            'dob'        => 'required|date',
            'category'   => 'required',
            'gender'     => 'required',
            'course'     => 'required|min:2|max:100',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
                        ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student Deleted Successfully');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
  public function index(Request $request)
{
    $students = $this->students;
    
    // Add search filter
    if ($request->has('search')) {
        $search = strtolower($request->search);
        $students = array_filter($students, function($student) use ($search) {
            return str_contains(strtolower($student->name), $search) ||
                   str_contains(strtolower($student->email), $search) ||
                   str_contains(strtolower($student->major), $search);
        });
    }
    
    return view('students.index', ['students' => $students]);
}
    
    // Convert to objects if needed
    $students = array_map(function($item) {
        return (object) $item;
    }, $students);
    
    return view('students.index', compact('students'));
}

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'course' => 'required'
        ]);
        
        // For demo - just redirect with success message
        return redirect()->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    public function edit($id)
    {
        // Sample student data
        $student = ['id' => $id, 'name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '1234567890', 'course' => 'Computer Science'];
        
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    public function destroy($id)
    {
        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
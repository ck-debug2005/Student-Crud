public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:students',
        'major' => 'required'
    ]);

    Student::create($request->all());

    return redirect()->route('students.index')->with('success', 'Student added successfully!');
}
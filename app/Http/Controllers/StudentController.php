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
        $students = Student::latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    
      /**
     * Show the form to create a new student.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in the database.
     */
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email'       => 'nullable|email|unique:students,email',
            'phone'       => 'nullable|string|max:20',
            'gender'      => 'nullable|in:Male,Female',
            'birthdate'   => 'nullable|date',
            'address'     => 'nullable|string|max:500',
        ]);

        // Create the student
        Student::create($validated);

        // Redirect back to index with success message
        return redirect()->route('students.index')
                         ->with('success', 'Student created successfully.');
    }






    /**
     * Display the specified resource.
     */
   public function show($id)
{
    // Find the student or fail with 404
    $student = Student::findOrFail($id);

    // Return the show view with the student
    return view('students.show', compact('student'));
}

    /**
 * Show the form for editing a specific student.
 */
public function edit($id)
{
    // Find the student or fail with 404
    $student = Student::findOrFail($id);

    // Return the edit view with the student
    return view('students.edit', compact('student'));
}

    /**
 * Update the specified student in the database.
 */
public function update(Request $request, $id)
{
    $student = Student::findOrFail($id);

    // Validate input
    $validated = $request->validate([
        'first_name'  => 'required|string|max:255',
        'last_name'   => 'required|string|max:255',
        'middle_name' => 'nullable|string|max:255',
        'email'       => 'nullable|email|unique:students,email,' . $student->id,
        'phone'       => 'nullable|string|max:20',
        'gender'      => 'nullable|in:Male,Female',
        'birthdate'   => 'nullable|date',
        'address'     => 'nullable|string|max:500',
    ]);

    // Update student
    $student->update($validated);

    // Redirect back to index with success message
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
            ->with('success', 'Student deleted.');
    }


 

}

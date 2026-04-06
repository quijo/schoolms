<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
       public function index(Request $request)
{
    $query = Enrollment::with(['student', 'parent']);
    $levels = Enrollment::select('grade_levels')->distinct()->get();
    

    // 🔍 Search (student, parent, status)
    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->whereHas('student', function ($q2) use ($request) {
                $q2->where('name', 'like', '%' . $request->search . '%');
            })
            ->orWhereHas('parent', function ($q2) use ($request) {
                $q2->where('name', 'like', '%' . $request->search . '%');
            })
            ->orWhere('status', 'like', '%' . $request->search . '%');
        });
    }

    // 🎯 Filter by status
    if ($request->status) {
        $query->where('status', $request->status);
    }

    // 🎓 Filter by grade
    if ($request->grade) {
        $query->where(function ($q) use ($request) {
            $q->where('grade', $request->grade)
              ->orWhereHas('student', function ($q2) use ($request) {
                  $q2->where('grade', $request->grade);
              });
        });
    }

    $enrollments = $query->latest()->paginate(10)->withQueryString();

    return view('enrollments.index', compact('enrollments', 'levels', ));
}

    // 👁️ Show single enrollment
    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['student', 'parent', 'cashier', 'registrar', 'principal']);
        return view('enrollments.show', compact('enrollment'));
    }

    // ➕ Show create form
    public function create()
    {
        //get students name
        $students = Student::all();
        $requirements = "- Birth Certificate
- Report Card
- Photo";
$levels = Enrollment::select('grade_levels')->distinct()->get();

        return view('enrollments.create', compact( 'requirements', 'students', 'levels'));
    }

    // 💾 Store new enrollment
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:users,id',
            'parent_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
            'requirements' => 'nullable|array',
        ]);

        $enrollment = Enrollment::create([
            'student_id' => $validated['student_id'],
            'parent_id' => $validated['parent_id'] ?? null,
            'status' => 'pending',
            'submitted_at' => now(),
            'notes' => $validated['notes'] ?? null,
            'requirements' => $validated['requirements'] ?? null,
        ]);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment submitted successfully.');
    }



    // ✏️ Show edit form
    public function edit(Enrollment $enrollment)
    {
        $students = User::where('role', 'student')->get();
        $parents = User::where('role', 'parent')->get();
        $users = User::all();

        return view('enrollments.edit', compact('enrollment', 'students', 'parents', 'users'));
    }

    // 🔄 Update enrollment
    public function update(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:users,id',
            'parent_id' => 'nullable|exists:users,id',
            'status' => 'required|string',
            'notes' => 'nullable|string',
            'requirements' => 'nullable|array',
             'grade_level' => 'required|string|max:255', // added
        ]);

        $enrollment->update($validated);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment updated successfully.');
    }

    // ❌ Delete enrollment
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment deleted.');
    }

    // ✅ Approval flow (cashier → registrar → principal)
    public function approve(Request $request, Enrollment $enrollment)
    {
        $user = auth()->user();

        // CASHIER APPROVAL
        if ($user->can('approve enrollment cashier') && $enrollment->status === 'pending') {
            $enrollment->update([
                'status' => 'cashier_approved',
                'cashier_id' => $user->id,
                'cashier_approved_at' => now(),
            ]);

            return back()->with('success', 'Approved by cashier.');
        }

        // REGISTRAR APPROVAL
        if ($user->can('approve enrollment registrar') && $enrollment->status === 'cashier_approved') {
            $enrollment->update([
                'status' => 'registrar_approved',
                'registrar_id' => $user->id,
                'registrar_approved_at' => now(),
            ]);

            return back()->with('success', 'Approved by registrar.');
        }

        // PRINCIPAL APPROVAL
        if ($user->can('approve enrollment principal') && $enrollment->status === 'registrar_approved') {
            $enrollment->update([
                'status' => 'principal_approved',
                'principal_id' => $user->id,
                'principal_approved_at' => now(),
            ]);

            return back()->with('success', 'Approved by principal.');
        }

        return back()->with('error', 'You are not authorized or invalid approval step.');
    }
}
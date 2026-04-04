<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of enrollments based on user role.
     */
    public function index()
    
    {

    $enrollments = Enrollment::latest()->paginate(15);

  
        
        $user = Auth::user();
        $query = Enrollment::with(['student', 'parent']);
     

        if ($user->hasRole('student')) {
            $query->where('student_id', $user->id);
        } elseif ($user->hasRole('parent')) {
            $query->where('parent_id', $user->id);
        } elseif ($user->hasRole('cashier')) {
            $query->where('status', 'pending');
        } elseif ($user->hasRole('registrar')) {
            $query->where('status', 'cashier_approved');
        } elseif ($user->hasRole('principal')) {
            $query->where('status', 'registrar_approved');
        } elseif ($user->hasRole('admin')) {
            // Admin sees all
        } else {
            abort(403);
        }

        $enrollments = $query->latest()->paginate(15);
       
      
        

        return view('enrollments.index', compact('enrollments',));
    }

    /**
     * Show the form for creating a new enrollment.
     */
    public function create()
    {
        $user = Auth::user();

        if (! $user->can('submit enrollment')) {
            abort(403);
        }

        if ($user->hasRole('parent')) {
            $students = User::role('student')->get();
        } elseif ($user->hasRole('student')) {
            $students = collect([$user]);
        } else {
            $students = collect();
        }
        $students = User::role('student')
    ->orderBy('name')
    ->get();
        return view('enrollments.create', compact('students'));
    }

    /**
     * Store a newly created enrollment.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
        ]);

        $user = Auth::user();
        $studentId = $request->input('student_id');

        // Check permissions
        if ($user->hasRole('student') && $user->id != $studentId) {
            abort(403);
        }
        if ($user->hasRole('parent')) {
            // Assume parents can enroll any student, or check relationship
        }

        Enrollment::create([
            'student_id' => $studentId,
            'parent_id' => $user->hasRole('parent') ? $user->id : null,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment submitted successfully.');
    }

    /**
     * Display the specified enrollment.
     */
    public function show(Enrollment $enrollment)
    {
        $this->authorizeEnrollment($enrollment);

        return view('enrollments.show', compact('enrollment'));
    }

    /**
     * Approve enrollment at current step.
     */
    public function approve(Request $request, Enrollment $enrollment)
    {
        $this->authorizeEnrollment($enrollment);

        $user = Auth::user();
        $action = $request->input('action'); // approve or reject
        $notes = $request->input('notes');

        if ($action === 'reject') {
            $enrollment->update([
                'status' => 'rejected',
                'notes' => $notes,
            ]);
            return redirect()->route('enrollments.index')->with('success', 'Enrollment rejected.');
        }

        // Approve based on role
        if ($user->hasRole('cashier') && $enrollment->status === 'pending') {
            $enrollment->update([
                'status' => 'cashier_approved',
                'cashier_approved_at' => now(),
                'cashier_id' => $user->id,
                'notes' => $notes,
            ]);
        } elseif ($user->hasRole('registrar') && $enrollment->status === 'cashier_approved') {
            $enrollment->update([
                'status' => 'registrar_approved',
                'registrar_approved_at' => now(),
                'registrar_id' => $user->id,
                'requirements' => $request->input('requirements'), // if needed
                'notes' => $notes,
            ]);
        } elseif ($user->hasRole('principal') && $enrollment->status === 'registrar_approved') {
            $enrollment->update([
                'status' => 'enrolled',
                'principal_approved_at' => now(),
                'principal_id' => $user->id,
                'notes' => $notes,
            ]);
        } else {
            abort(403);
        }

        return redirect()->route('enrollments.index')->with('success', 'Enrollment approved.');
    }

    /**
     * Authorize access to enrollment based on role.
     */
    private function authorizeEnrollment(Enrollment $enrollment)
    {
        $user = Auth::user();

        if ($user->hasRole('student') && $enrollment->student_id !== $user->id) {
            abort(403);
        }
        if ($user->hasRole('parent') && $enrollment->parent_id !== $user->id) {
            abort(403);
        }
        if ($user->hasRole('cashier') && !in_array($enrollment->status, ['pending'])) {
            abort(403);
        }
        if ($user->hasRole('registrar') && !in_array($enrollment->status, ['cashier_approved'])) {
            abort(403);
        }
        if ($user->hasRole('principal') && !in_array($enrollment->status, ['registrar_approved'])) {
            abort(403);
        }
        // Admin can see all
    }
}

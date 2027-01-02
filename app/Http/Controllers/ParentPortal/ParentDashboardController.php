<?php
namespace App\Http\Controllers\ParentPortal;
use App\Http\Controllers\Controller;
use App\Models\Student;
class ParentDashboardController extends Controller
{
    public function __invoke()
    {
        $student = Student::with(['ageGroup','invoices.payments'])->findOrFail(session('parent_student_id'));
        $invoices = $student->invoices()->with('payments')->latest('billing_year')->latest('billing_month')->get();
        $attendances = $student->attendances()->latest('attendance_date')->take(8)->get();
        return view('parent.dashboard', compact('student','invoices','attendances'));
    }
}

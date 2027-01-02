<?php
namespace App\Http\Controllers\ParentPortal;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
class ParentAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $attendances = Attendance::where('student_id', session('parent_student_id'))
            ->when($request->month, fn($q) => $q->whereMonth('attendance_date', $request->month))
            ->when($request->year, fn($q) => $q->whereYear('attendance_date', $request->year))
            ->latest('attendance_date')->paginate(20)->withQueryString();
        return view('parent.attendance.index', compact('attendances'));
    }
}

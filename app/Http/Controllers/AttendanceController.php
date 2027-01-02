<?php
namespace App\Http\Controllers;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', today()->toDateString());
        $students = Student::with(['ageGroup','attendances'=>fn($q)=>$q->whereDate('attendance_date',$date)])
            ->where('status','aktif')->when($request->group,fn($q)=>$q->where('age_group_id',$request->group))->orderBy('full_name')->paginate(30)->withQueryString();
        $groups = \App\Models\AgeGroup::orderBy('min_age')->get();
        return view('attendance.index',compact('students','groups','date'));
    }
    public function store(Request $request)
    {
        $data = $request->validate(['attendance_date'=>'required|date','records'=>'required|array','records.*.status'=>'required|in:hadir,izin,sakit,alpa','records.*.notes'=>'nullable|string|max:500']);
        foreach ($data['records'] as $studentId=>$record) {
            if (Student::whereKey($studentId)->exists()) Attendance::updateOrCreate(['student_id'=>$studentId,'attendance_date'=>$data['attendance_date']],$record);
        }
        return back()->with('success','Absensi berhasil disimpan.');
    }
}

<?php
namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\AgeGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
class StudentController extends Controller
{
    public function index(Request $r)
    {
        $students = Student::with('ageGroup')->when($r->search,fn($q)=>$q->where(fn($s)=>$s->where('full_name','like','%'.$r->search.'%')->orWhere('student_code','like','%'.$r->search.'%')))->when($r->group,fn($q)=>$q->where('age_group_id',$r->group))->orderBy('full_name')->paginate(15)->withQueryString();
        $groups = AgeGroup::orderBy('min_age')->get(); return view('students.index',compact('students','groups'));
    }
    public function create() { $groups=AgeGroup::where('is_active',true)->orderBy('min_age')->get(); return view('students.create',compact('groups')); }
    public function store(Request $r)
    {
        $data=$this->validated($r); $photo=$data['photo']??null; unset($data['photo']);
        $data['parent_password']=Hash::make('12345678');
        $data['student_code']='TEMP-'.strtoupper(\Illuminate\Support\Str::random(10));
        $student=Student::create($data);
        $student->update(['student_code'=>'EBF'.str_pad((string)$student->id,4,'0',STR_PAD_LEFT)]);
        if($photo) $student->update(['photo_path'=>$photo->store('students','public')]);
        return redirect()->route('siswa.index')->with('success','Siswa berhasil ditambahkan. ID Login Orang Tua: '.$student->student_code.'. Password awal: 12345678.');
    }
    public function edit(Student $student) { $groups=AgeGroup::where('is_active',true)->orderBy('min_age')->get(); return view('students.edit',compact('student','groups')); }
    public function update(Request $r,Student $student)
    {
        $data=$this->validated($r); $photo=$data['photo']??null; unset($data['photo']);
        if($photo){ if($student->photo_path) Storage::disk('public')->delete($student->photo_path); $data['photo_path']=$photo->store('students','public'); }
        if($r->boolean('reset_parent_password')) $data['parent_password']=Hash::make('12345678');
        $student->update($data); return redirect()->route('siswa.index')->with('success','Data siswa berhasil diperbarui.'.($r->boolean('reset_parent_password')?' Password orang tua direset ke 12345678.':''));
    }
    public function destroy(Student $student)
    {
        if($student->invoices()->exists()){ $student->update(['status'=>'tidak aktif']); return back()->with('success','Siswa memiliki riwayat transaksi, sehingga status diubah menjadi tidak aktif.'); }
        if($student->photo_path) Storage::disk('public')->delete($student->photo_path); $student->delete(); return back()->with('success','Data siswa dihapus.');
    }
    private function validated(Request $r): array
    {
        return $r->validate([
            'full_name'=>'required|string|max:150','photo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'gender'=>'required|in:L,P','birth_date'=>'required|date|before_or_equal:today',
            'kia_number'=>'nullable|string|max:80','birth_certificate_number'=>'nullable|string|max:100',
            'age_group_id'=>'required|exists:age_groups,id','monthly_spp'=>'required|integer',
            'parent_name'=>'required|string|max:150','parent_whatsapp'=>'required|string|max:25',
            'joined_at'=>'required|date','status'=>'required|in:aktif,tidak aktif',
        ]);
    }
}

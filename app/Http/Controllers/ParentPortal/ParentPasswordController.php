<?php
namespace App\Http\Controllers\ParentPortal;
use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class ParentPasswordController extends Controller
{
    public function edit() { return view('parent.password'); }
    public function update(Request $request)
    {
        $data=$request->validate(['current_password'=>'required|string','password'=>'required|string|min:8|confirmed']);
        $student=Student::findOrFail(session('parent_student_id'));
        if(!Hash::check($data['current_password'],$student->parent_password)) return back()->withErrors(['current_password'=>'Password saat ini tidak sesuai.']);
        $student->update(['parent_password'=>Hash::make($data['password'])]);
        return back()->with('success','Password berhasil diperbarui.');
    }
}

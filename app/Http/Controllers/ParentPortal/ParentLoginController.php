<?php
namespace App\Http\Controllers\ParentPortal;
use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class ParentLoginController extends Controller
{
    public function show() { return view('parent.auth.login'); }
    public function login(Request $request)
    {
        $data = $request->validate(['student_code' => 'required|string|max:30', 'password' => 'required|string']);
        $student = Student::where('student_code', strtoupper(trim($data['student_code'])))->where('status', 'aktif')->first();
        if (!$student || !$student->parent_password || !Hash::check($data['password'], $student->parent_password)) {
            return back()->withErrors(['student_code' => 'ID siswa atau password tidak sesuai.'])->onlyInput('student_code');
        }
        $request->session()->regenerate();
        $request->session()->put('parent_student_id', $student->id);
        return redirect()->route('parent.dashboard');
    }
    public function logout(Request $request)
    {
        $request->session()->forget('parent_student_id');
        $request->session()->regenerateToken();
        return redirect()->route('parent.login')->with('success', 'Anda berhasil keluar.');
    }
}

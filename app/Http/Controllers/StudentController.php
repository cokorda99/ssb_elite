<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\AgeGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index(Request $r)
    {
        $students = Student::with('ageGroup')
            ->when($r->search, fn ($q) => $q->where(fn ($sub) => $sub
                ->where('full_name', 'like', '%' . $r->search . '%')
                ->orWhere('student_code', 'like', '%' . $r->search . '%')))
            ->when($r->group, fn ($q) => $q->where('age_group_id', $r->group))
            ->orderBy('full_name')->paginate(15)->withQueryString();

        $groups = AgeGroup::orderBy('min_age')->get();
        return view('students.index', compact('students', 'groups'));
    }

    public function create()
    {
        $groups = AgeGroup::where('is_active', true)->orderBy('min_age')->get();
        return view('students.create', compact('groups'));
    }

    public function store(Request $r)
    {
        $data = $this->validated($r);
        $data['student_code'] = 'EBF-' . strtoupper(Str::random(6));
        Student::create($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        $groups = AgeGroup::where('is_active', true)->orderBy('min_age')->get();
        return view('students.edit', compact('student', 'groups'));
    }

    public function update(Request $r, Student $student)
    {
        $student->update($this->validated($r));
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        if ($student->invoices()->exists()) {
            $student->update(['status' => 'tidak aktif']);
            return back()->with('success', 'Siswa memiliki riwayat tagihan, sehingga status diubah menjadi tidak aktif.');
        }

        $student->delete();
        return back()->with('success', 'Data siswa dihapus.');
    }

    private function validated(Request $r): array
    {
        return $r->validate([
            'full_name' => 'required|string|max:150',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date|before_or_equal:today',
            'age_group_id' => 'required|exists:age_groups,id',
            'monthly_spp' => 'required|integer|min:1|max:999999999',
            'parent_name' => 'required|string|max:150',
            'parent_whatsapp' => 'required|string|max:25',
            'joined_at' => 'required|date',
            'status' => 'required|in:aktif,tidak aktif',
        ]);
    }
}

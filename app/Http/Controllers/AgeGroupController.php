<?php

namespace App\Http\Controllers;

use App\Models\AgeGroup;
use Illuminate\Http\Request;

class AgeGroupController extends Controller
{
    public function index()
    {
        $groups = AgeGroup::withCount('students')->orderBy('min_age')->paginate(12);
        return view('age-groups.index', compact('groups'));
    }

    public function create() { return view('age-groups.create'); }

    public function store(Request $r)
    {
        AgeGroup::create($this->validated($r));
        return redirect()->route('kelompok-usia.index')->with('success', 'Kelompok usia berhasil ditambahkan.');
    }

    public function edit(AgeGroup $ageGroup) { return view('age-groups.edit', compact('ageGroup')); }

    public function update(Request $r, AgeGroup $ageGroup)
    {
        $ageGroup->update($this->validated($r));
        return redirect()->route('kelompok-usia.index')->with('success', 'Kelompok usia berhasil diperbarui.');
    }

    public function destroy(AgeGroup $ageGroup)
    {
        if ($ageGroup->students()->exists()) {
            return back()->with('error', 'Kelompok masih memiliki siswa. Pindahkan siswa terlebih dahulu.');
        }
        $ageGroup->delete();
        return back()->with('success', 'Kelompok usia dihapus.');
    }

    private function validated(Request $r): array
    {
        return $r->validate([
            'name' => 'required|string|max:80',
            'min_age' => 'required|integer|min:0|max:25',
            'max_age' => 'required|integer|min:0|max:25|gte:min_age',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]) + ['is_active' => $r->boolean('is_active')];
    }
}

<?php
namespace App\Http\Controllers;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class TournamentController extends Controller
{
    public function index() { $tournaments = Tournament::latest('event_at')->paginate(15); return view('tournaments.index', compact('tournaments')); }
    public function create() { return view('tournaments.create'); }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('banner')) $data['banner_path'] = $request->file('banner')->store('tournaments','public');
        unset($data['banner']); Tournament::create($data);
        return redirect()->route('tournaments.index')->with('success','Turnamen berhasil ditambahkan.');
    }
    public function edit(Tournament $tournament) { return view('tournaments.edit', compact('tournament')); }
    public function update(Request $request, Tournament $tournament)
    {
        $data = $this->validated($request);
        if ($request->hasFile('banner')) {
            if ($tournament->banner_path) Storage::disk('public')->delete($tournament->banner_path);
            $data['banner_path'] = $request->file('banner')->store('tournaments','public');
        }
        unset($data['banner']); $tournament->update($data);
        return redirect()->route('tournaments.index')->with('success','Turnamen berhasil diperbarui.');
    }
    public function destroy(Tournament $tournament)
    {
        if ($tournament->banner_path) Storage::disk('public')->delete($tournament->banner_path);
        $tournament->delete(); return back()->with('success','Turnamen berhasil dihapus.');
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'title'=>'required|string|max:180','banner'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'event_at'=>'required|date','location'=>'required|string|max:180','description'=>'required|string|max:5000',
            'age_level'=>'required|string|max:120','status'=>'required|in:draft,published',
        ]);
    }
}

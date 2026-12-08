<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Competency;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function index(Request $request): View
    {
        $query = Assessment::with(['user', 'competency.material', 'assessor'])
            ->latest('date');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('competency_id')) {
            $query->where('competency_id', $request->integer('competency_id'));
        }

        $penilaianList = $query->get();
        $trashedList = Assessment::onlyTrashed()->with(['user', 'competency'])->latest('deleted_at')->get();
        $murids = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get();
        $kompetensiList = Competency::with('material')->orderBy('material_id')->get();

        return view('pelatih.penilaian.index', compact('penilaianList', 'trashedList', 'murids', 'kompetensiList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:ms_users,id'],
            'competency_id' => ['required', 'exists:ms_competencies,id'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string'],
            'date' => ['required', 'date'],
        ]);

        $score = (int) $validated['score'];
        Assessment::create([
            'user_id' => $validated['user_id'],
            'competency_id' => $validated['competency_id'],
            'score' => $score,
            'grade_predicate' => Assessment::calculatePredicate($score),
            'feedback' => $validated['feedback'] ?? null,
            'assessed_by' => $request->user()->id,
            'date' => $validated['date'],
        ]);

        return redirect()->route('pelatih.penilaian.index')->with('success', 'Penilaian kompetensi berhasil disimpan.');
    }

    public function edit(Assessment $penilaian): View
    {
        $penilaian->load(['user', 'competency']);
        $murids = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get();
        $kompetensiList = Competency::with('material')->orderBy('material_id')->get();

        return view('pelatih.penilaian.edit', compact('penilaian', 'murids', 'kompetensiList'));
    }

    public function update(Request $request, Assessment $penilaian): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:ms_users,id'],
            'competency_id' => ['required', 'exists:ms_competencies,id'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string'],
            'date' => ['required', 'date'],
        ]);

        $score = (int) $validated['score'];
        $penilaian->update([
            'user_id' => $validated['user_id'],
            'competency_id' => $validated['competency_id'],
            'score' => $score,
            'grade_predicate' => Assessment::calculatePredicate($score),
            'feedback' => $validated['feedback'] ?? null,
            'date' => $validated['date'],
        ]);

        return redirect()->route('pelatih.penilaian.index')->with('success', 'Data penilaian berhasil diperbarui.');
    }

    public function destroy(Assessment $penilaian): RedirectResponse
    {
        $penilaian->delete();

        return redirect()->route('pelatih.penilaian.index')->with('success', 'Data penilaian dihapus sementara dan dapat dipulihkan.');
    }

    public function restore(int $id): RedirectResponse
    {
        $penilaian = Assessment::onlyTrashed()->findOrFail($id);
        $penilaian->restore();

        return redirect()->route('pelatih.penilaian.index')->with('success', 'Data penilaian berhasil dipulihkan.');
    }

    public function muridIndex(Request $request): View
    {
        $penilaianList = Assessment::with(['competency.material', 'assessor'])
            ->where('user_id', $request->user()->id)
            ->latest('date')
            ->get();

        $avgScore = $penilaianList->count() > 0 ? round($penilaianList->avg('score'), 1) : 0;

        return view('murid.penilaian', compact('penilaianList', 'avgScore'));
    }
}

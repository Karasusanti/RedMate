<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialAttachment;
use App\Models\ReadingProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MateriController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $materis = Material::roots()
            ->with(['children', 'attachments'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('material_code', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->get();

        $completedSubIds = [];

        if ($request->user()?->isMurid()) {
            $completedSubIds = ReadingProgress::where('user_id', $request->user()->id)
                ->where('status', 'completed')
                ->pluck('material_id')
                ->all();
        }

        return view('materi.index', compact('materis', 'completedSubIds', 'search'));
    }

    public function show(Request $request, Material $materi): View
    {
        if ($materi->parent_id !== null) {
            $materi = $materi->parent ?? $materi;
        }

        $materi->load(['children', 'attachments', 'competencies']);
        $completedSubIds = [];

        if ($request->user()?->isMurid()) {
            $completedSubIds = ReadingProgress::where('user_id', $request->user()->id)
                ->where('status', 'completed')
                ->pluck('material_id')
                ->all();
        }

        return view('materi.show', compact('materi', 'completedSubIds'));
    }

    public function toggleProgres(Request $request, Material $subMateri): RedirectResponse
    {
        $user = $request->user();
        $existing = ReadingProgress::where('user_id', $user->id)
            ->where('material_id', $subMateri->id)
            ->first();

        if ($existing && $existing->status === 'completed') {
            $existing->update(['status' => 'in_progress', 'completed_at' => null]);
            $msg = 'Status bab diubah ke sedang dibaca.';
        } else {
            ReadingProgress::updateOrCreate(
                ['user_id' => $user->id, 'material_id' => $subMateri->id],
                ['status' => 'completed', 'completed_at' => now()]
            );
            $msg = 'Bab ditandai selesai dibaca.';
        }

        return back()->with('success', $msg);
    }

    public function manage(): View
    {
        $materis = Material::roots()->withCount(['children', 'attachments'])->orderBy('sort_order')->get();
        $trashedMateris = Material::onlyTrashed()->roots()->orderBy('sort_order')->get();

        return view('pelatih.materi.index', compact('materis', 'trashedMateris'));
    }

    public function create(): View
    {
        $nextSortOrder = (Material::roots()->max('sort_order') ?? 0) + 1;

        return view('pelatih.materi.create', compact('nextSortOrder'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'material_code' => ['required', 'string', 'max:50', 'unique:ms_materials,material_code'],
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
        ]);

        $materi = Material::create([
            ...$validated,
            'parent_id' => null,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('pelatih.materi.edit', $materi)->with('success', 'Materi baru berhasil disimpan.');
    }

    public function edit(Material $materi): View
    {
        $materi->load(['children', 'attachments']);

        return view('pelatih.materi.edit', compact('materi'));
    }

    public function update(Request $request, Material $materi): RedirectResponse
    {
        $validated = $request->validate([
            'material_code' => ['required', 'string', 'max:50', "unique:ms_materials,material_code,{$materi->id},id"],
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
        ]);

        $materi->update($validated);

        return back()->with('success', 'Perubahan materi berhasil disimpan.');
    }

    public function destroy(Material $materi): RedirectResponse
    {
        $materi->delete();

        return redirect()->route('pelatih.materi.index')->with('success', 'Materi berhasil dihapus (dapat dipulihkan).');
    }

    public function restore(int $id): RedirectResponse
    {
        $materi = Material::onlyTrashed()->findOrFail($id);
        $materi->restore();

        return redirect()->route('pelatih.materi.index')->with('success', 'Materi berhasil dipulihkan.');
    }

    public function storeSubMateri(Request $request, Material $materi): RedirectResponse
    {
        $validated = $request->validate([
            'material_code' => ['nullable', 'string', 'max:50', 'unique:ms_materials,material_code'],
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:1'],
        ]);

        $materi->children()->create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Sub-materi berhasil ditambahkan.');
    }

    public function destroySubMateri(Material $subMateri): RedirectResponse
    {
        $subMateri->delete();

        return back()->with('success', 'Sub-materi dihapus.');
    }

    public function storeLampiran(Request $request, Material $materi): RedirectResponse
    {
        $validated = $request->validate([
            'file_type' => ['required', 'in:pdf,image,video,document,link'],
            'file_path' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $materi->attachments()->create($validated);

        return back()->with('success', 'Lampiran berhasil ditambahkan.');
    }

    public function destroyLampiran(MaterialAttachment $lampiran): RedirectResponse
    {
        $lampiran->delete();

        return back()->with('success', 'Lampiran dihapus.');
    }
}

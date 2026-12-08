<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(): View
    {
        $sesiList = AttendanceSession::query()
            ->withCount([
                'attendances as present_count' => fn ($q) => $q->where('status', 'present'),
                'attendances as excused_count' => fn ($q) => $q->where('status', 'excused'),
                'attendances as sick_count' => fn ($q) => $q->where('status', 'sick'),
                'attendances as absent_count' => fn ($q) => $q->where('status', 'absent'),
            ])
            ->latest('date')
            ->get();

        $trashedSesi = AttendanceSession::onlyTrashed()->latest('deleted_at')->get();
        $activityTypes = AttendanceSession::defaultActivityTypes();
        $statusOptions = Attendance::statusOptions();
        $murids = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get();

        return view('pelatih.absensi.index', compact('sesiList', 'trashedSesi', 'activityTypes', 'statusOptions', 'murids'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'activity_type' => ['required', 'string', 'max:100'],
            'activity_points' => ['required', 'integer', 'min:0', 'max:100'],
            'session_name' => ['required', 'string', 'max:150'],
            'date' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'statuses' => ['nullable', 'array'],
            'statuses.*' => ['required', 'in:present,excused,sick,absent'],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'string', 'max:255'],
        ]);

        $sesi = DB::transaction(function () use ($validated, $request) {
            $sesi = AttendanceSession::create([
                'activity_type' => $validated['activity_type'],
                'activity_points' => $validated['activity_points'],
                'session_name' => $validated['session_name'],
                'date' => $validated['date'],
                'location' => $validated['location'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            foreach ($validated['statuses'] ?? [] as $userId => $status) {
                if (User::where('id', $userId)->where('role', 'murid')->exists()) {
                    Attendance::create([
                        'session_id' => $sesi->id,
                        'user_id' => $userId,
                        'status' => $status,
                        'notes' => $validated['notes'][$userId] ?? null,
                        'recorded_at' => now(),
                    ]);
                }
            }

            return $sesi;
        });

        return redirect()->route('pelatih.absensi.edit', $sesi)->with('success', 'Sesi absensi berhasil disimpan.');
    }

    public function edit(AttendanceSession $sesi): View
    {
        $sesi->load('attendances');
        $activityTypes = AttendanceSession::defaultActivityTypes();
        $statusOptions = Attendance::statusOptions();
        $murids = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get();
        $absensiMap = $sesi->attendances->keyBy('user_id');

        return view('pelatih.absensi.edit', compact('sesi', 'activityTypes', 'statusOptions', 'murids', 'absensiMap'));
    }

    public function update(Request $request, AttendanceSession $sesi): RedirectResponse
    {
        $validated = $request->validate([
            'activity_type' => ['required', 'string', 'max:100'],
            'activity_points' => ['required', 'integer', 'min:0', 'max:100'],
            'session_name' => ['required', 'string', 'max:150'],
            'date' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'statuses' => ['nullable', 'array'],
            'statuses.*' => ['required', 'in:present,excused,sick,absent'],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($sesi, $validated) {
            $sesi->update([
                'activity_type' => $validated['activity_type'],
                'activity_points' => $validated['activity_points'],
                'session_name' => $validated['session_name'],
                'date' => $validated['date'],
                'location' => $validated['location'] ?? null,
            ]);

            foreach ($validated['statuses'] ?? [] as $userId => $status) {
                if (User::where('id', $userId)->where('role', 'murid')->exists()) {
                    Attendance::updateOrCreate(
                        ['session_id' => $sesi->id, 'user_id' => $userId],
                        [
                            'status' => $status,
                            'notes' => $validated['notes'][$userId] ?? null,
                            'recorded_at' => now(),
                        ]
                    );
                }
            }
        });

        return redirect()->route('pelatih.absensi.index')->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function destroy(AttendanceSession $sesi): RedirectResponse
    {
        $sesi->delete();

        return redirect()->route('pelatih.absensi.index')->with('success', 'Sesi absensi dihapus sementara dan dapat dipulihkan.');
    }

    public function restore(int $id): RedirectResponse
    {
        $sesi = AttendanceSession::onlyTrashed()->findOrFail($id);
        $sesi->restore();

        return redirect()->route('pelatih.absensi.index')->with('success', 'Sesi absensi berhasil dipulihkan.');
    }

    public function muridIndex(Request $request): View
    {
        $user = $request->user();
        $riwayat = Attendance::with('session')
            ->whereHas('session')
            ->where('user_id', $user->id)
            ->latest('recorded_at')
            ->get();

        $summary = [
            'present' => $riwayat->where('status', 'present')->count(),
            'excused' => $riwayat->where('status', 'excused')->count(),
            'sick' => $riwayat->where('status', 'sick')->count(),
            'absent' => $riwayat->where('status', 'absent')->count(),
            'points' => $riwayat->where('status', 'present')->sum(fn ($item) => $item->session->activity_points ?? 0),
        ];

        return view('murid.absensi', compact('riwayat', 'summary'));
    }
}

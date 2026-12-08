<?php

namespace App\Http\Controllers;

use App\Models\DutySchedule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DutyScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $query = DutySchedule::with(['user', 'creator'])
            ->orderByDesc('duty_date')
            ->orderBy('start_time');

        if ($request->filled('duty_type')) {
            $query->where('duty_type', $request->string('duty_type')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $schedules = $query->get();
        $murids = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get();
        $dutyTypes = DutySchedule::dutyTypeOptions();
        $statusOptions = DutySchedule::statusOptions();

        return view('pelatih.piket.index', compact('schedules', 'murids', 'dutyTypes', 'statusOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'exists:ms_users,id',
                Rule::unique('tb_duty_schedules', 'user_id')->where(fn ($q) => $q
                    ->where('duty_type', $request->input('duty_type'))
                    ->where('duty_date', $request->input('duty_date'))),
            ],
            'duty_type' => ['required', 'in:ceremony,infirmary'],
            'duty_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'post_assignment' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:scheduled,present,excused,substituted'],
            'notes' => ['nullable', 'string'],
        ], [
            'user_id.unique' => 'Anggota tersebut sudah memiliki jadwal piket dengan jenis dan tanggal yang sama.',
        ]);

        DutySchedule::create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('pelatih.piket.index')->with('success', 'Jadwal piket berhasil ditambahkan.');
    }

    public function edit(DutySchedule $dutySchedule): View
    {
        $dutySchedule->load('user');
        $murids = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get();
        $dutyTypes = DutySchedule::dutyTypeOptions();
        $statusOptions = DutySchedule::statusOptions();

        return view('pelatih.piket.edit', compact('dutySchedule', 'murids', 'dutyTypes', 'statusOptions'));
    }

    public function update(Request $request, DutySchedule $dutySchedule): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'exists:ms_users,id',
                Rule::unique('tb_duty_schedules', 'user_id')
                    ->where(fn ($q) => $q
                        ->where('duty_type', $request->input('duty_type'))
                        ->where('duty_date', $request->input('duty_date')))
                    ->ignore($dutySchedule->id),
            ],
            'duty_type' => ['required', 'in:ceremony,infirmary'],
            'duty_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'post_assignment' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:scheduled,present,excused,substituted'],
            'notes' => ['nullable', 'string'],
        ], [
            'user_id.unique' => 'Anggota tersebut sudah memiliki jadwal piket dengan jenis dan tanggal yang sama.',
        ]);

        $dutySchedule->update($validated);

        return redirect()->route('pelatih.piket.index')->with('success', 'Jadwal piket berhasil diperbarui.');
    }

    public function destroy(DutySchedule $dutySchedule): RedirectResponse
    {
        $dutySchedule->delete();

        return redirect()->route('pelatih.piket.index')->with('success', 'Jadwal piket berhasil dihapus.');
    }

    public function muridIndex(Request $request): View
    {
        $user = $request->user();

        $mySchedules = DutySchedule::with('creator')
            ->where('user_id', $user->id)
            ->orderByDesc('duty_date')
            ->orderBy('start_time')
            ->get();

        $upcomingAll = DutySchedule::with('user')
            ->whereDate('duty_date', '>=', today())
            ->orderBy('duty_date')
            ->orderBy('start_time')
            ->get();

        $summary = [
            'total' => $mySchedules->count(),
            'scheduled' => $mySchedules->where('status', 'scheduled')->count(),
            'present' => $mySchedules->where('status', 'present')->count(),
            'infirmary' => $mySchedules->where('duty_type', 'infirmary')->count(),
            'ceremony' => $mySchedules->where('duty_type', 'ceremony')->count(),
        ];

        return view('murid.piket', compact('mySchedules', 'upcomingAll', 'summary'));
    }
}

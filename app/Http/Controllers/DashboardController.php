<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\DutySchedule;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\ReadingProgress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function pelatih(): View
    {
        $totalMurid = User::where('role', 'murid')->where('is_active', true)->count();
        $totalMateri = Material::roots()->count();
        $totalSesiAbsensi = AttendanceSession::count();
        $sesiQuizAktif = Quiz::with('material')
            ->where('session_status', 'ongoing')
            ->where('is_active', true)
            ->get();

        $recentAbsensi = AttendanceSession::withCount('attendances')
            ->latest('date')
            ->take(5)
            ->get();

        $recentPenilaian = Assessment::with(['user', 'competency'])
            ->latest('date')
            ->take(5)
            ->get();

        $upcomingDuties = DutySchedule::with('user')
            ->whereDate('duty_date', '>=', today())
            ->orderBy('duty_date')
            ->orderBy('start_time')
            ->take(6)
            ->get();

        return view('pelatih.dashboard', compact(
            'totalMurid',
            'totalMateri',
            'totalSesiAbsensi',
            'sesiQuizAktif',
            'recentAbsensi',
            'recentPenilaian',
            'upcomingDuties'
        ));
    }

    public function murid(Request $request): View
    {
        $user = $request->user();
        $materis = Material::roots()->with('children')->orderBy('sort_order')->get();

        $totalSubMateri = Material::subMaterials()->count();
        $selesaiSubMateri = ReadingProgress::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $absensiCounts = [
            'present' => Attendance::where('user_id', $user->id)->where('status', 'present')->count(),
            'excused' => Attendance::where('user_id', $user->id)->where('status', 'excused')->count(),
            'sick' => Attendance::where('user_id', $user->id)->where('status', 'sick')->count(),
            'absent' => Attendance::where('user_id', $user->id)->where('status', 'absent')->count(),
        ];

        $penilaianList = Assessment::with('competency.material')
            ->where('user_id', $user->id)
            ->latest('date')
            ->get();

        $avgScore = $penilaianList->count() > 0 ? round($penilaianList->avg('score'), 1) : 0;

        $recentAttempts = QuizAttempt::with('quiz')
            ->where('user_id', $user->id)
            ->latest('started_at')
            ->take(4)
            ->get();

        $upcomingDuties = DutySchedule::where('user_id', $user->id)
            ->whereDate('duty_date', '>=', today())
            ->orderBy('duty_date')
            ->orderBy('start_time')
            ->take(4)
            ->get();

        return view('murid.dashboard', compact(
            'user',
            'materis',
            'totalSubMateri',
            'selesaiSubMateri',
            'absensiCounts',
            'penilaianList',
            'avgScore',
            'recentAttempts',
            'upcomingDuties'
        ));
    }
}

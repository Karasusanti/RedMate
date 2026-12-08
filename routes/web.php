<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DutyScheduleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

// Public & Guest Read-Only Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
Route::get('/materi/{materi}', [MateriController::class, 'show'])->name('materi.show');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'pelatih' => redirect()->route('pelatih.dashboard'),
            'murid' => redirect()->route('murid.dashboard'),
            default => redirect()->route('materi.index'),
        };
    })->name('dashboard');
});

// Murid Routes
Route::middleware(['auth', 'role:murid'])->prefix('murid')->name('murid.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'murid'])->name('dashboard');
    Route::post('/materi/sub/{subMateri}/progres', [MateriController::class, 'toggleProgres'])->name('materi.progres');

    Route::get('/absensi', [AbsensiController::class, 'muridIndex'])->name('absensi.index');
    Route::get('/piket', [DutyScheduleController::class, 'muridIndex'])->name('piket.index');
    Route::get('/penilaian', [PenilaianController::class, 'muridIndex'])->name('penilaian.index');

    Route::get('/quiz', [QuizController::class, 'muridIndex'])->name('quiz.index');
    Route::post('/quiz/join', [QuizController::class, 'join'])->name('quiz.join');
    Route::get('/quiz/attempt/{attempt}', [QuizController::class, 'take'])->name('quiz.take');
    Route::post('/quiz/attempt/{attempt}/answer', [QuizController::class, 'saveAnswer'])->name('quiz.answer');
    Route::post('/quiz/attempt/{attempt}/submit', [QuizController::class, 'submitAttempt'])->name('quiz.submit');
    Route::get('/quiz/attempt/{attempt}/result', [QuizController::class, 'result'])->name('quiz.result');
});

// Pelatih Routes
Route::middleware(['auth', 'role:pelatih'])->prefix('pelatih')->name('pelatih.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'pelatih'])->name('dashboard');

    // Kelola 7 Materi + Sub-Materi (parent_id) + SoftDeletes Restore
    Route::get('/materi', [MateriController::class, 'manage'])->name('materi.index');
    Route::get('/materi/create', [MateriController::class, 'create'])->name('materi.create');
    Route::post('/materi', [MateriController::class, 'store'])->name('materi.store');
    Route::get('/materi/{materi}/edit', [MateriController::class, 'edit'])->name('materi.edit');
    Route::put('/materi/{materi}', [MateriController::class, 'update'])->name('materi.update');
    Route::delete('/materi/{materi}', [MateriController::class, 'destroy'])->name('materi.destroy');
    Route::post('/materi/{id}/restore', [MateriController::class, 'restore'])->name('materi.restore');
    Route::post('/materi/{materi}/sub', [MateriController::class, 'storeSubMateri'])->name('materi.sub.store');
    Route::delete('/materi/sub/{subMateri}', [MateriController::class, 'destroySubMateri'])->name('materi.sub.destroy');
    Route::post('/materi/{materi}/lampiran', [MateriController::class, 'storeLampiran'])->name('materi.lampiran.store');
    Route::delete('/materi/lampiran/{lampiran}', [MateriController::class, 'destroyLampiran'])->name('materi.lampiran.destroy');

    // Absensi Full CRUD + Restore
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/absensi/{sesi}/edit', [AbsensiController::class, 'edit'])->name('absensi.edit');
    Route::put('/absensi/{sesi}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('/absensi/{sesi}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
    Route::post('/absensi/{id}/restore', [AbsensiController::class, 'restore'])->name('absensi.restore');

    // Jadwal Piket UKS / Upacara (tb_duty_schedules) Full CRUD
    Route::get('/piket', [DutyScheduleController::class, 'index'])->name('piket.index');
    Route::post('/piket', [DutyScheduleController::class, 'store'])->name('piket.store');
    Route::get('/piket/{dutySchedule}/edit', [DutyScheduleController::class, 'edit'])->name('piket.edit');
    Route::put('/piket/{dutySchedule}', [DutyScheduleController::class, 'update'])->name('piket.update');
    Route::delete('/piket/{dutySchedule}', [DutyScheduleController::class, 'destroy'])->name('piket.destroy');

    // Penilaian Full CRUD + Restore
    Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
    Route::post('/penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');
    Route::get('/penilaian/{penilaian}/edit', [PenilaianController::class, 'edit'])->name('penilaian.edit');
    Route::put('/penilaian/{penilaian}', [PenilaianController::class, 'update'])->name('penilaian.update');
    Route::delete('/penilaian/{penilaian}', [PenilaianController::class, 'destroy'])->name('penilaian.destroy');
    Route::post('/penilaian/{id}/restore', [PenilaianController::class, 'restore'])->name('penilaian.restore');

    // Quiz & Live Monitor (ms_quizzes + ms_questions)
    Route::get('/quiz', [QuizController::class, 'index'])->name('quiz.index');
    Route::post('/quiz', [QuizController::class, 'store'])->name('quiz.store');
    Route::get('/quiz/{quiz}', [QuizController::class, 'show'])->name('quiz.show');
    Route::patch('/quiz/{quiz}/status', [QuizController::class, 'updateStatus'])->name('quiz.status');
    Route::post('/quiz/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quiz.questions.store');
    Route::delete('/quiz/questions/{question}', [QuizController::class, 'destroyQuestion'])->name('quiz.questions.destroy');
    Route::get('/quiz/{quiz}/monitor', [QuizController::class, 'monitor'])->name('quiz.monitor');
    Route::get('/quiz/{quiz}/monitor-data', [QuizController::class, 'monitorData'])->name('quiz.monitor.data');
    Route::get('/quiz/attempt/{attempt}/result', [QuizController::class, 'result'])->name('quiz.result');
});

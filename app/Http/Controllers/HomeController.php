<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $materis = Material::roots()->withCount('children')->orderBy('sort_order')->get();

        $stats = [
            'total_materi' => $materis->count(),
            'total_murid' => User::where('role', 'murid')->where('is_active', true)->count(),
            'sesi_quiz_aktif' => Quiz::where('session_status', 'ongoing')->where('is_active', true)->count(),
        ];

        return view('home', compact('materis', 'stats'));
    }
}

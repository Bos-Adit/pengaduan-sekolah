<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // No 3, 4, 5, 7: Siswa melihat daftar, status, history, progress aspirasi
    public function index()
    {
        $aspirations = Aspiration::where('user_id', auth()->id())
            ->with(['category', 'admin'])
            ->latest()
            ->get();

        $stats = [
            'total' => $aspirations->count(),
            'pending' => $aspirations->where('status', 'pending')->count(),
            'proses' => $aspirations->where('status', 'proses')->count(),
            'selesai' => $aspirations->where('status', 'selesai')->count(),
        ];

        return view('student.dashboard', compact('aspirations', 'stats'));
    }
}

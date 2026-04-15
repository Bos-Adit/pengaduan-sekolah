<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_aspirations' => Aspiration::count(),
            'pending' => Aspiration::where('status', 'pending')->count(),
            'proses' => Aspiration::where('status', 'proses')->count(),
            'selesai' => Aspiration::where('status', 'selesai')->count(),
            'total_students' => User::where('role', 'siswa')->count(),
        ];

        $recentAspirations = Aspiration::with(['student', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAspirations'));
    }
}

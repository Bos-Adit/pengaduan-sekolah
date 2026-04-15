<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    // No 2: Admin dapat melihat daftar seluruh aspirasi siswa
    public function index(Request $request)
    {
        $query = Aspiration::with(['student', 'category', 'admin']);

        // No 3: Filter berdasarkan tanggal
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // No 4: Filter berdasarkan bulan
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        // No 5: Filter berdasarkan siswa
        if ($request->filled('student_id')) {
            $query->where('user_id', $request->student_id);
        }

        // No 6: Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $aspirations = $query->latest()->paginate(10);
        $students = User::where('role', 'siswa')->get();
        $categories = Category::all();

        return view('admin.aspirations.index', compact('aspirations', 'students', 'categories'));
    }

    // No 7: Admin dapat melihat detail aspirasi siswa
    public function show(Aspiration $aspiration)
    {
        $aspiration->load(['student', 'category', 'admin']);
        return view('admin.aspirations.show', compact('aspiration'));
    }

    // No 8 & 9: Admin mengubah status & memberikan umpan balik
    public function updateStatus(Request $request, Aspiration $aspiration)
    {
        $request->validate([
            'status' => 'required|in:pending,proses,selesai',
            'feedback' => 'nullable|string',
        ]);

        $aspiration->update([
            'status' => $request->status,
            'feedback' => $request->feedback,
            'admin_id' => auth()->id(),
            'resolved_at' => $request->status === 'selesai' ? now() : null,
        ]);

        return redirect()->route('admin.aspirations.index')
            ->with('success', 'Status aspirasi berhasil diperbarui!');
    }
}

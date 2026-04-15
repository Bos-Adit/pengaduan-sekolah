<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Category;
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    // Form kirim aspirasi
    public function create()
    {
        $categories = Category::all();
        return view('student.aspirations.create', compact('categories'));
    }

    // No 2: Siswa mengirim aspirasi dengan memilih kategori
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string|min:10',
        ]);

        Aspiration::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'content' => $request->content,
            'status' => 'pending',
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', 'Aspirasi berhasil dikirim!');
    }

    // No 6: Siswa melihat balikan dari admin
    public function show(Aspiration $aspiration)
    {
        // Pastikan hanya siswa pemilik yang bisa lihat
        if ($aspiration->user_id !== auth()->id()) {
            abort(403);
        }

        $aspiration->load(['category', 'admin']);
        return view('student.aspirations.show', compact('aspiration'));
    }
}

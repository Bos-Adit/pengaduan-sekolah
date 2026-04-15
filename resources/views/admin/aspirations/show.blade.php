@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.aspirations.index') }}" class="text-blue-600 hover:underline">
        ← Kembali
    </a>
</div>

<div class="bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Detail Aspirasi</h2>
    
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div>
            <p class="text-gray-500">Siswa</p>
            <p class="font-bold">{{ $aspiration->student->name }}</p>
        </div>
        <div>
            <p class="text-gray-500">Email</p>
            <p>{{ $aspiration->student->email }}</p>
        </div>
        <div>
            <p class="text-gray-500">Kategori</p>
            <p>{{ $aspiration->category->name }}</p>
        </div>
        <div>
            <p class="text-gray-500">Tanggal</p>
            <p>{{ $aspiration->created_at->format('d M Y H:i') }}</p>
        </div>
        <div>
            <p class="text-gray-500">Status</p>
            <span class="px-2 py-1 rounded text-white {{ $aspiration->getStatusBadgeClass() }}">
                {{ ucfirst($aspiration->status) }}
            </span>
        </div>
        <div>
            <p class="text-gray-500">Admin Penanggung Jawab</p>
            <p>{{ $aspiration->admin ? $aspiration->admin->name : '-' }}</p>
        </div>
    </div>

    <div class="mb-6">
        <h3 class="font-bold text-lg mb-2">Judul</h3>
        <p>{{ $aspiration->title }}</p>
    </div>

    <div class="mb-6">
        <h3 class="font-bold text-lg mb-2">Isi Aspirasi</h3>
        <p class="whitespace-pre-line">{{ $aspiration->content }}</p>
    </div>

    <!-- Form Update Status & Feedback (No 8 & 9) -->
    <div class="border-t pt-6">
        <h3 class="font-bold text-lg mb-4">Update Status & Berikan Feedback</h3>
        <form action="{{ route('admin.aspirations.status', $aspiration) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-2">Status Penyelesaian</label>
                <select name="status" class="w-full border rounded px-3 py-2">
                    <option value="pending" {{ $aspiration->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="proses" {{ $aspiration->status == 'proses' ? 'selected' : '' }}>Dalam Proses</option>
                    <option value="selesai" {{ $aspiration->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block mb-2">Feedback / Umpan Balik</label>
                <textarea name="feedback" class="w-full border rounded px-3 py-2" rows="4" 
                          placeholder="Berikan tanggapan untuk siswa...">{{ $aspiration->feedback }}</textarea>
            </div>
            
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Update Status
            </button>
        </form>
    </div>
</div>
@endsection

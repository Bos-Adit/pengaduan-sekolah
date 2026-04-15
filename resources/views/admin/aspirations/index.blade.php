@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Daftar Aspirasi Siswa</h2>
    
    <!-- Tombol Tambah Kategori -->
    <button onclick="document.getElementById('categoryModal').classList.remove('hidden')" 
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Kategori
    </button>
</div>

<!-- Filter (No 3-6) -->
<div class="bg-white p-4 rounded shadow mb-6">
    <form method="GET" action="{{ route('admin.aspirations.index') }}" class="grid grid-cols-5 gap-4">
        <input type="date" name="date" value="{{ request('date') }}" 
               class="border rounded px-3 py-2" placeholder="Tanggal">
        
        <input type="month" name="month" value="{{ request('month') }}" 
               class="border rounded px-3 py-2" placeholder="Bulan">
        
        <select name="student_id" class="border rounded px-3 py-2">
            <option value="">Semua Siswa</option>
            @foreach($students as $student)
                <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                    {{ $student->name }}
                </option>
            @endforeach
        </select>
        
        <select name="category_id" class="border rounded px-3 py-2">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Filter
        </button>
    </form>
</div>

<!-- Tabel Aspirasi -->
<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="text-left p-3">No</th>
                <th class="text-left p-3">Siswa</th>
                <th class="text-left p-3">Kategori</th>
                <th class="text-left p-3">Judul</th>
                <th class="text-left p-3">Status</th>
                <th class="text-left p-3">Tanggal</th>
                <th class="text-left p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($aspirations as $index => $asp)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $aspirations->firstItem() + $index }}</td>
                <td class="p-3">{{ $asp->student->name }}</td>
                <td class="p-3">{{ $asp->category->name }}</td>
                <td class="p-3">{{ Str::limit($asp->title, 30) }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded text-white text-sm {{ $asp->getStatusBadgeClass() }}">
                        {{ ucfirst($asp->status) }}
                    </span>
                </td>
                <td class="p-3">{{ $asp->created_at->format('d M Y H:i') }}</td>
                <td class="p-3">
                    <a href="{{ route('admin.aspirations.show', $asp) }}" 
                       class="text-blue-600 hover:underline">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="p-4">
        {{ $aspirations->links() }}
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div id="categoryModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded w-96">
        <h3 class="text-xl font-bold mb-4">Tambah Kategori</h3>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <input type="text" name="name" class="w-full border rounded px-3 py-2 mb-3" 
                   placeholder="Nama Kategori" required>
            <textarea name="description" class="w-full border rounded px-3 py-2 mb-3" 
                      placeholder="Deskripsi"></textarea>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('categoryModal').classList.add('hidden')"
                        class="px-4 py-2 border rounded">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

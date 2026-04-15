@extends('layouts.admin')

@section('content')
<h2 class="text-2xl font-bold mb-6">Dashboard Admin</h2>

<!-- Statistik -->
<div class="grid grid-cols-5 gap-4 mb-6">
    <div class="bg-white p-4 rounded shadow">
        <h3 class="text-gray-500">Total Aspirasi</h3>
        <p class="text-3xl font-bold">{{ $stats['total_aspirations'] }}</p>
    </div>
    <div class="bg-yellow-100 p-4 rounded shadow">
        <h3 class="text-yellow-600">Pending</h3>
        <p class="text-3xl font-bold">{{ $stats['pending'] }}</p>
    </div>
    <div class="bg-blue-100 p-4 rounded shadow">
        <h3 class="text-blue-600">Proses</h3>
        <p class="text-3xl font-bold">{{ $stats['proses'] }}</p>
    </div>
    <div class="bg-green-100 p-4 rounded shadow">
        <h3 class="text-green-600">Selesai</h3>
        <p class="text-3xl font-bold">{{ $stats['selesai'] }}</p>
    </div>
    <div class="bg-purple-100 p-4 rounded shadow">
        <h3 class="text-purple-600">Total Siswa</h3>
        <p class="text-3xl font-bold">{{ $stats['total_students'] }}</p>
    </div>
</div>

<!-- Aspirasi Terbaru -->
<div class="bg-white p-6 rounded shadow">
    <h3 class="text-xl font-bold mb-4">Aspirasi Terbaru</h3>
    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left py-2">Siswa</th>
                <th class="text-left py-2">Kategori</th>
                <th class="text-left py-2">Status</th>
                <th class="text-left py-2">Tanggal</th>
                <th class="text-left py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentAspirations as $asp)
            <tr class="border-b">
                <td class="py-2">{{ $asp->student->name }}</td>
                <td class="py-2">{{ $asp->category->name }}</td>
                <td class="py-2">
                    <span class="px-2 py-1 rounded text-white text-sm {{ $asp->getStatusBadgeClass() }}">
                        {{ ucfirst($asp->status) }}
                    </span>
                </td>
                <td class="py-2">{{ $asp->created_at->format('d M Y') }}</td>
                <td class="py-2">
                    <a href="{{ route('admin.aspirations.show', $asp) }}" class="text-blue-600 hover:underline">
                        Lihat Detail
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

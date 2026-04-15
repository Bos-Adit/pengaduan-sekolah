{{-- ✅ Gunakan @extends, BUKAN <x-app-layout> --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Dashboard Aspirasi Saya</h2>
        <a href="{{ route('student.aspirations.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Kirim Aspirasi
        </a>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded shadow">
            <h3 class="text-gray-500">Total Aspirasi</h3>
            <p class="text-3xl font-bold">{{ $stats['total'] }}</p>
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
    </div>

    <!-- Daftar Aspirasi -->
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="text-left p-3">No</th>
                    <th class="text-left p-3">Judul</th>
                    <th class="text-left p-3">Kategori</th>
                    <th class="text-left p-3">Status</th>
                    <th class="text-left p-3">Tanggal</th>
                    <th class="text-left p-3">Feedback</th>
                    <th class="text-left p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aspirations as $index => $asp)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $index + 1 }}</td>
                    <td class="p-3">{{ Str::limit($asp->title, 30) }}</td>
                    <td class="p-3">{{ $asp->category->name }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-white text-sm {{ $asp->getStatusBadgeClass() }}">
                            {{ ucfirst($asp->status) }}
                        </span>
                    </td>
                    <td class="p-3">{{ $asp->created_at->format('d M Y') }}</td>
                    <td class="p-3">
                        @if($asp->feedback)
                            <span class="text-green-600">✓ Ada</span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="p-3">
                        <a href="{{ route('student.aspirations.show', $asp) }}" 
                           class="text-blue-600 hover:underline">Lihat Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-4 text-center text-gray-500">
                        Belum ada aspirasi yang dikirim
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

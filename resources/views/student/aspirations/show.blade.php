@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-2xl">
    <div class="mb-4">
        <a href="{{ route('student.dashboard') }}" class="text-blue-600 hover:underline">
            ← Kembali
        </a>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <div class="flex justify-between items-start mb-4">
            <h2 class="text-2xl font-bold">{{ $aspiration->title }}</h2>
            <span class="px-3 py-1 rounded text-white {{ $aspiration->getStatusBadgeClass() }}">
                {{ ucfirst($aspiration->status) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
            <div>
                <p class="text-gray-500">Kategori</p>
                <p class="font-bold">{{ $aspiration->category->name }}</p>
            </div>
            <div>
                <p class="text-gray-500">Tanggal Kirim</p>
                <p>{{ $aspiration->created_at->format('d M Y H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-500">Status Progress</p>
                <p>{{ ucfirst($aspiration->status) }}</p>
            </div>
            <div>
                <p class="text-gray-500">Ditangani Oleh</p>
                <p>{{ $aspiration->admin ? $aspiration->admin->name : 'Belum ada' }}</p>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="font-bold text-lg mb-2">Isi Aspirasi</h3>
            <p class="whitespace-pre-line bg-gray-50 p-4 rounded">{{ $aspiration->content }}</p>
        </div>

        <!-- Feedback dari Admin (No 6) -->
        <div class="border-t pt-6">
            <h3 class="font-bold text-lg mb-2">Feedback dari Admin</h3>
            @if($aspiration->feedback)
                <div class="bg-green-50 border border-green-200 p-4 rounded">
                    <p class="whitespace-pre-line">{{ $aspiration->feedback }}</p>
                    <p class="text-sm text-gray-500 mt-2">
                        Diberikan pada: {{ $aspiration->updated_at->format('d M Y H:i') }}
                    </p>
                </div>
            @else
                <p class="text-gray-500 italic">Belum ada feedback dari admin</p>
            @endif
        </div>

        <!-- Progress Bar (No 7) -->
        <div class="border-t pt-6 mt-6">
            <h3 class="font-bold text-lg mb-2">Progress Penyelesaian</h3>
            <div class="w-full bg-gray-200 rounded-full h-4">
                @php
                    $progress = match($aspiration->status) {
                        'pending' => 25,
                        'proses' => 60,
                        'selesai' => 100,
                    };
                @endphp
                <div class="bg-blue-600 h-4 rounded-full transition-all" style="width: {{ $progress }}%"></div>
            </div>
            <div class="flex justify-between text-sm mt-2">
                <span>Diterima</span>
                <span>Diproses</span>
                <span>Selesai</span>
            </div>
        </div>
    </div>
</div>
@endsection

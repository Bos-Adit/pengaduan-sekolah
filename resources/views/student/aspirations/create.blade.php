@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-2xl">
    <div class="mb-4">
        <a href="{{ route('student.dashboard') }}" class="text-blue-600 hover:underline">
            ← Kembali
        </a>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-6">Kirim Aspirasi</h2>

        <form action="{{ route('student.aspirations.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block mb-2 font-bold">Judul Aspirasi</label>
                <input type="text" name="title" value="{{ old('title') }}" 
                       class="w-full border rounded px-3 py-2 @error('title') border-red-500 @enderror" 
                       placeholder="Contoh: Perbaikan AC di Ruang Kelas" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-bold">Kategori</label>
                <select name="category_id" class="w-full border rounded px-3 py-2 @error('category_id') border-red-500 @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }} - {{ $cat->description }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-bold">Isi Aspirasi</label>
                <textarea name="content" rows="6" 
                          class="w-full border rounded px-3 py-2 @error('content') border-red-500 @enderror" 
                          placeholder="Jelaskan aspirasi Anda secara detail..." required>{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Kirim Aspirasi
            </button>
        </form>
    </div>
</div>
@endsection

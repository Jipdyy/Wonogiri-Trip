@extends('layout.app')

@section('title', 'Ubah Paket Wisata - Wonogiri Trip')

@section('content')
    <div>
        <form action="{{ route('vacations.update', $vacation) }}" method="POST" class="flex flex-col">
            @csrf

            <div class="pb-2">
                <label for="code" class="block text-sm font-medium text-gray-700 mb-1 pl-1">
                    Kode Paket Wisata
                </label>
                <input 
                    type="text"
                    id="code"
                    name="code"
                    value="{{ old('code', $vacation->code) }}"
                    required
                    placeholder="Masukkan kode paket..."
                >
                @error('code')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_id">
                    Kategori
                </label>
                <select id="category_id" name="category_id" required class="bg-white border border-gray-300 rounded-md px-2 py-1 text-sm">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $vacation->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                @error('category_id')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="pb-2">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1 pl-1">
                    Nama Wisata
                </label>
                <input 
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $vacation->name) }}"
                    required
                    class="px-2 py-1 border border-gray-200 rounded-md shadow-sm"
                    placeholder="Masukkan nama wisata..."
                >
                @error('name')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pb-2">
                <label for="location" class="block text-sm font-medium text-gray-700 mb-1 pl-1">
                    Lokasi Wisata
                </label>
                <input 
                    type="text"
                    id="location"
                    name="location"
                    value="{{ old('location', $vacation->location) }}"
                    required
                    class="px-2 py-1 border border-gray-200 rounded-md shadow-sm"
                    placeholder="Masukkan nama wisata..."
                >
                @error('location')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pb-2">
                <label for="price" class="block text-sm font-medium text-gray-700 mb-1 pl-1">
                    HTM Wisata
                </label>
                <input 
                    type="number"
                    id="price"
                    name="price"
                    value="{{ old('price', $vacation->price) }}"
                    required
                    class="px-2 py-1 border border-gray-200 rounded-md shadow-sm"
                    placeholder="Masukkan nama wisata..."
                >
                @error('price')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pb-2">
                <label for="kuota" class="block text-sm font-medium text-gray-700 mb-1 pl-1">
                    Kuota per hari
                </label>
                <input 
                    type="number"
                    id="kuota"
                    name="kuota"
                    value="{{ old('kuota', $vacation->kuota) }}"
                    required
                    class="px-2 py-1 border border-gray-200 rounded-md shadow-sm"
                    placeholder="Masukkan nama wisata..."
                >
                @error('kuota')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pb-2">
                <label for="status" class="block text-lg font-medium text-gray-700 mb-1 pl-1">
                    Status Wisata
                </label>
                <select name="status" id="status" required class="rounded-md border border-gray-400 bg-white px-2 py-1">
                    <option value="">-- Status Wisata --</option>
                    <option value="Tersedia" @selected(old('category_id', $vacation->category_id) == $category->id)>Tersedia</option>
                    <option value="Nonaktif" @selected(old('category_id', $vacation->category_id) == $category->id)>Nonaktif</option>
                </select>
                @error('status')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2 mt-2">
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-500 hover:bg-blue-900 rounded-md">
                    Simpan
                </button>
                <a href="{{ route('vacations.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
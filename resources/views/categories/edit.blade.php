@extends('layout.app')

@section('title', 'Ubah Kategori - Wonogiri Trip')

@section('content')
    <div>
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="pb-2">
                <label for="code">
                    Kode Kategori
                </label>
                <input 
                    type="text"
                    id="code"
                    name="code"
                    value="{{ old('code', $category->code) }}"
                    required
                    placeholder="Masukkan kode kategori..."
                >
                @error('code')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="pb-2">
                <label for="name">
                    Nama Kategori
                </label>
                <input 
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    required
                    placeholder="Masukkan nama kategori..."
                >
                @error('name')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="pb-2">
                <label for="description">
                    Deskripsi Kategori
                </label>
                <textarea
                    type="text"
                    id="description"
                    name="description"
                    placeholder="Masukkan deskripsi kategori..."
                >
                    {{ old('description', $category->description) }}
                </textarea>
                @error('description')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="submit">
                    Ubah
                </button>
                <a href="{{ route('categories.index') }}">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
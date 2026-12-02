@extends('layout.app')

@section('title', 'Kategori Wisata - Wonogiri Trip')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Wonogiri Trip</h4>
            <p class="text-muted small mb-0">Kategori Wisata</p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
            Dashboard
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-5">
                <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
                    + Tambah Kategori
                </a>

                <form action="{{ route('categories.index') }}" method="GET" class="d-flex gap-2">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control form-control-sm"
                        placeholder="Cari kategori..."
                    >
                    <button type="submit" class="btn btn-secondary btn-sm">
                        Cari
                    </button>
                    @if (request('search'))
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="fw-semibold">{{ $category->code }}</td>
                                <td class="">{{ $category->name }}</td>
                                <td class="text-muted">{{ $category->description ?? '-' }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a
                                            href="{{ route('categories.edit', $category) }}"
                                            class="btn btn-warning btn-sm"
                                            title="Edit Kategori"
                                        >
                                            Ubah
                                        </a>

                                        <form
                                            action="{{ route('categories.destroy', $category) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin akan menghapus data {{ $category->name }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                title="Hapus Kategori"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada data kategori wisata.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>
@endsection
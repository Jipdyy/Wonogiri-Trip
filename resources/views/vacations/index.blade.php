@extends('layout.app')

@section('title', 'Paket Wisata - Wonogiri Trip')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Wonogiri Trip</h4>
        <p class="text-muted small mb-0">Paket Wisata</p>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
        Dashboard
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <a href="{{ route('vacations.create') }}" class="btn btn-primary btn-sm">
                + Tambah Paket Wisata
            </a>

            <form action="{{ route('vacations.index') }}" method="GET" class="d-flex gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control form-control-sm"
                    placeholder="Cari paket wisata..."
                >
                <button type="submit" class="btn btn-secondary btn-sm">
                    Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('vacations.index') }}" class="btn btn-outline-secondary btn-sm">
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
                        <th>Kategori</th>
                        <th>Nama</th>
                        <th>Lokasi</th>
                        <th class="text-end">HTM</th>
                        <th>Kuota per hari</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vacations as $vacation)
                        <tr>
                            <td class="fw-semibold">{{ $vacation->code }}</td>
                            <td>{{ $vacation->category?->name ?? '-' }}</td>
                            <td>{{ $vacation->name }}</td>
                            <td>{{ $vacation->location }}</td>
                            <td class="text-end">Rp {{ number_format($vacation->price, 0, ',', '.') }}</td>
                            <td>{{ $vacation->kuota }} Orang</td>
                            <td>
                                <span class="badge {{ $vacation->status === 'aktif' || $vacation->status === 'active' || $vacation->status === 'tersedia' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $vacation->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a
                                        href="{{ route('vacations.edit', $vacation) }}"
                                        class="btn btn-warning btn-sm"
                                        title="Edit paket wisata"
                                    >
                                        Ubah
                                    </a>

                                    <form
                                        action="{{ route('vacations.destroy', $vacation) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin akan menghapus data {{ $vacation->name }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Hapus paket wisata"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data paket wisata.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
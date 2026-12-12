
@extends('layouts.app')

@section('title', 'Data Calon Siswa')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Data Calon Siswa</h3>
        <p class="text-secondary mb-0">
            Kelola biodata calon siswa PAUD Amalia.
        </p>
    </div>

    <a href="{{ route('calon-siswa.create') }}"
       class="btn btn-purple">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Data
    </a>

</div>

<div class="card p-4">

    <form action="{{ route('calon-siswa.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-5">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama calon siswa..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-auto">
            <button class="btn btn-purple">
                <i class="bi bi-search"></i>
                Cari
            </button>

            <a href="{{ route('calon-siswa.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>
        </div>

    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Nama Panggilan</th>
                    <th>Tempat, Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Orang Tua/Wali</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($data as $item)

                    <tr>
                        <td>
                            {{ $data->firstItem() + $loop->index }}
                        </td>

                        <td class="fw-semibold">
                            {{ $item->nama_lengkap }}
                        </td>

                        <td>
                            {{ $item->nama_panggilan ?? '-' }}
                        </td>

                        <td>
                            {{ $item->tempat_lahir }},
                            {{ $item->tanggal_lahir->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $item->jenis_kelamin == 'L'
                                ? 'Laki-laki'
                                : 'Perempuan' }}
                        </td>

                        <td>
                            {{ $item->orangTua->nama_ayah
                                ?? $item->orangTua->nama_ibu
                                ?? $item->orangTua->nama_wali
                                ?? '-' }}
                        </td>

                        <td>{{ $item->alamat }}</td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="{{ route('calon-siswa.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning"
                                   title="Edit">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form action="{{ route('calon-siswa.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger"
                                            title="Hapus">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8"
                            class="text-center text-secondary py-5">

                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                            Belum ada data calon siswa.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $data->links('pagination::bootstrap-5') }}

</div>

@endsection

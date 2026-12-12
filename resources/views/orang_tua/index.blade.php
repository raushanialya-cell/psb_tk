
@extends('layouts.app')

@section('title', 'Data Orang Tua/Wali')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Data Orang Tua/Wali</h3>
        <p class="text-secondary mb-0">
            Kelola informasi orang tua dan wali calon siswa.
        </p>
    </div>

    <a href="{{ route('orang-tua.create') }}"
       class="btn btn-purple">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Data
    </a>

</div>

<div class="card p-4">

    <form method="GET"
          action="{{ route('orang-tua.index') }}"
          class="row g-2 mb-4">

        <div class="col-md-5">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama atau nomor HP..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-auto">
            <button class="btn btn-purple">
                <i class="bi bi-search"></i> Cari
            </button>

            <a href="{{ route('orang-tua.index') }}"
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
                    <th>Nama Ayah</th>
                    <th>Nama Ibu</th>
                    <th>Nama Wali</th>
                    <th>Pekerjaan</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($data as $item)

                    <tr>
                        <td>{{ $data->firstItem() + $loop->index }}</td>
                        <td>{{ $item->nama_ayah ?? '-' }}</td>
                        <td>{{ $item->nama_ibu ?? '-' }}</td>
                        <td>{{ $item->nama_wali ?? '-' }}</td>
                        <td>{{ $item->pekerjaan ?? '-' }}</td>
                        <td>{{ $item->no_hp }}</td>
                        <td>{{ $item->alamat }}</td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="{{ route('orang-tua.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('orang-tua.destroy', $item->id) }}"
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
                            Belum ada data orang tua/wali.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $data->links('pagination::bootstrap-5') }}

</div>

@endsection

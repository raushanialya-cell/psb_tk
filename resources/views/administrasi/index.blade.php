
@extends('layouts.app')

@section('title', $title)

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">{{ $title }}</h3>
        <p class="text-secondary mb-0">
            Kelola informasi penerimaan siswa PAUD Amalia.
        </p>
    </div>

    @if($route)
        <a href="{{ route($route . '.create') }}"
           class="btn btn-purple">

            <i class="bi bi-plus-circle me-1"></i>
            Tambah Data

        </a>
    @endif

</div>

<div class="card p-4">

    @if($route)

        <form method="GET"
              action="{{ route($route . '.index') }}"
              class="row g-2 mb-4">

            <div class="col-md-5">

                <input type="text"
                       name="search"
                       class="form-control"
                       value="{{ request('search') }}"
                       placeholder="Cari data...">

            </div>

            <div class="col-auto">

                <button class="btn btn-purple">
                    <i class="bi bi-search"></i> Cari
                </button>

                <a href="{{ route($route . '.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </form>

    @endif

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>

                    @foreach($columns as $label)
                        <th>{{ $label }}</th>
                    @endforeach

                    @if($route)
                        <th>Aksi</th>
                    @endif

                </tr>

            </thead>

            <tbody>

                @forelse($data as $item)

                    <tr>

                        <td>
                            {{ $data->firstItem() + $loop->index }}
                        </td>

                        @foreach($columns as $key => $label)

                            @php
                                $value = data_get($item, $key);
                            @endphp

                            <td>

                                @if($key === 'status')

                                    <span class="badge
                                        @if(in_array($value, ['Aktif', 'Diterima']))
                                            bg-success
                                        @elseif($value === 'Menunggu')
                                            bg-warning text-dark
                                        @elseif($value === 'Terverifikasi')
                                            bg-info text-dark
                                        @elseif($value === 'Tidak Diterima')
                                            bg-danger
                                        @else
                                            bg-secondary
                                        @endif">

                                        {{ $value }}

                                    </span>

                                @elseif($value instanceof \DateTimeInterface)

                                    {{ $value->format('d-m-Y') }}

                                @else

                                    {{ $value ?? '-' }}

                                @endif

                            </td>

                        @endforeach

                        @if($route)

                            <td>

                                <div class="d-flex gap-2">

                                    <a href="{{ route($route . '.edit', $item->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <form action="{{ route($route . '.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Hapus">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        @endif

                    </tr>

                @empty

                    <tr>

                        <td colspan="{{ count($columns) + ($route ? 2 : 1) }}"
                            class="text-center text-secondary py-5">

                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                            Belum ada data.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $data->links('pagination::bootstrap-5') }}

</div>

@endsection

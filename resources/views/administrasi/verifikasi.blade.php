
@extends('layouts.app')

@section('title', 'Verifikasi Pendaftaran')

@section('content')

<h3 class="fw-bold mb-1">
    Verifikasi Pendaftaran
</h3>

<p class="text-secondary mb-4">
    Periksa data calon siswa dan tentukan status penerimaan.
</p>

@if($errors->any())

    <div class="alert alert-danger">

        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach

    </div>

@endif

<div class="card p-4 mb-4">

    <form method="GET"
          action="{{ route('verifikasi.index') }}"
          class="row g-2">

        <div class="col-md-5">

            <select name="status" class="form-select">

                <option value="">Semua Status</option>

                @foreach(['Menunggu', 'Terverifikasi', 'Diterima', 'Tidak Diterima'] as $status)

                    <option value="{{ $status }}"
                            @selected(request('status') === $status)>

                        {{ $status }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-auto">

            <button class="btn btn-purple">
                <i class="bi bi-funnel"></i>
                Filter
            </button>

            <a href="{{ route('verifikasi.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>

        </div>

    </form>

</div>

@forelse($data as $item)

    <div class="card p-4 mb-3">

        <div class="row g-4">

            <div class="col-lg-6">

                <div class="d-flex align-items-center gap-3 mb-3">

                    <div style="width:55px;height:55px;background:#E9DDF5;
                                border-radius:15px;color:#79549E;"
                         class="d-flex justify-content-center align-items-center">

                        <i class="bi bi-person-fill fs-3"></i>

                    </div>

                    <div>

                        <h5 class="fw-bold mb-1">
                            {{ $item->calonSiswa->nama_lengkap }}
                        </h5>

                        <small class="text-secondary">
                            {{ $item->no_pendaftaran }}
                        </small>

                    </div>

                </div>

                <table class="table table-borderless table-sm">

                    <tr>
                        <td>Orang Tua/Wali</td>
                        <td>:</td>
                        <td>
                            {{ $item->calonSiswa->orangTua->nama_ayah
                                ?? $item->calonSiswa->orangTua->nama_ibu
                                ?? $item->calonSiswa->orangTua->nama_wali
                                ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td>Tempat, Tanggal Lahir</td>
                        <td>:</td>
                        <td>
                            {{ $item->calonSiswa->tempat_lahir }},
                            {{ $item->calonSiswa->tanggal_lahir->format('d-m-Y') }}
                        </td>
                    </tr>

                    <tr>
                        <td>Tahun Ajaran</td>
                        <td>:</td>
                        <td>{{ $item->periode->tahun_ajaran }}</td>
                    </tr>

                    <tr>
                        <td>Kelompok</td>
                        <td>:</td>
                        <td>{{ $item->kelompok }}</td>
                    </tr>

                    <tr>
                        <td>Status Saat Ini</td>
                        <td>:</td>
                        <td>
                            <span class="badge"
                                  style="background:#79549E">

                                {{ $item->status }}

                            </span>
                        </td>
                    </tr>

                </table>

            </div>

            <div class="col-lg-6">

                <form action="{{ route('verifikasi.update', $item->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Status Penerimaan
                        </label>

                        <select name="status"
                                class="form-select"
                                required>

                            @foreach(['Menunggu', 'Terverifikasi', 'Diterima', 'Tidak Diterima'] as $status)

                                <option value="{{ $status }}"
                                        @selected($item->status === $status)>

                                    {{ $status }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Catatan
                        </label>

                        <textarea name="catatan"
                                  class="form-control"
                                  rows="3">{{ $item->catatan }}</textarea>

                    </div>

                    <button type="submit" class="btn btn-purple">

                        <i class="bi bi-check-circle me-1"></i>
                        Simpan Status

                    </button>

                </form>

            </div>

        </div>

    </div>

@empty

    <div class="card p-5 text-center text-secondary">

        <i class="bi bi-clipboard-x fs-1 mb-3"></i>

        Belum ada data pendaftaran.

    </div>

@endforelse

{{ $data->links('pagination::bootstrap-5') }}

@endsection


@extends('layouts.app')

@section('title', 'Laporan Penerimaan')

@section('content')

<style>
    .print-header {
        display: none;
    }

    @media print {

        @page {
            size: A4 landscape;
            margin: 15mm;
        }

        .sidebar,
        .topbar,
        .footer,
        .no-print {
            display: none !important;
        }

        .main-content {
            margin: 0 !important;
        }

        .content {
            padding: 0 !important;
        }

        .print-header {
            display: block !important;
        }

        body {
            background: white !important;
            color: black !important;
        }

        .card {
            box-shadow: none !important;
            padding: 0 !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        table {
            font-size: 12px;
        }

        tr {
            break-inside: avoid;
        }

        .table th,
        .table td {
            border: 1px solid #555 !important;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 no-print">

    <div>

        <h3 class="fw-bold">Laporan Penerimaan</h3>

        <p class="text-secondary mb-0">
            Rekapitulasi data penerimaan siswa baru.
        </p>

    </div>

    <button onclick="window.print()"
            class="btn btn-purple">

        <i class="bi bi-printer me-1"></i>
        Cetak Laporan

    </button>

</div>

<div class="card p-4 mb-4 no-print">

    <form action="{{ route('laporan.index') }}"
          method="GET"
          class="row g-3 align-items-end">

        <div class="col-md-4">

            <label class="form-label fw-semibold">
                Tahun Ajaran
            </label>

            <select name="periode_id" class="form-select">

                <option value="">Semua Periode</option>

                @foreach($periode as $item)

                    <option value="{{ $item->id }}"
                            @selected(request('periode_id') == $item->id)>

                        {{ $item->tahun_ajaran }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-4">

            <label class="form-label fw-semibold">
                Status
            </label>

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
                Tampilkan
            </button>

            <a href="{{ route('laporan.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>

        </div>

    </form>

</div>

<div class="row g-3 mb-4 no-print">

    @foreach([
        ['Total Data', $data->count()],
        ['Menunggu', $data->where('status', 'Menunggu')->count()],
        ['Terverifikasi', $data->where('status', 'Terverifikasi')->count()],
        ['Diterima', $data->where('status', 'Diterima')->count()],
        ['Tidak Diterima', $data->where('status', 'Tidak Diterima')->count()]
    ] as $stat)

        <div class="col">

            <div class="card p-3 h-100">

                <small class="text-secondary">
                    {{ $stat[0] }}
                </small>

                <h3 class="fw-bold mb-0"
                    style="color:#79549E;">

                    {{ $stat[1] }}

                </h3>

            </div>

        </div>

    @endforeach

</div>

<div class="card p-4">

    <div class="print-header text-center mb-4">

        <h2>PAUD AMALIA</h2>

        <h4>LAPORAN PENERIMAAN SISWA BARU</h4>

        <p>
            Periode:
            {{ $periode->firstWhere('id', request('periode_id'))?->tahun_ajaran ?? 'Semua Periode' }}
        </p>

        <p>
            Status: {{ request('status') ?: 'Semua Status' }}
        </p>

        <hr>

    </div>

    <h5 class="fw-bold mb-3">
        Rekap Data Pendaftaran
    </h5>

    <div class="table-responsive">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>
                    <th>No</th>
                    <th>No. Pendaftaran</th>
                    <th>Nama Siswa</th>
                    <th>Orang Tua/Wali</th>
                    <th>Tahun Ajaran</th>
                    <th>Tanggal Daftar</th>
                    <th>Kelompok</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                @forelse($data as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->no_pendaftaran }}</td>

                        <td>{{ $item->calonSiswa->nama_lengkap }}</td>

                        <td>
                            {{ $item->calonSiswa->orangTua->nama_ayah
                                ?? $item->calonSiswa->orangTua->nama_ibu
                                ?? $item->calonSiswa->orangTua->nama_wali
                                ?? '-' }}
                        </td>

                        <td>{{ $item->periode->tahun_ajaran }}</td>

                        <td>
                            {{ $item->tanggal_daftar->format('d-m-Y') }}
                        </td>

                        <td>{{ $item->kelompok }}</td>

                        <td>{{ $item->status }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8"
                            class="text-center py-4 text-secondary">

                            Belum ada data laporan.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <p class="fw-semibold">
        Total Data: {{ $data->count() }}
    </p>

    <div class="print-header mt-5">

        <div style="width:260px;margin-left:auto;text-align:center;">

            <p>Medan, {{ now()->format('d-m-Y') }}</p>

            <p>Petugas Administrasi</p>

            <br><br>

            <p>{{ auth()->user()->name }}</p>

        </div>

    </div>

</div>

@endsection


@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    .welcome-banner {
        background: linear-gradient(120deg, #E9DDF5, #CDB4DB);
        border-radius: 20px;
        padding: 30px;
        color: #49365C;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        background: #E9DDF5;
        color: #79549E;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .stat-number {
        font-size: 30px;
        font-weight: 700;
        color: #49365C;
    }

    .stat-label {
        font-size: 13px;
        color: #81728E;
    }
</style>


<div class="welcome-banner mb-4">

    <div class="row align-items-center">

        <div class="col-md-9">

            <span class="badge bg-white text-dark mb-3">
                SIPENBA PAUD AMALIA
            </span>

            <h3 class="fw-bold">
                Selamat Datang, {{ auth()->user()->name }}!
            </h3>

            <p class="mb-2">
                Kelola proses penerimaan siswa baru
                dengan mudah, teratur, dan terintegrasi.
            </p>

            <small>
                <i class="bi bi-calendar3 me-1"></i>
                Periode:
                {{ $periodeAktif?->tahun_ajaran ?? 'Belum ada periode aktif' }}
            </small>

        </div>

        <div class="col-md-3 text-center d-none d-md-block">
            <i class="bi bi-mortarboard-fill"
               style="font-size: 90px; color: #9673B9;">
            </i>
        </div>

    </div>

</div>


<div class="row g-3 mb-4">

    @php
        $statistik = [
            ['Total Orang Tua', $totalOrangTua, 'bi-people'],
            ['Calon Siswa', $totalCalonSiswa, 'bi-person-vcard'],
            ['Total Pendaftar', $totalPendaftar, 'bi-clipboard-data'],
            ['Siswa Diterima', $diterima, 'bi-person-check'],
        ];
    @endphp

    @foreach($statistik as $item)

        <div class="col-sm-6 col-xl-3">

            <div class="card h-100 p-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <div class="stat-label">{{ $item[0] }}</div>
                        <div class="stat-number">{{ $item[1] }}</div>
                    </div>

                    <div class="stat-icon">
                        <i class="bi {{ $item[2] }}"></i>
                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>


<div class="row g-4 mb-4">

    <div class="col-lg-6">

        <div class="card p-4 h-100">

            <h5 class="fw-bold mb-4">
                Statistik Pendaftaran
            </h5>

            @php
                $statuses = [
                    ['Menunggu', $menunggu, '#E5C486'],
                    ['Terverifikasi', $terverifikasi, '#A5B9E5'],
                    ['Diterima', $diterima, '#9673B9'],
                    ['Tidak Diterima', $ditolak, '#DDA6AF'],
                ];
            @endphp

            @foreach($statuses as $status)

                <div class="mb-3">

                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $status[0] }}</span>
                        <span class="fw-semibold">{{ $status[1] }}</span>
                    </div>

                    <div class="progress"
                         style="height: 11px; background: #F2EDF7;">

                        <div class="progress-bar"
                             style="width: {{ $totalPendaftar > 0 ? ($status[1] / $totalPendaftar) * 100 : 0 }}%;
                                    background: {{ $status[2] }};">
                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

    <div class="col-lg-6">

        <div class="card p-4 h-100">

            <h5 class="fw-bold mb-4">
                Periode Penerimaan
            </h5>

            @if($periodeAktif)

                <p class="text-secondary mb-1">Tahun Ajaran</p>

                <h3 class="fw-bold">
                    {{ $periodeAktif->tahun_ajaran }}
                </h3>

                <hr>

                <p>
                    <i class="bi bi-calendar-check me-2"></i>
                    Mulai:
                    {{ $periodeAktif->tanggal_mulai->format('d-m-Y') }}
                </p>

                <p>
                    <i class="bi bi-calendar-x me-2"></i>
                    Selesai:
                    {{ $periodeAktif->tanggal_selesai->format('d-m-Y') }}
                </p>

                <p>
                    <i class="bi bi-people me-2"></i>
                    Kuota: {{ $periodeAktif->kuota }} siswa
                </p>

                <span class="badge bg-success align-self-start">
                    Aktif
                </span>

            @else

                <div class="text-center py-4 text-secondary">

                    <i class="bi bi-calendar-x"
                       style="font-size: 45px; color: #CDB4DB;">
                    </i>

                    <p class="mt-3 mb-0">
                        Belum ada periode pendaftaran aktif.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>


<div class="card p-4">

    <h5 class="fw-bold mb-4">
        Pendaftaran Terbaru
    </h5>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Pendaftaran</th>
                    <th>Nama Calon Siswa</th>
                    <th>Periode</th>
                    <th>Kelompok</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pendaftaranTerbaru as $data)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->no_pendaftaran }}</td>
                        <td>{{ $data->calonSiswa->nama_lengkap }}</td>
                        <td>{{ $data->periode->tahun_ajaran }}</td>
                        <td>{{ $data->kelompok }}</td>

                        <td>
                            <span class="badge
                                @if($data->status == 'Diterima') bg-success
                                @elseif($data->status == 'Menunggu') bg-warning text-dark
                                @elseif($data->status == 'Terverifikasi') bg-info text-dark
                                @else bg-danger
                                @endif">

                                {{ $data->status }}

                            </span>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6"
                            class="text-center text-secondary py-5">

                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada data pendaftaran.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection


@extends('layouts.app')

@section('title', 'Tambah Calon Siswa')

@section('content')

<h3 class="fw-bold mb-1">
    Tambah Data Calon Siswa
</h3>

<p class="text-secondary mb-4">
    Masukkan biodata calon siswa dan pilih orang tua/wali.
</p>

<div class="card p-4">

    <form action="{{ route('calon-siswa.store') }}"
          method="POST">

        @csrf

        @include('calon_siswa.form')

    </form>

</div>

@endsection


@extends('layouts.app')

@section('title', 'Tambah Orang Tua/Wali')

@section('content')

<h3 class="fw-bold mb-1">
    Tambah Data Orang Tua/Wali
</h3>

<p class="text-secondary mb-4">
    Masukkan informasi orang tua atau wali calon siswa.
</p>

<div class="card p-4">

    <form action="{{ route('orang-tua.store') }}"
          method="POST">

        @csrf

        @include('orang_tua.form')

    </form>

</div>

@endsection

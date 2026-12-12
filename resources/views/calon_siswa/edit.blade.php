
@extends('layouts.app')

@section('title', 'Edit Calon Siswa')

@section('content')

<h3 class="fw-bold mb-1">
    Edit Data Calon Siswa
</h3>

<p class="text-secondary mb-4">
    Perbarui biodata calon siswa PAUD Amalia.
</p>

<div class="card p-4">

    <form action="{{ route('calon-siswa.update', $calon_siswa->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('calon_siswa.form')

    </form>

</div>

@endsection

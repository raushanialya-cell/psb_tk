
@extends('layouts.app')

@section('title', 'Edit Orang Tua/Wali')

@section('content')

<h3 class="fw-bold mb-1">
    Edit Data Orang Tua/Wali
</h3>

<p class="text-secondary mb-4">
    Perbarui informasi orang tua atau wali calon siswa.
</p>

<div class="card p-4">

    <form action="{{ route('orang-tua.update', $orang_tua->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('orang_tua.form')

    </form>

</div>

@endsection
